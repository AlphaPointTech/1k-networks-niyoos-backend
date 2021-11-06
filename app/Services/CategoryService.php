<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
/**
 * Class CategoryService
 *
 * @package App\Services
 *
 */
class CategoryService extends Service
{
    public function create(Request $request)
    {
        $category = new Category();
        $category = DB::transaction(function () use ($category, $request) {
            $category->name = $request->name;
            $category->parent_id = $request->parent_id;
            $category->save();
            return $category;
        });
        return $category;
    }

    public function update(Request $request)
    {
        $category = Category::find($request->id);
        if (empty($category)) {
            throw new ServiceException('Invalid Category');
        }
        $category->name = $request->name;
        $category->parent_id = $request->parent_id;
        $category->save();
    }

    public function delete($id)
    {
        $category = Category::find($id);
        if (empty($category)) {
            throw new ServiceException('Invalid Category');
        }
        return $category->delete();
    }
}
