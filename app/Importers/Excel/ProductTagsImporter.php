<?php
namespace App\Importers\Excel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ServiceException;
use App\Importers\Excel\Importer;
use App\Models\Tag;
use App\Models\Product;
use App\Http\Requests\Web\Tag\ImportRequest;

class ProductTagsImporter extends Importer
{
    protected function onLoaded()
    {
        $rows = $this->rows->first();
        foreach ($rows as $row) {
            $data = $row->toArray();

            if(!$this->validate($data)){
                continue;
            }

            try {
                    $tag = Tag::find($data['tag_id']);
                    $tag->products()->syncWithoutDetaching($data['product_id']);
            } catch (ServiceException $exception) {
                 $data = $row->toArray();
                 $data['error'] = $exception->getMessage();
                 $this->addOutputRow($data);
            }
        }
    }

    protected function rules()
    {
        return (new ImportRequest())->rules();
    }
}
