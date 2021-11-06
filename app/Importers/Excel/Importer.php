<?php

namespace App\Importers\Excel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

use App\Models\Importer as ImporterModel;
use App\Services\ImporterService;

abstract class Importer
{
    private $file;
    private $excel;
    protected $rows;
    protected $importer;
    private $outputRows = [];

    public function __construct(ImporterModel $importerAction)
    {
        $this->importer = $importerAction;
        $this->file = $importerAction->input;
    }

    protected function getFile()
    {
        return $this->file;
    }

    protected function load()
    {
        $filePath = public_path("importer") . "/" . $this->getFile();
        $this->rows = Excel::toCollection(new FileImporter, $filePath);
        return $this;
    }

    protected function addOutputRow($row)
    {
        $this->outputRows[] = $row;
        return $this;
    }

    public function start()
    {
        $this->load();
        $this->onLoaded();
        $this->onCompleted();
    }

    abstract protected function onLoaded();

    protected function onCompleted()
    {
        $fileName = $this->generateOutput();
        (new ImporterService())->setCompleted($this->importer, $fileName);
    }

    private function generateOutput()
    {
        $fileName = null;
        $rows = $this->outputRows;
        if (!empty($rows)) {
            $fileName ="output-" . $this->getFile();
            $export = new FileExporter($rows);
            Excel::store($export, $fileName, 'importer');
        }

        return $fileName;
    }

    protected function rules()
    {
        return [];
    }

    protected function validate($data)
    {
        $validator = Validator::make($data, $this->rules());
        if ($validator->fails()) {
            $errors = implode(' , ', Arr::flatten($validator->errors()->all()));
            $data['error'] = $errors;
            $this->addOutputRow($data);
            return false;
        }
        return true;
    }
}
