<?php

namespace App\Http\Controllers;

use App\Models\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SentEmailController extends Controller
{
    public function index()
    {
        // Admin: tampilkan semua email dari semua user
        // User biasa: hanya milik sendiri
        $query = Auth::user()->is_admin
            ? SentEmail::with('user')->orderBy('created_at', 'desc')
            : SentEmail::with('user')->where('user_id', Auth::id())->orderBy('created_at', 'desc');

        $emails = $query->get()->map(function ($e) {
            return [
                'id'            => $e->id,
                'to'            => $e->to_email,
                'subject'       => $e->subject,
                'body'          => $e->body,
                'senderName'    => $e->sender_name,
                'sentBy'        => $e->user->name ?? '—',
                'sentByEmail'   => $e->user->email ?? '—',
                'hasAttachment' => $e->has_attachment,
                'fileName'      => $e->attachment_name,
                'status'        => $e->status,
                'failReason'    => $e->fail_reason,
                'time'          => $e->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i'),
            ];
        });

        return response()->json(['success' => true, 'emails' => $emails]);
    }

    public function destroy($id)
    {
        $email = SentEmail::findOrFail($id);
        $email->delete();
        return response()->json(['success' => true]);
    }
}