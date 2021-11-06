<?php


namespace App\Traits;


use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client as GuzzleClient;

trait RestApi
{

    private function trigger($url, GuzzleClient $client, $body, $oauth = null){
//        Log::info($body);
        try {
            if($oauth!=null){
                $client->addSubscriber($oauth);
            }
            $r = $client->request('POST', $url, [
                'body' => json_encode($body)
            ]);
            $response = $r->getBody()->getContents();
//            Log::info($response);
        } catch (GuzzleException $e) {
            Log::info($e);
            $response = $e->getResponse();
        }
        return $response;
    }
}
