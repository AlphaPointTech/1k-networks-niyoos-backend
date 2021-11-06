<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Services\Service;

use App\Models\Feedback;
use App\Http\Requests\Api\Customer\V1\FeedbackRequest;


class FeedbackService extends Service
{
    public function create(FeedbackRequest $request, $createdBy)
    {
        $feedback = $this->processData($request, new Feedback());
        $feedback->creator()->associate($createdBy);
        $feedback->save();
        return $feedback;
    }

    private function processData(FeedbackRequest $request, Feedback $feedback)
    {
        $feedback->type             =   $request->type;
        $feedback->feedback         =   $request->feedback;
        return $feedback;
    }
}
