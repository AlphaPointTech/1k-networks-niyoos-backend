<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Models\Product;

class BarcodeController extends Controller
{
    public function generateLabels($productId, $qty)
    {
        $product = Product::with('vendors')->find($productId);
        $vendor = $product->vendors->where('pivot.vendor_id', '1')->first();
        $pId = $vendor->pivot->vendor_product_identifier;
        $logoPath = env('LOGO_ABSOLUTE_PATH');

        $pdf = SnappyPdf
            ::setOrientation('portrait')
            ->setOption('page-width', '108')
            ->setOption('page-height', '25')
            ->setOption('margin-bottom', 0)
            ->setOption('margin-left', 0)
            ->setOption('margin-right', 0)
            ->setOption('margin-top', 0)
            ->loadView('pdf.labels', compact('product','qty','logoPath','pId'));
        return $pdf->stream();
    }
}
