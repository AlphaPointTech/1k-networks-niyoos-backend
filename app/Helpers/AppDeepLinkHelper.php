<?php

namespace App\Helpers;

use GuzzleHttp\Client as GuzzleClient;

class AppDeepLinkHelper
{

    const TYPE_ORDER = "order";

    private $type, $type_id, $server_key;

    public function __construct($type, $type_id)
    {
        $this->type = $type;
        $this->type_id = $type_id;
        $this->server_key = env('CONSUMER_APP_FIREBASE_API_KEY', '');
    }

    public function generate() {
        if ($this->type === self::TYPE_ORDER) {
            return $this->GenerateOrderDeepLink();
        }
    }

    private function GenerateOrderDeepLink () {
        $deep_link = "https://1knetworks.page.link/appLink/consumer/orderDetails/{$this->type_id}";
        $package_name = env("CONSUMER_APP_PACKAGE");
        $minimum_version = "20004";
        $fallback_link = "https://1knetworks.page.link/appLink/consumer/orderHistory";
        $long_link = "https://1knetworks.page.link/?link={$deep_link}&apn={$package_name}&amv={$minimum_version}&afl={$fallback_link}";
        $body = [
            "longDynamicLink" => $long_link,
            "suffix" => [
                "option" =>"UNGUESSABLE"
            ]
        ];

        $response = $this->fetchShortLink($body);
        return $response->shortLink;
    }

    private function fetchShortLink($body) {

        $url = 'https://firebasedynamiclinks.googleapis.com/v1/shortLinks?key='.$this->server_key;

        $headers = [
            'Content-Type' => 'application/json',
        ];

        $client = new GuzzleClient([
            'headers' => $headers
        ]);

        $r = $client->request('POST', $url, [
            'body' => json_encode($body)
        ]);

        return json_decode($r->getBody());
    }


}
