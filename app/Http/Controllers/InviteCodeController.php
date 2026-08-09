<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InviteCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InviteCodeController extends Controller
{
    /**
     * عرض جميع أكواد الدعوة
     */
    public function index(): View
    {
        $inviteCodes = InviteCode::with(['department', 'creator', 'usedBy'])
            ->latest()
            ->paginate(15);

        $departments = Department::orderBy('name')->get();

        return view('invite-codes.index', compact('inviteCodes', 'departments'));
    }

    /**
     * توليد كود دعوة جديد
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:employee,manager,admin'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        InviteCode::create([
            'code' => InviteCode::generateUniqueCode(),
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?? null,
            'created_by' => Auth::id(),
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()
            ->route('invite-codes.index')
            ->with('success', 'تم توليد كود الدعوة بنجاح.');
    }

    /**
     * حذف / إلغاء كود دعوة لم يُستخدم بعد
     */
    public function destroy(InviteCode $inviteCode): RedirectResponse
    {
        if ($inviteCode->used_by !== null) {
            return back()->withErrors([
                'code' => 'لا يمكن حذف كود تم استخدامه بالفعل.',
            ]);
        }

        $inviteCode->delete();

        return redirect()
            ->route('invite-codes.index')
            ->with('success', 'تم حذف كود الدعوة.');
    }
}
