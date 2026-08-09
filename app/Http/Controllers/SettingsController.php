<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * الصفحة الرئيسية للإعدادات
     */
    public function index(): View
    {
        return view('settings.index');
    }

    /**
     * الحساب
     */
    public function account(): View
    {
        return view('settings.account', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * الأمان
     */
    public function security(): View
    {
        return view('settings.security');
    }

    /**
     * المظهر
     */
    public function appearance(): View
    {
        return view('settings.appearance');
    }

    /**
     * الإشعارات
     */
    public function notifications(): View
    {
        return view('settings.notifications');
    }

    /**
     * إعدادات الطلبات
     */
    public function tickets(): View
    {
        return view('settings.tickets');
    }

    /**
     * إعدادات النظام
     */
    public function system(): View
    {
        return view('settings.system', [
            'settings' => [
                'system_name'       => Setting::get('system_name', config('app.name')),
                'system_email'      => Setting::get('system_email', ''),
                'timezone'          => Setting::get('timezone', 'Asia/Baghdad'),
                'language'          => Setting::get('language', 'ar'),
                'tickets_per_page'  => Setting::get('tickets_per_page', 10),
                'default_priority'  => Setting::get('default_priority', 'medium'),
                'mail_notifications'=> Setting::get('mail_notifications', true),
            ],
        ]);
    }

    /**
     * حفظ إعدادات النظام
     */
    public function updateSystem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'system_name' => 'required|string|max:255',
            'system_email' => 'nullable|email|max:255',
            'timezone' => 'required|string|max:100',
            'language' => 'required|string|max:10',
            'tickets_per_page' => 'required|integer|min:5|max:100',
            'default_priority' => 'required|in:low,medium,high,urgent',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        Setting::set(
            'mail_notifications',
            $request->boolean('mail_notifications')
        );

        return back()->with('success', 'تم حفظ إعدادات النظام بنجاح.');
    }

    /**
     * لوحة إدارة النظام
     */
public function admin(): View
{
    abort_unless(auth()->user()->isAdmin(), 403);

    return view('settings.admin', [

        'isDownForMaintenance' => app()->isDownForMaintenance(),

        'phpVersion' => PHP_VERSION,

        'laravelVersion' => app()->version(),

        'diskFreeSpace' => @disk_free_space(base_path()),

        'diskTotalSpace' => @disk_total_space(base_path()),

    ]);
}

    /**
     * تنظيف الكاش
     */
    public function cacheClear(): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('optimize:clear');

        return back()->with('success', 'تم تنظيف الكاش بنجاح.');
    }

    /**
     * تحسين النظام
     */
    public function optimize(): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('optimize');

        return back()->with('success', 'تم تحسين النظام بنجاح.');
    }

    /**
     * نسخة احتياطية (مؤقتاً)
     */
    public function backup(): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return back()->with(
            'success',
            'ميزة النسخ الاحتياطي سيتم إضافتها قريباً.'
        );
    }

    /**
     * تشغيل وضع الصيانة
     */
    public function maintenanceOn(): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('down');

        return redirect()
            ->route('settings.admin')
            ->with('success', 'تم تشغيل وضع الصيانة.');
    }

    /**
     * إيقاف وضع الصيانة
     */
    public function maintenanceOff(): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('up');

        return redirect()
            ->route('settings.admin')
            ->with('success', 'تم إيقاف وضع الصيانة.');
    }
}