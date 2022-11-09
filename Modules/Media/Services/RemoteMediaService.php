<?php

namespace Modules\Media\Services;

use Illuminate\Http\UploadedFile;
use Modules\Media\Contracts\MediaManagementInterface;


class RemoteMediaService implements MediaManagementInterface
{
    public function store(UploadedFile $file, string $directoryName)
    {
        return;
    }
    public function delete(string $mediaUrl)
    {
    }
}