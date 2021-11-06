<?php

namespace App\Services;

use App\Models\Agent;
use App\Services\Service;
use Carbon\Carbon;
use App\Exceptions\ServiceException;
use App\Jobs\Sms\Otp\SendOtp;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AgentService extends Service
{

    public function create(Request $request)
    {
        $this->checkForDuplicate($request);
        $agent = DB::transaction(function() use($request){
            $agent = $this->processData($request, new Agent());
            $agent->save();
            return $agent;
        });

        return $agent;
    }

    public function update(Request $request)
    {
        $agent = Agent::find($request->id);
        if (empty($agent))
            throw new ServiceException("Agent doesn't exist.");
        $this->checkForDuplicate($request, $request->id);
        $agent = DB::transaction(function() use($request, $agent){
            $agent = $this->processData($request, $agent);
            $agent->save();
            return $agent;
        });
        return $agent;
    }

    public function delete(Request $request)
    {
        $agent=Agent::find($request->id);
        if(empty($agent)) {
            return $this->setErrorAndReturn("Agent doesn't exist !");
        }
        return $agent->delete();
    }

    private function processData(Request $request, Agent $agent)
    {
        $agent->name = $request->name;
        $agent->email = $request->email;
        $agent->mobile = $request->mobile;
        $agent->type = $request->type;
        $agent->status = $request->status;
        $agent->verified = isset($request->verified) ? $request->verified : 0;

        return $agent;
    }

    private function checkForDuplicate($request, $id = null)
    {
        $query = Agent::where('email', $request->email);
        if (!empty($id)) {
            $query->where('id', '!=', $id);
        }
        $agent = $query->first();
        if (!empty($agent)) {
            throw new ServiceException("Agent with same email already exist !!");
        }
    }

    public function sendOtp(Agent $agent)
    {
        if (empty($agent->otp_expiry) || (Carbon::now()->toDateTimeString() > Carbon::parse($agent->otp_expiry)->toDateTimeString())) {
            $agent->otp = $otp = generateOtp();
            $agent->otp_expiry = Carbon::now()->addHour()->toDateTimeString();
            $agent->otp_sent_count = 1;
            $agent->save();
        } elseif ($agent->otp_sent_count < 300) { // Todo : Change on production
            $agent->otp_sent_count += 1;
            $agent->save();
        } else {
            throw new ServiceException("You have reached maximum OTP limit. Please try after 1 hour !!");
        }

        SendOtp::dispatchNow($agent);
    }

    public function resetOtpDetails(Agent $agent)
    {
        $agent->otp = null;
        $agent->otp_expiry = null;
        $agent->otp_sent_count = 0;
        $agent->save();
    }

    public function verifyMobile(Agent $agent)
    {
        if (!$agent->verified) {
            $agent->verified = 1;
            $agent->save();
        }
    }
}
