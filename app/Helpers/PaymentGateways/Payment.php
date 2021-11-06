<?php

namespace App\Helpers\PaymentGateways;

use Illuminate\Support\Facades\App;
use App\Helpers\PaymentGateways\Razorpay\Razorpay;

class Payment
{
    private $default='';

    public function __construct()
    {
        $this->default=config('payments.'.config('payments.default'));
    }

    public function driver($name = null)
    {
        return $this->resolve($name);
    }

    private function resolve($name)
    {
        $driverMethod = 'create'.ucfirst($name).'Driver';
        if (method_exists($this, $driverMethod)) {
            return $this->{$driverMethod}(config('payments.'.$name));
        } else {
            throw new \Exception("Driver [{$name}] is not supported.");
        }
    }

    protected function createRazorpayDriver()
    {
        return new Razorpay();
    }

    //
    // protected function createPaytmDriver($config)
    // {
    //     $lib = App::make(PaytmLib::class);
    //     $lib->setUrl($config['url']);
    //     return new Paytm($lib, $config['url'], $config['mid'], $config['merchant_key'], $config['industry_type'], $config['website_web'], $config['website_wap'], $config['callback_url'], $config['upi']);
    // }

    public function __call($name, $parameter)
    {
        $driver=$this->resolve($this->default);
        return call_user_func_array([$driver, $name], $parameter);
    }
}
