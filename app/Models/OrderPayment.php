<?php
namespace App\Models;

use App\Models\Model;
use App\Queries\OrderPaymentQueries;

class OrderPayment extends Model
{
    use OrderPaymentQueries;

    const METHOD_CASH = "cash";
    const METHOD_CARD = "card";
    const METHOD_WALLET = "wallet";
    const METHOD_UPI = "upi";
    const METHOD_ONLINE = "online";
    // const METHOD_LOYALTY = "loyalty";
    const METHOD_POINTS = "points";

    const STATUS_PENDING = "pending";
    const STATUS_CANCELLED = "cancelled";
    const STATUS_COMPLETED = "completed";

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
