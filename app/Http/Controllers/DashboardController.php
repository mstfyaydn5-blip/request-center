<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isManager() || $user->isAdmin()) {

            $stats = [
                'new' => Ticket::where('status', 'new')->count(),
                'in_progress' => Ticket::where('status', 'in_progress')->count(),
                'waiting_employee' => Ticket::where('status', 'waiting_employee')->count(),
                'resolved' => Ticket::where('status', 'resolved')->count(),
                'closed' => Ticket::where('status', 'closed')->count(),
                'total' => Ticket::count(),
            ];

            $tickets = Ticket::with(['user', 'department'])
                ->latest()
                ->take(10)
                ->get();

            return view('dashboard', compact('stats', 'tickets'));
        }

        $stats = [
            'new' => Ticket::where('user_id', $user->id)->where('status', 'new')->count(),
            'in_progress' => Ticket::where('user_id', $user->id)->where('status', 'in_progress')->count(),
            'waiting_employee' => Ticket::where('user_id', $user->id)->where('status', 'waiting_employee')->count(),
            'resolved' => Ticket::where('user_id', $user->id)->where('status', 'resolved')->count(),
            'closed' => Ticket::where('user_id', $user->id)->where('status', 'closed')->count(),
            'total' => Ticket::where('user_id', $user->id)->count(),
        ];

        $tickets = Ticket::with('department')
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('stats', 'tickets'));
    }
}