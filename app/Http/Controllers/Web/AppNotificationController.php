<?php

namespace App\Http\Controllers\Web;

use App\Grids\AppNotificationGrid;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Notification\AppNotificationRequest;
use App\Http\Requests\Web\Notification\AppNotificationUpdateRequest;
use App\Models\AppNotification;
use App\Services\AppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AppNotificationController extends Controller
{
    public function index(Request $request)
    {
        $grid = AppNotificationGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.app_notification.index', [
            'grid' => $grid
        ]);
    }

    public function create(Request $request)
    {
        $types = array_values(AppNotification::getConstants('TYPE'));
        $channels = $this->getChannels();

        return view('web.app_notification.form', compact('types', 'channels'));
    }

    public function store(AppNotificationRequest $request, AppNotificationService $service)
    {
        $appNotification = $service->create($request);
        if ($request->submit === "test") {
            $service->sendTestNotification($request, $appNotification);
            $appNotification['message'] = "Test App Notification Sent!";

            return redirect()->route('web::app-notifications.edit', ['id' => $appNotification->id])->with('message', 'success')->withInput();
        } else if ($request->submit === "publish") {
            $appNotification['message'] = "App Notification Created!";

            return redirect()->route('web::app-notifications.index')->with('message', 'Success')->withInput();
        }
    }

    public function edit($id)
    {
        $types = array_values(AppNotification::getConstants('TYPE'));
        $app_notification = AppNotification::findOrFail($id);
        return view('web.app_notification.form')->with(compact('app_notification', 'types'));
    }

    public function update($id, AppNotificationUpdateRequest $request, AppNotificationService $service)
    {
        $appNotification = $service->update($request, $id);
        if ($request->submit === "test") {
            $service->sendTestNotification($request, $appNotification);
            $appNotification['message'] = "Test App Notification Sent!";
            return redirect()->route('web::app-notifications.edit', ['id' => $appNotification->id])->with('message', 'success')->withInput();
        } else if ($request->submit === "publish") {
            $appNotification['message'] = "App Notification Created!";
            return redirect()->route('web::app-notifications.index')->with('message', 'Success')->withInput();
        }
    }

    # TODO - GET DIRECTLY FROM MODAL
    private function getChannels() {
        return [
            AppNotification::CHANNEL_GENERAL,
            AppNotification::CHANNEL_ORDER_STATUS,
            AppNotification::CHANNEL_PRODUCTS,
            AppNotification::CHANNEL_OFFER,
            AppNotification::CHANNEL_OFFER_EXPIRY,
            AppNotification::CHANNEL_COUPONS,
            AppNotification::CHANNEL_LOYALTY_POINTS,
        ];
    }

    public function modifyStatus($id, AppNotificationService $service) {
        $appNotification = $service->updateStatus($id);
        $appNotification['message'] = "App Notification Update!";
        return Redirect::back();
    }
}
