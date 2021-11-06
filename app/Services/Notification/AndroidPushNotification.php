<?php


namespace App\Services\Notification;

use App\Helpers\Image;
use App\Models\AppNotification;
use App\Services\Service;
use App\Traits\RestApi;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class AndroidPushNotification extends Service
{
    use RestApi;


    public function send(AppNotification $appNotification, $tokens)
    {
        //$url = 'https://fcm.googleapis.com/v1/projects/android-1k/messages:send';
        $serverKey = config('app.fcm_server_key');
        $url = 'https://fcm.googleapis.com/fcm/send';
        $headers = [
            'Authorization' => "key=" . $serverKey,
            'Content-Type' => 'application/json',
        ];

        $client = new GuzzleClient([
            RequestOptions::HEADERS => $headers
        ]);

        $body = [
            'data' => [
                'tracking_id' => $appNotification->id ?? null,
                'type' => "$appNotification->android_type",
                'title' => "$appNotification->title",
                'message' => $appNotification->description ?? null,
                'imageUrl' => $appNotification->image ? Image::getSrc($appNotification) : null,
                'actionUrl' => $appNotification->action_url ?? null,
            ],
            'registration_ids' => $tokens
        ];
        return $this->trigger($url, $client, $body);
    }

    public function sendAll(AppNotification $appNotification)
    {
        //$url = 'https://fcm.googleapis.com/v1/projects/android-1k/messages:send';
        $serverKey = config('app.fcm_server_key');
        $url = 'https://fcm.googleapis.com/fcm/send';
        $headers = [
            'Authorization' => "key=" . $serverKey,
            'Content-Type' => 'application/json',
        ];

        $client = new GuzzleClient([
            RequestOptions::HEADERS => $headers
        ]);
        if (App::environment('production')) {
            $topic = '/topics/general';
        } else {
            $topic = '/topics/test';
        }
        $body = [
            'to' => $topic,
            'data' => [
                'tracking_id' => $appNotification->id ?? null,
                'type' => "$appNotification->android_type",
                'title' => "$appNotification->title",
                'message' => $appNotification->description ?? null,
                'imageUrl' => $appNotification->image ? Image::getSrc($appNotification) : null,
                'actionUrl' => $appNotification->action_url ?? null,
            ]
        ];
        return $this->trigger($url, $client, $body);
    }

    public function sendToTopic(AppNotification $appNotification, $topic)
    {
        //$url = 'https://fcm.googleapis.com/v1/projects/android-1k/messages:send';
        $serverKey = config('app.fcm_server_key');
        $url = 'https://fcm.googleapis.com/fcm/send';
        $headers = [
            'Authorization' => "key=" . $serverKey,
            'Content-Type' => 'application/json',
        ];

        $client = new GuzzleClient([
            RequestOptions::HEADERS => $headers
        ]);

        $body = [
            'to' => "/topics/" . $topic,
            'data' => [
                'tracking_id' => $appNotification->id ?? null,
                'type' => "$appNotification->android_type",
                'title' => "$appNotification->title",
                'message' => $appNotification->description ?? null,
                'imageUrl' => $appNotification->image ? Image::getSrc($appNotification) : null,
                'actionUrl' => $appNotification->action_url ?? null,
            ]
        ];
        return $this->trigger($url, $client, $body);
    }

    public function subscribeTopic($topicName, $tokens)
    {
        $serverKey = config('app.fcm_server_key');
        $url = 'https://iid.googleapis.com/iid/v1:batchAdd';
        $headers = [
            'Authorization' => "key=" . $serverKey,
            'Content-Type' => 'application/json',
        ];
        $client = new GuzzleClient([
            RequestOptions::HEADERS => $headers
        ]);

        $body = [
            'to' => "/topics/" . $topicName,
            'registration_tokens' => $tokens
        ];

        return $this->trigger($url, $client, $body);
    }

    public function unSubscribeTopic($topicName, $tokens)
    {
        $serverKey = config('app.fcm_server_key');
        $url = 'https://iid.googleapis.com/iid/v1:batchRemove';
        $headers = [
            'Authorization' => "key=" . $serverKey,
            'Content-Type' => 'application/json',
        ];
        $client = new GuzzleClient([
            RequestOptions::HEADERS => $headers
        ]);

        $body = [
            'to' => "/topics/" . $topicName,
            'registration_tokens' => $tokens
        ];

        return $this->trigger($url, $client, $body);
    }
}
