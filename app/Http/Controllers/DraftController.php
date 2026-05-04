<?php

namespace App\Http\Controllers;

use App\Models\Draft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DraftController extends Controller
{
    public function index()
    {
        $drafts = Draft::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($d) => [
                'id'          => $d->id,
                'senderName'  => $d->sender_name,
                'subject'     => $d->subject,
                'recipients'  => $d->recipients,
                'time'        => $d->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i'),
            ]);

        return response()->json(['success' => true, 'drafts' => $drafts]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject'    => 'nullable|string|max:100',
            'sender_name'=> 'nullable|string',
            'recipients' => 'required|array',
        ]);

        $draft = Draft::create([
            'user_id'     => Auth::id(),
            'sender_name' => $request->sender_name,
            'subject'     => $request->subject,
            'recipients'  => $request->recipients,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Draft berhasil disimpan.',
            'draft'   => [
                'id'         => $draft->id,
                'senderName' => $draft->sender_name,
                'subject'    => $draft->subject,
                'recipients' => $draft->recipients,
                'time'       => $draft->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i'),
            ],
        ]);
    }

    public function destroy($id)
    {
        $draft = Draft::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $draft->delete();
        return response()->json(['success' => true, 'message' => 'Draft dihapus.']);
    }
}