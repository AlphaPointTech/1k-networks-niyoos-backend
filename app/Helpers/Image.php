<?php

namespace App\Helpers;

use App\Models\AppImage;
use App\Models\AppNotification;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Customer;
use App\Models\TicketImage;

class Image
{
    public static function getImageSrc($path, $width, $height)
    {
        if ($width || $height) {
            return config('app.image_url')."/media/cache/".$width."X".$height."/".$path;
        }
        return config('app.s3_url').$path;
    }

    public static function getSrc($object, $width = null, $height = null)
    {
        $path = "media/";
        if ($object instanceof Category && !empty($object->icon)) {
            $path .= "category/$object->id/$object->icon";
        }
        if ($object instanceof Product && !empty($object->image_url)) {
            $path .= "product/$object->nt_id/$object->image_url";
        }
        if ($object instanceof Brand && !empty($object->logo)) {
            $path .= "brand/$object->id/$object->logo";
        }
        if ($object instanceof AppImage && !empty($object->path)) {
            $path .= "appimg/$object->id/$object->path";
        }
        if ($object instanceof Coupon && !empty($object->icon)) {
            $path .= "coupon/$object->id/$object->icon";
        }
        if ($object instanceof Customer && !empty($object->profile_pic)) {
            $path .= "customer_picture/$object->id/$object->profile_pic";
        }
        if ($object instanceof AppNotification && !empty($object->image)) {
            $path .= "appnotifications/$object->id/$object->image";
        }
        if ($object instanceof TicketImage && !empty($object->image)){
            $path .= "tickets/$object->ticket_id/$object->image";
        }

        if(empty($object) || empty($path)) {
            $path .= "default.png";
        }
        return self::getImageSrc($path, $width, $height);
    }
}
