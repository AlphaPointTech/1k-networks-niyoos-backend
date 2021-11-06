<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\InfoTabPos;

class InfoTabController extends Controller
{
    public function index ()
    {
        $data = InfoTabPos::where('status', 1)->get();
        return response()->json($data); 
    }
}
