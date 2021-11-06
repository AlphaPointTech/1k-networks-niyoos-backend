<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

use App\Models\Setting;
use App\Http\Requests\Api\Customer\V1\SettingRequest;


class SettingService extends Service
{
    public function save(SettingRequest $request, $customer_id)
    {
        $settings           =   Setting::where('customer_id',$customer_id)->first();
        if(empty($settings))
        {
            $settings               =   new Setting();
            $settings->customer_id  =   $customer_id;
        }

        $settings     =   $this->processSettingData($request,$settings);
        $settings->save();
        return $settings;
    }

    private function processSettingData(SettingRequest $request,Setting $settings)
    {
        if(isset($request->store_id))
        {
            $cs_mapping = DB::table('customer_store')->
                                where([
                                    ['store_id', '=', $request->store_id],
                                    ['customer_id', '=', $settings->customer_id],
                                ])->get();
            if(!$cs_mapping->count())
            {
                DB::table('customer_store')->
                                insert([
                                        'store_id'      =>     $request->store_id,
                                        'customer_id'   =>     $settings->customer_id
                                ]);
            }
        }

        $json = json_decode($settings->data);
        $data = array();
        $data['theme']              =   isset($request->theme)?$request->theme:$json->theme;
        $data['language']           =   isset($request->language)?$request->language:$json->language;
        $data['rating']             =   isset($request->rating)?$request->rating:$json->rating;
        
        if(isset($request->rating))
        {
            $data['rating_require']     =   false;   
        }
           
        $settings->data     =   json_encode($data);

        return $settings;
    }

}
