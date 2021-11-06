<?php

namespace App\Services;

use App\Services\Service;
use App\Exceptions\ServiceException;
use Illuminate\Http\Request;
use App\Models\Tag;

class TagService extends Service
{
    public function create(Request $request)
    {
        $tag = Tag::create($request->only('name', 'status', 'description', 'type'));
        $tag->save();
        if($request->type == Tag::TYPE_PRODUCT){
            $this->assignProducts($tag, $request);
        }elseif($request->type == Tag::TYPE_CUSTOMER){
            $this->assignCustomers($tag, $request);
        }
        return $tag;
    }

    public function update($request)
    {
        $tag = Tag::find($request->id);
        if (empty($tag)) {
            throw new ServiceException("Tag Not Found");
        }
        $tag->update($request->only('name', 'status', 'description', 'type'));
        if($tag->type == Tag::TYPE_PRODUCT){
            $this->assignProducts($tag, $request);
        }elseif($tag->type == Tag::TYPE_CUSTOMER){
            $this->assignCustomers($tag, $request);
        }
        return $tag;
    }


    private function assignCustomers(Tag $tag, Request $request)
    {
        if($tag->type != Tag::TYPE_CUSTOMER){
            throw new ServiceException("Invalid tag assigned!");
        }
        $tag->customers()->sync($request->customer_ids);
    }


    private function assignProducts(Tag $tag, Request $request)
    {
        if($tag->type != Tag::TYPE_PRODUCT){
            throw new ServiceException("Invalid tag assigned!");
        }
        $tag->products()->sync($request->product_ids);
    }
}
