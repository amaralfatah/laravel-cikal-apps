<?php

namespace App\Services;

use App\Attachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class AttachmentService
{
    public function store(UploadedFile $file, string $path, string $disk, object|null $transactional, string|null $type = null)
    {

        $attach = [
            'path' => $file->store($path, $disk),
            'transactional_id' => $transactional->id ?? null,
            'transactional_type' => $transactional::class ?? null,
            'type' => $type,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'disk' => $disk,
        ];
        $attachment = [];
        try {
            $attachment = Attachment::query()->create($attach);
            Log::info('berhasil attachment', $attach);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), $attach);
        }

        return $attachment ?? null;
    }

    public function storeMultiple(array $files, string $path, string $disk, object|null $transactional, string|null $type = null)
    {

        $attachments = [];
        foreach($files as $file){
            $attachments[] = [
                'path' => $file->store($path, $disk),
                'transactional_id' => $transactional->id ?? null,
                'transactional_type' => $transactional::class ?? null,
                'type' => $type,
                'file_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'extension' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'disk' => $disk,
            ];
        }

        $attachment = [];
        try {
            $attachment = Attachment::query()->insert($attachments);
            Log::info('berhasil attachment', $attachments);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), $attachments);
        }

        return $attachment ?? null;
    }
}