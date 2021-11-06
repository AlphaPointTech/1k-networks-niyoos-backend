<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\Web\Importer\CreateRequest;
use App\Services\ImporterService;
use App\Models\Importer;
use App\Grids\ImporterGrid;

class ImporterController extends Controller
{
    public function index(Request $request)
    {
        $grid = ImporterGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.importer.index', [
            'grid' => $grid
        ]);
	   }

  	 public function store(CreateRequest $request, ImporterService $importerActionService)
     {
          $importerAction = $importerActionService->create($request);
          return response()->json($importerAction);
     }

     public function add(Request $request)
     {
         return view('web.importer.import');
     }
}
