<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactMessage::latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $messages = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => ContactMessage::count(),
            'new' => ContactMessage::where('status', ContactMessage::STATUS_NEW)->count(),
            'replied' => ContactMessage::where('status', ContactMessage::STATUS_REPLIED)->count(),
        ];

        return view('admin.contact-messages.index', compact('messages', 'stats'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        if ($contactMessage->status === ContactMessage::STATUS_NEW) {
            $contactMessage->update(['status' => ContactMessage::STATUS_READ]);
        }

        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    public function reply(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'reply_notes' => ['required', 'string', 'max:2000'],
        ]);

        $actor = Auth::user();

        $contactMessage->update([
            'status' => ContactMessage::STATUS_REPLIED,
            'reply_notes' => $validated['reply_notes'],
            'replied_by' => $actor->id,
            'replied_at' => now(),
        ]);

        AuditLog::record('CONTACT_MESSAGE_REPLIED', $contactMessage, null, [
            'name' => $contactMessage->name,
            'subject' => $contactMessage->subject,
        ], $actor->id);

        return back()->with('success', 'Catatan tindak lanjut pesan telah disimpan dan status diperbarui menjadi Terbalas.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $subject = $contactMessage->subject;
        $contactMessage->delete();

        AuditLog::record('CONTACT_MESSAGE_DELETED', null, ['subject' => $subject], null, Auth::id());

        return redirect()->route('admin.contact-messages.index')->with('success', 'Pesan pengunjung berhasil dihapus.');
    }
}
