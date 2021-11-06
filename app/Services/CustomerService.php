<?php

namespace App\Services;

use App\Events\CustomerDeviceSaved;
use App\Events\ReferralCreated;
use App\Exceptions\ServiceException;
use App\Http\Requests\Api\Customer\V1\CustomerRequest;
use App\Jobs\Sms\Otp\SendOtpToCustomer;
use App\Jobs\Sms\SendWelcomeSms;
use App\Jobs\SubscribeCustomerToStoreTopic;
use App\Models\Customer;
use App\Models\CustomerDevice;
use App\Models\CustomerLocation;
use App\Models\Referral;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class CustomerService extends Service
{
    public function upsert(Store $store, $data)
    {
        $customer = Customer::firstOrNew(['mobile' => $data['mobile'], 'chain_id' => $store->chain_id]);

        if (!$customer->exists()) {
            SendWelcomeSms::dispatch($customer);
        }

        $customer->id = $customer->exists ? $customer->id : ($data['id'] ?? Uuid::uuid4());
        $customer->first_name = $data['first_name'];
        $customer->last_name = $data['last_name'] ?? null;
        $customer->chain_id = $store->chain_id;
        $customer->gstin = $data['gstin'] ?? null;
        $customer->save();
        $customer->stores()->sync($store->id);
        SubscribeCustomerToStoreTopic::dispatch($customer, $store);
        return $customer;
    }

    public function create(CustomerRequest $request): Customer
    {
        $customer = new Customer();
        $customer->chain_id = config('consumer.CHAIN_ID');
        $customer->id = Uuid::uuid4();
        $mobile = $request->mobile;
        if (!(strpos($request->mobile, '+91') === 0)) {
            $mobile = '+91' . $mobile;
        }
        $customer->mobile = $mobile;
        //TODO:: change default as per request class
        $customer->type = Customer::TYPE_B2C;
        $customer->source = Customer::SOURCE_APP;
        $customer->save();

        SendWelcomeSms::dispatch($customer);
        return $customer;
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        if (isset($request->first_name)) $customer->first_name = $request->first_name;
        if (isset($request->last_name)) $customer->last_name = $request->last_name;
        if (isset($request->email)) $customer->email = $request->email;
        if (isset($request->mobile)) $customer->mobile = $request->mobile;
        if (isset($request->age)) $customer->age = $this->getAge($request->age);
        if (isset($request->city_id)) $customer->city_id = $request->city_id;
        if (isset($request->gender)) {
            $gender = $request->gender;
            if ($gender == 'Others') {
                $gender = 'Other';
            }
            $customer->gender = $gender;
        }
        if (isset($request->referral_code)) {
            $request->referral_code = strtoupper($request->referral_code);
            if (!(Referral::where('reference_id', '=', $customer->id)->exists()) && !($request->referral_code === $customer->referral_code)) {
                $this->handleReferral($request, $customer);
            } else {
                throw new ServiceException("Unable to apply referral. Please try again with correct code.");
            }
        }
        if (isset($request->referral_link)) $customer->referral_link = $request->referral_link;
        if (isset($request->address)) $customer->address = $request->address;
        if (isset($request->verified)) $customer->verified = $request->verified;

        $customer->save();
        return $customer;
    }

    public function sendOtp(Customer $customer)
    {
        if (empty($customer->otp_expiry) || (Carbon::now()->toDateTimeString() > Carbon::parse($customer->otp_expiry)->toDateTimeString())) {
            $customer->otp = $otp = generateOtp();
            $customer->otp_expiry = Carbon::now()->addHour()->toDateTimeString();
            $customer->otp_sent_count = 1;
            $customer->save();
        } elseif ($customer->otp_sent_count < 3) {
            $customer->otp_sent_count += 1;
            $customer->save();
        } else {
            throw new ServiceException("You have reached maximum OTP limit. Please try after 1 hour !!");
        }
        dispatch(new SendOtpToCustomer($customer));
    }

    public function resetOtpDetails(Customer $customer)
    {
        $customer->otp = null;
        $customer->otp_expiry = null;
        $customer->otp_sent_count = 0;
        $customer->save();
    }

    public function createProfile(CustomerRequest $request, Customer $customer)
    {
        $customer = $this->update($request, $customer);
        $this->createReferral($customer);
        $this->handleReferral($request, $customer);

        if ($request->has('latitude') && $request->has('longitude'))
            $this->storeCustomerLocation($request, $customer);

        return $customer;
    }

    private function storeCustomerLocation(CustomerRequest $request, Customer $customer)
    {
        $customerLocation = new CustomerLocation();
        $customerLocation->customer_id = $customer->id;
        $customerLocation->latitude = $request->latitude;
        $customerLocation->longitude = $request->longitude;
        $customerLocation->save();
    }

    public function createReferral(Customer $customer)
    {
        $name = strtoupper(substr($customer->first_name . 'XXX', 0, 4));

        if (empty($customer->referral_code) && !empty($customer->first_name)) {
            $referralCode = $name . substr($customer->mobile, 6, 4);
            $referral = Customer::where('referral_code', $referralCode)->first();
            if (!empty($referral)) {
                $referralCode = $this->generateReferralCode($customer);
            }
            $customer->referral_code = $referralCode;
            $customer->save();
        }
    }

    public function generateReferralCode($customer)
    {
        $name = substr(preg_replace("/[^a-zA-Z0-9]/", "", preg_replace('/\s+/', '', $customer->first_name)), 0, 4);
        $number = mt_rand(pow(10, (9 - strlen($name)) - 1), pow(10, (9 - strlen($name))) - 1);
        $code = $name . $number;
        $referral = Customer::where('referral_code', $code)->first();
        if (!empty($referral)) {
            return $this->generateReferralCode($customer);
        }

        return $code;
    }

    public function handleReferral(CustomerRequest $request, Customer $customer)
    {
        if (!empty($request->referral_code)) {
            $referrer = Customer::select('id', 'first_name', 'last_name')->where('referral_code', $request->referral_code)->first();

            if (!empty($referrer)) {
                $referral_id = $referrer->id;
                $whereCond = [
                    ['referral_id', $referral_id],
                    ['reference_id', $customer->id],
                    ['referral_code', $request->referral_code]
                ];
                $count = Referral::where($whereCond)->count();

                if (empty($count)) {
                    $referral = new Referral();
                    $referral->referral_id = $referral_id;
                    $referral->reference_id = $customer->id;
                    $referral->referral_code = $request->referral_code;
                    $referral->save();

                    event(new ReferralCreated($referral));
                }
            } else {
                throw new ServiceException("Invalid Referral Code!!");
            }
        }
    }

    private function getAge($ageGroup)
    {
        $groups = config('consumer.AGE_GROUPS');
        foreach ($groups as $group) {
            if ($group['id'] == $ageGroup) {
                return $group['group'];
            };
        }
        return null;
    }

    public function toggleStatus($id, Request $request)
    {
        $customer = Customer::find($id);
        abort_if(empty($customer), 404);
        $customer->status = $request->status;
        $customer->update();
        return $customer;
    }

    public function saveToken($token, $deviceId, $customerId): void
    {
        CustomerDevice::upsert([
            'customer_id' => $customerId,
            'device_id' => $deviceId,
            'fcm_token' => $token
        ], ['customer_id', 'device_id'], ['fcm_token']);
        event(new CustomerDeviceSaved($token));
    }
}
