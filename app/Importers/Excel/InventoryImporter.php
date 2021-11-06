<?php
namespace App\Importers\Excel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ServiceException;
use App\Importers\Excel\Importer;

use App\Http\Requests\Web\Inventory\CreateRequest;
use App\Services\InventoryService;
use App\Models\Product;

class InventoryImporter extends Importer
{
    protected function onLoaded()
    {
        $inventoryService=new InventoryService();

        $rows = $this->rows->first();
        foreach ($rows as $row) {
            $request = new Request();
            $data = $row->toArray();
            $request->replace($data);
            if(!$this->validate($data)){
                continue;
            }
            try {
                $product = Product::whereHas('vendors', function($query) use($request) {
                              $query->where('vendor_product_identifier', $request->nt_product_id)->where('vendor_id', 1);
                           })->first();
                if (empty($product)) {
                  throw new ServiceException("Product invalid!");
                }
                $request->merge(['product_id' => $product->id]);
                $inventoryService->createOrUpdate($request);
            } catch (ServiceException $exception) {
                 $data['error'] = $exception->getMessage();
                 $this->addOutputRow($data);
            }
        }
    }

    protected function rules()
    {
        return (new CreateRequest())->rules();
    }


}
