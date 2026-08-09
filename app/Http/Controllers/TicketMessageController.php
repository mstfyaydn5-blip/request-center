<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class TicketMessageController extends Controller
{
    /**
     * Store a new message.
     */
    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        $user = Auth::user();

        abort_unless(
            $user->isManager() || $user->isAdmin() || $ticket->user_id === $user->id,
            403,
            'لا تملك صلاحية إرسال رسائل لهذا الطلب.'
        );

        $request->validate([
            'message' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:20480'],
        ]);

        $isStaff = $user->isManager() || $user->isAdmin();
        $isInternal = $isStaff && $request->boolean('is_internal');

        // لازم تكون رسالة أو ملف
        if (!$request->filled('message') && !$request->hasFile('attachment')) {

            return back()->withErrors([
                'message' => 'يرجى كتابة رسالة أو إرفاق ملف.',
            ]);

        }

        $data = [

            'ticket_id' => $ticket->id,

            'user_id' => Auth::id(),

            'type' => 'text',

            'is_internal' => $isInternal,

            'message' => $request->message,

            'attachment' => null,

            'seen' => false,

        ];

        if ($request->hasFile('attachment')) {

            $file = $request->file('attachment');

            $path = $file->store('ticket-messages', 'public');

            $data['attachment'] = $path;

            $mimeType = $file->getMimeType();

            // A voice note recorded in the browser is wrapped in a WebM/MP4
            // container, which the server's MIME sniffer often reports as
            // "video/webm" or "video/mp4" even though it only has an audio
            // track (audio-only WebM/MP4 is technically still a valid video
            // container). So we trust the form's own "type" hint as a
            // fallback whenever the sniffed MIME type isn't a clean match.
            if (str_starts_with($mimeType, 'image/')) {

                $data['type'] = 'image';

            } elseif (str_starts_with($mimeType, 'audio/') || $request->input('type') === 'voice') {

                $data['type'] = 'voice';

            } else {

                $data['type'] = 'file';

            }

        }

        TicketMessage::create($data);

        // إذا الموظف رد، والتذكرة كانت "بانتظار الموظف" رجّعها "قيد المعالجة"
        // إذا المدير/الأدمن رد (برسالة عادية مو ملاحظة داخلية)، وكانت التذكرة "جديدة" خلها "قيد المعالجة"
        if (! $isInternal) {
            if ($ticket->user_id === Auth::id() && $ticket->status === 'waiting_employee') {
                $ticket->update(['status' => 'in_progress']);
            } elseif ($isStaff && $ticket->status === 'new') {
                $ticket->update(['status' => 'in_progress']);
            }
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم إرسال الرسالة بنجاح.');

    }

    /**
     * Delete message.
     *
     * قاعدة الحذف حسب الدور:
     * - أي مستخدم يقدر يحذف رسالته هو فقط.
     * - الأدمن فقط (وليس المدير) يقدر يحذف أي رسالة كإجراء إشرافي.
     */
    public function destroy(TicketMessage $ticketMessage): RedirectResponse
    {
        $user = Auth::user();

        abort_unless(
            $ticketMessage->user_id === $user->id || $user->isAdmin(),
            403,
            'لا تملك صلاحية حذف هذه الرسالة.'
        );

        $ticket = $ticketMessage->ticket;

        $ticketMessage->delete();

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم حذف الرسالة.');

    }
}
