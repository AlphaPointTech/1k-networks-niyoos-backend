<?php

namespace App\Services;

use App\Models\InfoTabPos;
use App\Services\Service;
use Illuminate\Support\Facades\Storage;

class InfoTabService extends Service
{
    public function get () {
        return InfoTabPos::with('store')->get();
    }

    public function create ($request) {
        $path = $request->file('image')->store("media/info-tab", 'public');

        InfoTabPos::create([
            'link' => $path,
            'status' => (int)$request->status,
            'valid_from' => $request->valid_from,
            'valid_to' => $request->valid_to,
            'store_id' => $request->store_id
        ]);
    }

    public function update ($request, $id) {
        InfoTabPos::where('id', $id)->update([
            'status' => $request->status === 'on' ? 1 : 0,
            'valid_from' => $request->valid_from,
            'valid_to' => $request->valid_to,
            'store_id' => $request->store_id
        ]);
    }

    public function delete ($id) {
        $image = InfoTabPos::find($id);
        Storage::disk('media')->delete($image->link);
        $image->delete();
    }
}
