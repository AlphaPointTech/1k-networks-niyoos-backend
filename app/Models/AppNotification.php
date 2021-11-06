<?php

namespace App\Models;

use App\Helpers\Image;

class AppNotification extends Model
{
    const TYPE_GENERAL = "general";
    const TYPE_ORDER_STATUS = "order_status";
    const TYPE_NEW_PRODUCTS = "new_products";
    const TYPE_NEW_OFFER = "new_offer";
    const TYPE_OFFER_EXPIRY = "offer_expiry";
    const TYPE_COUPONS = "coupons";
    const TYPE_LOYALTY_POINTS = "loyalty_points";

   const CHANNEL_GENERAL = ["id" => "com.niyotail.consumer.channel.General", "name" => "General"];
   const CHANNEL_ORDER_STATUS = ["id" => "com.niyotail.consumer.channel.Order Status", "name" => "Order Status"];
   const CHANNEL_PRODUCTS = ["id" => "com.niyotail.consumer.channel.Products", "name" => "Products"];
   const CHANNEL_OFFER = ["id" => "com.niyotail.consumer.channel.Offer", "name" => "Offer"];
   const CHANNEL_OFFER_EXPIRY = ["id" => "com.niyotail.consumer.channel.Offer Expiry", "name" => "Offer Expiry"];
   const CHANNEL_COUPONS = ["id" => "com.niyotail.consumer.channel.Coupons", "name" => "Coupons"];
   const CHANNEL_LOYALTY_POINTS = ["id" => "com.niyotail.consumer.channel.Loyalty Points", "name" => "Loyalty Points"];

    protected $fillable = ['title',
        'description',
        'image',
        'action_url',
        'android_type',
        'published_date',
        'active',
        'sent'];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function getFullPathAttribute() {
        return Image::getSrc($this);
    }
}
