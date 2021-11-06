<?php

namespace App\Http\Resources\Api\Customer\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Customer\V1\CustomerAddressResource;

use App\Models\Referral;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
                'id' => $this->id,
                'first_name' =>  $this->first_name,
                'last_name' =>  $this->last_name,
                'email' =>  $this->email,
                'mobile' =>  $this->mobile,
                'gender' => $this->gender,
                'age_id' =>  $this->getAgeID(),
                'verified' =>  (bool) $this->verified,
                'referral' => [ 'referral_code' => $this->referral_code,
                                'referral_link'     =>  $this->referral_link,
                                'referrer_points' => config('settings.points.earn.referrer_points'),
                                'referee_points' => config('settings.points.earn.referee_points'),
                            ],
                'is_referred' =>  ($this->referral === null) ? false : true,
        ];
    }

    private function getAgeID()
    {
        $groups = config('consumer.AGE_GROUPS');
        foreach($groups as $group)
        {
            if ($group['group'] == $this->age) {
                return $group['id'];
            };
        }
        return null;
    }
}
