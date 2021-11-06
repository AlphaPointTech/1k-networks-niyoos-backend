<?php

namespace App\Services;

use App\Mail\ContactMail;
use App\Mail\PartnerRequestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailService extends Service
{
    public function sendMail(Request $request, $type)
    {
        if ($type === "partner") {
            $data = [
                "name" => $request->name,
                "email" => $request->email,
                "mobile" => $request->mobile,
                "state" => $request->state,
                "pincode" => $request->pincode,
                "address" => $request->address,
                "monthly_sale" => $request->monthly_sale
            ];
            Mail::to(array('biz_dev@niyotail.com', 'sachin@niyotail.com', 'nishant@niyotail.com'))
                ->send(new PartnerRequestMail($data));
            return response()->json(["status" => "success"]);
        } elseif ($type === "contact") {
            $data = [
                "email" => $request->email,
                "mobile" => $request->mobile,
                "message" => $request->message,
                "name" => $request->name
            ];
            Mail::to(array('biz_dev@niyotail.com', 'sachin@niyotail.com', 'nishant@niyotail.com'))
                ->send(new ContactMail($data));
            return response()->json(["status" => "success"]);
        }
    }
}
