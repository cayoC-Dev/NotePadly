<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function store(Request $request, Note $note)
    {
        abort_if($note->user_id !== auth()->id(), 403);

        $request->validate([
            'file' => 'required|file|max:10240',
        ]);

        $file = $request->file('file');

        $path = $file->store('attachments', 'private');

        $note->attachments()->create([
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return back();
    }

    public function download(Attachment $attachment)
    {
        abort_if($attachment->note->user_id !== auth()->id(), 403);

        return Storage::disk('private')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }
    
    public function destroy(Attachment $attachment)
    {
        abort_if($attachment->note->user_id !== auth()->id(), 403);

        Storage::disk('private')->delete($attachment->file_path);

        $attachment->delete();

        return back();
    }
}