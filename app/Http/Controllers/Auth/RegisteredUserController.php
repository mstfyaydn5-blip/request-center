<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\InviteCode;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // أول مستخدم بالنظام لا يحتاج كود دعوة (يصبح أدمن تلقائياً)
        $isFirstUser = User::count() === 0;

        return view('auth.register', compact('isFirstUser'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $isFirstUser = User::count() === 0;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        if (! $isFirstUser) {
            $rules['invite_code'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        $role = 'admin';
        $departmentId = null;
        $inviteCode = null;

        if (! $isFirstUser) {
            $inviteCode = InviteCode::where('code', strtoupper($request->invite_code))->first();

            if (! $inviteCode || ! $inviteCode->isValid()) {
                throw ValidationException::withMessages([
                    'invite_code' => 'كود الدعوة غير صحيح أو منتهي الصلاحية أو تم استخدامه من قبل.',
                ]);
            }

            $role = $inviteCode->role;
            $departmentId = $inviteCode->department_id;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'department_id' => $departmentId,
        ]);

        if ($inviteCode) {
            $inviteCode->update([
                'used_by' => $user->id,
                'used_at' => now(),
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
