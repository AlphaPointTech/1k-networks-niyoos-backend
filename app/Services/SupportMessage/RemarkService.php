<?php


namespace App\Services\SupportMessage;


use App\Models\SupportMessage;
use App\Models\SupportMessageAttachment;
use App\Models\SupportMessageRemark;
use Illuminate\Http\Request;

trait RemarkService
{
    public function addRemark(Request $request, SupportMessage $supportMessage): SupportMessageRemark
    {
        $remark = new SupportMessageRemark();
        $remark->created_by_id = $request->created_by_id;
        $remark->created_by_type = $request->created_by_type;
        $remark->remark = $request->remark;
        $remark->supportMessage()->associate($supportMessage);
        $remark->save();
        return $remark;
    }

    public function addFiles(Request $request, SupportMessageRemark $remark)
    {
        $files = collect([]);
        foreach ($request->attachments as $file) {
            $attachment = new SupportMessageAttachment();
            $attachment->support_message_remark_id = $remark->id;
            $attachment->file = basename($file->store("media/supportmessages/$remark->id", 'public'));
            $files->push($attachment);
        }
        $remark->attachments()->saveMany($files);
        return $remark;
    }


}
