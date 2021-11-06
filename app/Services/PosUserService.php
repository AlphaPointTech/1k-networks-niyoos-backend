<?php

namespace App\Services;

use App\Models\PosUser;
use App\Services\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Exceptions\ServiceException;
use App\Jobs\Sms\Otp\SendOtpToPosUser;
use Illuminate\Support\Facades\DB;

class PosUserService extends Service
{
    public function create(Request $request)
    {
        $this->checkForDuplicate($request);
        $posUser = DB::transaction(function() use($request){
            $posUser = $this->processData($request, new PosUser());
            $posUser->save();
            return $posUser;
        });

        return $posUser;
    }

    public function update(Request $request)
    {
        $posUser = PosUser::find($request->id);
        if (empty($posUser))
            throw new ServiceException("PoS User doesn't exist !");
        $this->checkForDuplicate($request, $request->id);
        $posUser = DB::transaction(function() use($request, $posUser){
            $posUser = $this->processData($request, $posUser, self::TYPE_UPDATE);
            $posUser->save();
            return $posUser;
        });
        return $posUser;
    }

    private function processData(Request $request, PosUser $posUser, $type = self::TYPE_CREATE)
    {
        $posUser->store_id = $request->store_id;
        $posUser->name = $request->name;
        $posUser->email = $request->email;
        $posUser->status = $request->status;
        $posUser->mobile = $request->mobile;
        return $posUser;
    }

    private function checkForDuplicate($request, $id = null)
    {
        $query = PosUser::where('mobile', $request->mobile);
        if (!empty($id)) {
            $query->where('id', '!=', $id);
        }
        $posUser = $query->first();
        if (!empty($posUser)) {
            throw new ServiceException("User with same mobile already exist !!");
        }
    }

    public function sendOtp(PosUser $posUser)
    {
        if (empty($posUser->otp_expiry) || (Carbon::now()->toDateTimeString() > Carbon::parse($posUser->otp_expiry)->toDateTimeString())) {
            $posUser->otp = $otp = generateOtp();
            $posUser->otp_expiry = Carbon::now()->addHour()->toDateTimeString();
            $posUser->otp_sent_count = 1;
            $posUser->save();
        } elseif ($posUser->otp_sent_count < 3) {
            $posUser->otp_sent_count += 1;
            $posUser->save();
        } else {
            throw new ServiceException("You have reached maximum OTP limit. Please try after 1 hour.");
        }

        SendOtpToPosUser::dispatchNow($posUser);
    }

    public function resetOtpDetails(PosUser $posUser)
    {
        $posUser->otp = null;
        $posUser->otp_expiry = null;
        $posUser->otp_sent_count = 0;
        $posUser->save();
    }

    public function verifyMobile(PosUser $posUser)
    {
        if (!$posUser->verified) {
            $posUser->verified = 1;
            $posUser->save();
        }
    }
}
