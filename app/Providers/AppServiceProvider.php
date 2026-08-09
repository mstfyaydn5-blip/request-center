<?php

namespace App\Providers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewContract;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.navbar', function (ViewContract $view) {
            $user = Auth::user();

            $notifications = collect();

            if ($user) {
                if ($user->isManager() || $user->isAdmin()) {
                    // إشعارات المدير: الطلبات الجديدة التي تحتاج رد أول
                    $notifications = Ticket::with('user')
                        ->where('status', 'new')
                        ->latest()
                        ->take(5)
                        ->get();
                } else {
                    // إشعارات الموظف: طلباته التي بانتظار رده
                    $notifications = Ticket::where('user_id', $user->id)
                        ->where('status', 'waiting_employee')
                        ->latest()
                        ->take(5)
                        ->get();
                }
            }

            $view->with('notifTickets', $notifications);
            $view->with('notifCount', $notifications->count());
        });

        View::composer('layouts.sidebar', function (ViewContract $view) {
            $user = Auth::user();

            if (! $user) {
                return;
            }

            $base = Ticket::query();

            if (! $user->isManager() && ! $user->isAdmin()) {
                $base->where('user_id', $user->id);
            }

            $view->with('ticketCounts', [
                'all' => (clone $base)->count(),
                'incomplete' => (clone $base)->whereIn('status', ['new', 'in_progress', 'waiting_employee'])->count(),
                'in_progress' => (clone $base)->whereIn('status', ['in_progress', 'waiting_employee'])->count(),
                'completed' => (clone $base)->whereIn('status', ['resolved', 'closed'])->count(),
            ]);
        });
    }
}
