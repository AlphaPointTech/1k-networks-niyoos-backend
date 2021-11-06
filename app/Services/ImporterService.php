<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Helpers\File;
use Illuminate\Http\Request;
use App\Services\Service;

use App\Models\Importer;
use App\Jobs\DataImportJob;

class ImporterService extends Service
{
    public function create(Request $request)
    {
        $requestFile = $request->file('file');

        $file = new File($requestFile);
        $fileName = $request->type."-".time().".".$requestFile->getClientOriginalExtension();
        $file->setName($fileName);
        $file->setDirectory(public_path("importer"));
        $file->save();

        $importerAction = new Importer();
        $importerAction->type = $request->type;
        $importerAction->input = $fileName;
        $importerAction->status = Importer::STATUS_PENDING;
      	$importerAction->user_id = Auth::guard('web')->user()->id;
        $importerAction->save();
        DataImportJob::dispatch($importerAction);

        return $importerAction;
    }

    public function setCompleted(Importer $action, $output)
    {
        if (!empty($output)) {
            $action->output = $output;
        }
        $action->status = Importer::STATUS_COMPLETED;
        $action->save();
    }
}
