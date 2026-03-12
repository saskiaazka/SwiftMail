<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;

class EmailsController extends Controller
{
    public function welcomeEmail(Request $request)
    {
        $request->validate([
            'to'         => 'required|email',
            'subject'    => 'required|string|max:100',
            'body'       => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:10240',
        ]);

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $file           = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();

            // Simpan ke folder temp di storage
            $attachmentPath = $file->move(storage_path('app/temp'), $attachmentName)->getPathname();
        }

        Mail::to($request->to)->send(new WelcomeMail(
            subject:        $request->subject,
            body:           $request->body,
            senderName:     $request->sender_name ?? config('mail.from.name'),
            attachmentPath: $attachmentPath,
            attachmentName: $attachmentName,
        ));

        // Hapus file temp setelah terkirim
        if ($attachmentPath && file_exists($attachmentPath)) {
            unlink($attachmentPath);
        }

        return response()->json([
            'success' => true,
            'message' => 'Email berhasil dikirim ke ' . $request->to,
        ]);
    }
}