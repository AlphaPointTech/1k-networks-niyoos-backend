<?php

namespace App\Helpers\Sms\Drivers;

use Closure;
use Illuminate\Support\Facades\View;

/**
 * Class Base
 *
 * @package Postcard\Helpers\Sms\Drivers
 * @author  Ankit
 */
abstract class Base
{
    /**
     * @param $view
     * @param array $data
     *
     * @return string
     * @author Ankit
     */
    protected function setMessage($view, array $data)
    {
        return View::make($view, $data)->render();
    }

    /**
     * @param $to
     * @param $view
     * @param array $data
     * @param \Closure|null $callback
     *
     * @return mixed
     * @author Ankit
     */
    abstract public function send($to, $view, array $data = [], Closure $callback = null);
}
