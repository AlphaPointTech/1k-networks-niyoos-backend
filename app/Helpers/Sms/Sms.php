<?php

namespace App\Helpers\Sms;

use App\Helpers\Sms\Drivers\Gupshup;
use App\Helpers\Sms\Drivers\GupshupTxn;
use App\Helpers\Sms\Drivers\Sns;
use InvalidArgumentException;
use Illuminate\Support\Str;

class Sms
{
    public function __construct()
    {
        $this->defaultDriver=config('sms.default');
    }

    private $defaultDriver;

    public function driver($name = null)
    {
        return $this->resolve($name);
    }

    private function resolve($name)
    {
        $driverMethod = 'create'.Str::of($name)->studly().'Driver';
        if (method_exists($this, $driverMethod)) {
            return $this->{$driverMethod}(config('sms.'.$name));
        } else {
            throw new InvalidArgumentException("Driver [{$name}] is not supported.");
        }
    }

    protected function createSnsDriver($config)
    {
        return new Sns($config['region'], $config['key'], $config['secret'], $config['version']);
    }

    protected function createGupshupDriver($config)
    {
        return new Gupshup($config['user'], $config['url'], $config['password']);
    }

    protected function createGupshupTxnDriver($config)
    {
        return new GupshupTxn($config['user'], $config['url'], $config['password']);
    }

    public function __call($name, $parameter)
    {
        $driver=$this->getDefaultDriver();
        return call_user_func_array([$driver, $name], $parameter);
    }

    private function getDefaultDriver()
    {
        return $this->resolve($this->defaultDriver);
    }
}
