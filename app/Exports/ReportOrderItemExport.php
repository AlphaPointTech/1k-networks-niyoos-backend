<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportOrderItemExport implements FromQuery, WithHeadings, WithMapping
{

    use Exportable;

    private $startDate, $endDate, $gasoil_tag;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->gasoil_tag = Tag::where("name", "GASOIL")->first();
    }

    public function headings(): array
    {
        return [
            'Store Name',
            'PID',
            'Niyotail PID',
            'Product Name',
            'Price',
            'Original price',
            'Absolute change in SP',
            '% change in SP',
            'Manual discount',
            '% of Manual discount',
            'Platform',
            'OrderId',
            'Tag'
        ];
    }

    public function map($orderItem): array
    {
        $order_ref_id = $orderItem->order->ref_id;
        $price = $orderItem->price;
        $original_price = $orderItem->original_price;

        $order = $orderItem->order;
        $store_name = $order->loadMissing('store')->store->name;
        $platform = $order->platform;

        $product = $orderItem->product;
        $product_name = $product->name;
        $product_tags = $product->loadMissing('tags')->tags;
        $product_vendor_id = $product->vendors()->first()->pivot->vendor_product_identifier;

        Log::info($product_vendor_id);

        $tag = "NON GASOIL";
        if ($product_tags->count() > 0){
            foreach ($product_tags as $product_tag) {
                if ($product_tag->id == $this->gasoil_tag->id) {
                    $tag = "GASOIL";
                }
            }
        }

        $discounts = $orderItem->discounts;
        $manualDiscount = "0";
        $totalDiscount = $orderItem->discount;

        foreach ($discounts as $discount) {
            if (empty($discount->rule_id)){
                $manualDiscount += $discount->value;
            }
        }

        $percentage_of_manual_discount = $this->percentageOfManualDiscount($totalDiscount, $manualDiscount);

        $percentage_change_in_sp = $this->percentageChangeInSp($original_price, $price);

        return [
            $store_name,
            $product->id,
            $product_vendor_id,
            $product_name,
            $price,
            $original_price,
            $price - $original_price,
            $percentage_change_in_sp,
            $manualDiscount,
            $percentage_of_manual_discount,
            $platform,
            $order_ref_id,
            $tag
        ];
    }

    public function query()
    {
        return OrderItem::query()->with('discounts')->with('order')->with("product")
        ->whereRaw('order_items.price <> order_items.original_price')
        ->whereBetween('created_at', [$this->startDate, $this->endDate]);
    }

    private function percentageOfManualDiscount($totalDiscount, $manualDiscount) {
        if ($totalDiscount != 0 && $manualDiscount !== "0"){
            return round(( $manualDiscount / $totalDiscount ) * 100, 3);
        }
        return "0";
    }

    private function percentageChangeInSp($original_price, $price){
        return round((($price - $original_price) / ($original_price)) * 100, 3);
    }
}
