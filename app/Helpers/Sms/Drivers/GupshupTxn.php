<?php

namespace App\Helpers\Sms\Drivers;

use Closure;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Stream\StreamInterface;

class GupshupTxn extends Base
{
    /**
     * @var
     */
    private $user;
    /**
     * @var
     */
    private $url;
    /**
     * @var
     */
    private $password;
    /**
     * @var httpClient
     */
    private $httpClient;

    /**
     * @var
     */
    private $mask;

    /**
     * Gupshup constructor.
     *
     * @param $user
     * @param $url
     * @param $password
     */
    public function __construct($user, $url, $password)
    {
        $this->httpClient = new HttpClient();

        $this->setMask('ONEKAY');
        $this->user = $user;
        $this->url = $url;
        $this->password = $password;
    }

    /**
     * @param       $to
     *
     * @param       $view
     * @param array $data
     * @param \Closure $callback
     *
     * @return bool
     * @author Ankit
     */
    public function send($to, $view, array $data = [], Closure $callback = null)
    {
        if ($callback instanceof Closure) {
            call_user_func($callback, $this);
        }
        if (getenv('APP_ENV') == 'local' && empty($to)) {
            return true;
        } elseif (getenv('APP_ENV') == 'local') {
            $to = env('SMS_TEST_NUMBER', 9999);
        }
        $message = $this->setMessage($view, $data);
        \Log::info("sending sms to $to");
        return $this->dispatchMessage($to, $message);
    }

    /**
     * @param $to
     * @param $message
     *
     * @return bool
     * @author Ankit
     */
    private function dispatchMessage($to, $message)
    {
        try {
            $response = $this->httpClient->get($this->url, ['query' => [
                'userid' => $this->user,
                'password' => $this->password,
                'auth_scheme' => 'Plain',
                'method' => 'SendMessage',
                'send_to' => $to,
                'msg' => $message,
                'msg_type' => 'Text',
                'format' => 'json',
                'mask' => $this->mask
            ]]);
            // \Log::info($response->getBody());
        } catch (RequestException $e) {
            \Log::info($e->getMessage());
        }
        return true;
    }

    /**
     * @param mixed $mask
     */
    public function setMask($mask)
    {
        $this->mask = $mask;
    }
}
