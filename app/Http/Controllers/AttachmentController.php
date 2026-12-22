<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function download(Request $request, Complaint $complaint): StreamedResponse
    {
        $this->authorize('downloadAttachment', $complaint);

        if (! $complaint->attachment || ! Storage::disk('local')->exists($complaint->attachment)) {
            abort(404, 'Attachment file not found.');
        }

        return Storage::disk('local')->download(
            $complaint->attachment,
            $complaint->attachment_original_name ?? basename($complaint->attachment)
        );
    }

    public function preview(Request $request, Complaint $complaint): StreamedResponse
    {
        $this->authorize('downloadAttachment', $complaint);

        if (! $complaint->attachment || ! Storage::disk('local')->exists($complaint->attachment)) {
            abort(404, 'Attachment file not found.');
        }

        return Storage::disk('local')->response($complaint->attachment);
    }
}
