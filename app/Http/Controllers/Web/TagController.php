<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Grids\TagGrid;
use App\Models\Tag;
use App\Services\TagService;
use App\Http\Requests\Web\Tag\StoreRequest;
use App\Http\Requests\Web\Tag\UpdateRequest;
use App\Http\Requests\Web\Tag\ViewRequest;

class TagController extends Controller
{
    public function index (ViewRequest $request)
    {
        $grid = TagGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.tag.index', [
            'grid' => $grid
        ]);
    }

    public function create () {
        return view('web.tag.form');
    }

    public function store (StoreRequest $request, TagService $service)
    {
        $tag = $service->create($request);
        $tag['message'] = "Tag Created!";
        return response()->json($tag);
    }

    public function edit ($id) {
        $tag = Tag::with('products')->findOrFail($id);
        return view('web.tag.form', compact('tag'));
    }

    public function update (UpdateRequest $request, TagService $service) {
        $tag = $service->update($request);
        $tag['message'] = "Tag Updated!";
        return response()->json($tag);
    }

    // public function delete (Request $request, TagService $service){
    //     $tag = $service->delete($request);
    //     $tag['message'] = "Tag Deleted!";
    //     return redirect()->back()->with(compact('tag'));
    // }
}
