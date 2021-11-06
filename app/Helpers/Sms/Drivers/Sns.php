<?php

namespace App\Helpers\Sms\Drivers;

use Aws\Sns\SnsClient;
use Closure;

class Sns extends Base
{
    private $client;

    public function __construct($region, $key, $secret, $version)
    {
        $this->client =  new SnsClient([
            'region'  => $region,
            'version' => $version,
            'credentials' => ['key' => $key, 'secret' => $secret]
        ]);
    }


    public function send($to, $view, array $data = [], Closure $callback = null)
    {
        if (getenv('APP_ENV') == 'local' && empty($to)) {
            return true;
        } elseif (getenv('APP_ENV') == 'local') {
            $to = env('SMS_TEST_NUMBER');
        }
        $message = $this->setMessage($view, $data);
        $to = explode(',', $to);
        foreach ($to as $number) {
            $this->dispatchMessage($number, $message);
        }
    }


    private function dispatchMessage($to, $message)
    {
        try {
            $result = $this->client->publish([
                'Message' => $message,
                'PhoneNumber' => $to,
                'MessageAttributes' => ['AWS.SNS.SMS.SMSType' =>
                    ['DataType'=>'String','StringValue'=>'Transactional']
                ]]);
        } catch (\Exception $e) {
            return false;
        }
        return $messageID = $result->get('MessageId');
    }
}
