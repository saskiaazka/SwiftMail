<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class EmailsController extends Controller
{
    public function welcomeEmail(Request $request)
    {
        $request->validate([
            'to'          => 'required|email',
            'subject'     => 'required|string|max:100',
            'body'        => 'required|string',
            'sender_name' => 'nullable|string',
            'attachment'  => 'nullable|file|mimes:png,pdf|max:10240',
        ]);

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            // Validasi tambahan: hanya PNG dan PDF
            $allowedMimes = ['image/png', 'application/pdf'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return response()->json([
                    'success' => false,
                    'bounce'  => false,
                    'type'    => 'invalid_attachment',
                    'message' => 'Lampiran tidak sesuai dengan kriteria yang ada. Hanya PNG dan PDF yang diizinkan.',
                ], 422);
            }

            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store('temp', 'local');
        }

        // Cek domain MX record — email penerima tidak ditemukan
        $emailDomain = substr(strrchr($request->to, '@'), 1);
        $hasMX       = checkdnsrr($emailDomain, 'MX');

        if (!$hasMX) {
            SentEmail::create([
                'user_id'         => Auth::id(),
                'sender_name'     => $request->sender_name,
                'to_email'        => $request->to,
                'subject'         => $request->subject,
                'body'            => $request->body,
                'has_attachment'  => (bool) $attachmentPath,
                'attachment_name' => $attachmentName,
                'status'          => 'failed',
                'fail_reason'     => 'Email penerima tidak ditemukan.',
            ]);

            if ($attachmentPath) Storage::disk('local')->delete($attachmentPath);

            return response()->json([
                'success'     => false,
                'bounce'      => true,
                'type'        => 'email_not_found',
                'message'     => 'Email penerima tidak ditemukan.',
                'to'          => $request->to,
                'subject'     => $request->subject,
                'body'        => $request->body,
                'sender_name' => $request->sender_name,
            ]);
        }

        try {
            Mail::to($request->to)->send(new WelcomeMail(
                $request->subject,
                $request->body,
                $request->sender_name,
                $attachmentPath ? Storage::disk('local')->path($attachmentPath) : null,
                $attachmentName
            ));

            SentEmail::create([
                'user_id'         => Auth::id(),
                'sender_name'     => $request->sender_name,
                'to_email'        => $request->to,
                'subject'         => $request->subject,
                'body'            => $request->body,
                'has_attachment'  => (bool) $attachmentPath,
                'attachment_name' => $attachmentName,
                'status'          => 'sent',
                'fail_reason'     => null,
            ]);

            if ($attachmentPath) Storage::disk('local')->delete($attachmentPath);

            return response()->json(['success' => true, 'message' => 'Email berhasil dikirim.']);

        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();

            // Deteksi SMTP error: email penerima tidak ditemukan (kode 550/551/553)
            $isNotFound =
                str_contains($errorMessage, '550') ||
                str_contains($errorMessage, '551') ||
                str_contains($errorMessage, '553') ||
                str_contains(strtolower($errorMessage), 'user unknown') ||
                str_contains(strtolower($errorMessage), 'does not exist') ||
                str_contains(strtolower($errorMessage), 'no such user') ||
                str_contains(strtolower($errorMessage), 'invalid address') ||
                str_contains(strtolower($errorMessage), 'mailbox not found') ||
                str_contains(strtolower($errorMessage), 'recipient address rejected');

            $failReason = $isNotFound
                ? 'Email penerima tidak ditemukan.'
                : 'Gagal mengirim: ' . $errorMessage;

            SentEmail::create([
                'user_id'         => Auth::id(),
                'sender_name'     => $request->sender_name,
                'to_email'        => $request->to,
                'subject'         => $request->subject,
                'body'            => $request->body,
                'has_attachment'  => (bool) $attachmentPath,
                'attachment_name' => $attachmentName,
                'status'          => 'failed',
                'fail_reason'     => $failReason,
            ]);

            if ($attachmentPath) Storage::disk('local')->delete($attachmentPath);

            return response()->json([
                'success'     => false,
                'bounce'      => true,
                'type'        => $isNotFound ? 'email_not_found' : 'smtp_error',
                'message'     => $failReason,
                'to'          => $request->to,
                'subject'     => $request->subject,
                'body'        => $request->body,
                'sender_name' => $request->sender_name,
            ], 500);
        }
    }
}