<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Grids\FeedbackGrid;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $grid = FeedbackGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.feedback.index', [
            'grid' => $grid
        ]);
    }
}
