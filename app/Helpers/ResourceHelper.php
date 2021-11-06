<?php

namespace App\Helpers;

class ResourceHelper
{
    public static function AppImagesObject($images) {
        foreach($images as $image) {
            $data[empty($image->type) ? 'main' : $image->type] = [
                'path' => $image->full_path,
                'locale' => $image->locale
            ];
        }
        return $data ?? null;
    }

    public static function moneyValue($value): float {
        return (float) number_format((float) $value, 2, '.', '');
    }
    public static function productStepper($uom) {
        return $uom === 'piece' ? 1 : 0.5;
    }

}
