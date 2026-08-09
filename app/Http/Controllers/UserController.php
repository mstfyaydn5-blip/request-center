<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * عرض جميع المستخدمين (مدير/أدمن فقط)
     */
    public function index(Request $request): View
    {
        $query = User::with('department')->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->query('role'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->query('department_id'));
        }

        $users = $query->paginate(15)->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('users.index', compact('users', 'departments'));
    }

    /**
     * صفحة تعديل مستخدم
     */
    public function edit(User $user): View
    {
        $departments = Department::orderBy('name')->get();

        return view('users.edit', compact('user', 'departments'));
    }

    /**
     * تحديث دور/قسم المستخدم
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'role' => 'لا يمكنك تعديل صلاحياتك الخاصة من هذه الصفحة، استخدم صفحة الملف الشخصي.',
            ]);
        }

        $validated = $request->validate([
            'role' => ['required', 'in:employee,manager,admin'],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);

        // لا تسمح بإزالة آخر أدمن بالنظام
        if ($user->isAdmin() && $validated['role'] !== 'admin') {
            $remainingAdmins = User::where('role', 'admin')->where('id', '!=', $user->id)->count();

            if ($remainingAdmins === 0) {
                return back()->withErrors([
                    'role' => 'لا يمكن تغيير دور آخر أدمن بالنظام.',
                ]);
            }
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * حذف مستخدم
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'user' => 'لا يمكنك حذف حسابك الخاص من هذه الصفحة.',
            ]);
        }

        if ($user->isAdmin()) {
            $remainingAdmins = User::where('role', 'admin')->where('id', '!=', $user->id)->count();

            if ($remainingAdmins === 0) {
                return back()->withErrors([
                    'user' => 'لا يمكن حذف آخر أدمن بالنظام.',
                ]);
            }
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم حذف المستخدم.');
    }
}
