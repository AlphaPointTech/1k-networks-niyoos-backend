<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\CustomerDevice;
use App\Services\Notification\AndroidPushNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AppNotificationService extends Service
{
    private function processData(Request $request, AppNotification $appNotification): AppNotification
    {
        if ($request->hasFile('image')) {
            $IdToBe = (AppNotification::latest()->first()->id) + 1;
            if (!empty ($appNotification->id)) {
                $IdToBe = $appNotification->id;
            }
            $appNotification->image = basename($request->file('image')->store("media/appnotifications/$IdToBe", 'public'));
        }

        $appNotification->name = $request->name;
        $appNotification->title = $request->title;
        $appNotification->description = $request->description ?? null;
        $appNotification->action_url = $request->action_url ?? null;
        $appNotification->android_type = $request->android_type;
        $appNotification->published_date = empty ($request->published_date) ? Carbon::now()->toDateTimeString() : Carbon::parse($request->published_date, config('app.timezone_local'))->utc()->toDateTimeString();

        Log::info($appNotification->published_date);
        Log::info(empty ($request->published_date));

        return $appNotification;
    }

    public function create(Request $request)
    {
        $appNotification = new AppNotification();
        $appNotification = $this->processData($request, $appNotification);
        $appNotification->save();
        return $appNotification;
    }

    public function update(Request $request, $id)
    {
        $appNotification = AppNotification::find($id);
        $appNotification = $this->processData($request, $appNotification);
        $appNotification->save();
        return $appNotification;
    }

    public function updateStatus($id)
    {
        $appNotification = AppNotification::findOrFail($id);
        $appNotification->status = !$appNotification->status;
        $appNotification->update();
        return $appNotification;
    }

    public function sendTestNotification(Request $request, AppNotification $appNotification)
    {
        $fcmTokens = CustomerDevice::where('customer_id', $request->customer_id)->groupBy('fcm_token')->get()->pluck('fcm_token')->all();
        if (!empty($fcmTokens)) {
            $service = new  AndroidPushNotification();
            $service->send($appNotification, $fcmTokens);
        }
    }
}
