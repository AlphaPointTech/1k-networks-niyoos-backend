<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class uploadToS3 implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $s3Path;
    protected $localPath;

    public function __construct(String $s3Path, String $localPath)
    {
        $this->s3Path = $s3Path;
        $this->localPath = $localPath;
    }

    public function handle()
    {
        try {
            $fileContent = file_get_contents($this->localPath);
            $uploaded = Storage::disk('s3')->put($this->s3Path, $fileContent, 'public');
            if (!$uploaded) {
                Log::error("Upload of $this->s3Path to S3 failed.");
            }
            else
                unlink($this->localPath);
        }
        catch (\Exception $e) {
            logger($e);
        }

    }
}
