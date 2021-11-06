<?php

namespace App\Http\Controllers\Api\Website\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Email\SendContactEmailRequest;
use App\Http\Requests\Api\V1\Email\SendPartnerEmailRequest;
use App\Services\EmailService;

class EmailController extends Controller
{

    public function sendContactEmail(SendContactEmailRequest $request, EmailService $service)
    {
        $response = $service->sendMail($request, "contact");
        return $response;
    }

    public function sendPartnerRequestEmail(SendPartnerEmailRequest $request, EmailService $service)
    {
        $response = $service->sendMail($request, "partner");
        return $response;
    }

}
