<?php

namespace App\Helpers;

use App\Helpers\File;
use App\Jobs\uploadToS3;

class Uploader
{
    private $directory;
    private $files = [];

    public function addFile(File $file)
    {
        $this->files[] = $file;
    }

    public function setDirectory($directory)
    {
        $this->directory = $directory;
    }

    public function upload()
    {
        foreach ($this->files as $file) {
            $directory = $file->getDirectory();
            if (empty($directory)) {
                $directory = $this->directory;
            }
            if (!file_exists($directory)) {
                mkdir($directory, 0777, true);
            }
            try {
                $file->get()->move($directory, $file->getName());
            } catch (\FileException $e) {
                //log exception
                continue;
            }
        }
    }

    public function uploadToS3()
    {
        foreach ($this->files as $file) {
            $directory = $file->getDirectory();
            if (empty($directory)) {
                $directory = $this->directory;
            }

            $moved = $file->get()->move(storage_path('temp'), $file->get()->getClientOriginalName());
            $localPath = $moved;
            $s3Path = $directory . '/' . $file->getName();

            try {
                uploadToS3::dispatch($s3Path, $localPath);
            } catch (\Exception $e) {
                logger($e);
            }
        }
    }
}
