<?php

namespace App\Services;

use App\Models\AppImage;
use App\Services\Service;
use Illuminate\Support\Facades\Storage;

class AppImageService extends Service
{
    public function create($request) {
        $IdToBe = (AppImage::latest()->first()->id)+1;
        $path = $request->file('image')->store("media/appimg/$IdToBe", 'public');
        AppImage::create([
            'imageable_type' => $request->imageable_type,
            'imageable_id' => $request->imageable_id,
            'locale' => $request->locale ?? 'en',
            'name' => $request->file('image')->getClientOriginalName(),
            'type' => $request->type ?? 'main',
            'path' => basename($path)
        ]);
    }

    public function update($request, $id) {
        $data = [
            'locale' => $request->locale,
            'type' => $request->type,
        ];
        if($request->hasFile('image')) {
            $data['name'] = $request->file('image')->getClientOriginalName();
            $data['path'] = basename($request->file('image')->store("media/appimg/$id", 'public'));
        }
        AppImage::where('id', $id)->update($data);
    }

    public function delete($id) {
        $image = AppImage::find($id);
        Storage::disk('media')->delete("media/appimg/$image->id/$image->path");
        $image->delete();
    }

}
