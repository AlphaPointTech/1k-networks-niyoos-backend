<?php
namespace App\Helpers\PaymentGateways;

class PaymentGatewayResponse
{
    private $success = true;

    private $reason = '';

    private $orderId = null;

    private $amount = null;

    private $verifyResponse='';

    public function getReason()
    {
        return $this->reason;
    }

    public function setReason($reason)
    {
        $this->reason = $reason;
        return $this;
    }

    public function isSuccess()
    {
        return $this->success;
    }

    public function setSuccess($success)
    {
        $this->success = $success;
        return $this;
    }

    public function getOrderId()
    {
        return $this->orderId;
    }

    public function setOrderId($orderId)
    {
        $this->orderId = $orderId;
        return $this;
    }

    public function getVerifyResponse()
    {
        return $this->verifyResponse;
    }

    public function setVerifyResponse($verifyResponse)
    {
        $this->verifyResponse = $verifyResponse;
        return $this;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function setAmount($amount)
    {
        $this->amount = $amount;
        return $this;
    }
}
