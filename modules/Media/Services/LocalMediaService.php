<?php

namespace Modules\Media\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Media\Contracts\MediaManagementInterface;
use Modules\Media\Entities\Media;

class LocalMediaService implements MediaManagementInterface
{
    public function store(UploadedFile $file, string $directoryName)
    {
        $link = Storage::disk($directoryName)->url($file->store('', ['disk' => $directoryName]));
        $storageLink = str_replace(config('app.url') . '/', '', $link);
        $img = \Image::make(public_path($storageLink));



        /* insert watermark at bottom-right corner with 10px offset */

        $img->insert(public_path('watermark.png'), 'bottom-right', 10, 10);



        $img->save(public_path($storageLink));
        return $storageLink;
    }
    public function delete(string $mediaUrl)
    {
        delete_file($mediaUrl);
    }
}
