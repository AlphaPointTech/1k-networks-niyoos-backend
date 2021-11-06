<?php
namespace App\Importers\Excel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ServiceException;
use App\Importers\Excel\Importer;
use App\Services\ProductService;
use App\Http\Requests\Web\Product\ImportPriceRequest;

class ProductPriceImporter extends Importer
{
    protected function onLoaded()
    {
        $rows = $this->rows->first();
        foreach ($rows as $row) {
            $data = $row->toArray();
            if(!$this->validate($data)){
                continue;
            }

            $request = new Request();
            $request->replace($data);

            try {
                // if (empty($row['nt_product_id'])) {
                //     throw new ServiceException("Details missing !");
                // }
                (new ProductService)->importPrices($request);
            } catch (ServiceException $exception) {
                 $data = $row->toArray();
                 $data['error'] = $exception->getMessage();
                 $this->addOutputRow($data);
            }
        }
    }

    protected function rules()
    {
        return (new ImportPriceRequest())->rules();
    }
}
