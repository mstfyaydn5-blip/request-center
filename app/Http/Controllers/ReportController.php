<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * صفحة التقارير والإحصائيات (مدير/أدمن فقط)
     */
    public function index(): View
    {
        $statusCounts = Ticket::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $priorityCounts = Ticket::select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $departmentCounts = Department::withCount('tickets')
            ->orderByDesc('tickets_count')
            ->get();

        $unassignedCount = Ticket::whereNull('department_id')->count();

        $totalTickets = Ticket::count();

        // الطلبات خلال آخر 6 أشهر
        $months = collect(range(5, 0))->map(function (int $i) {
            $date = now()->subMonths($i);

            return [
                'label' => $date->translatedFormat('M Y'),
                'year' => $date->year,
                'month' => $date->month,
            ];
        });

        $monthlyCounts = $months->map(function (array $m) {
            $count = Ticket::whereYear('created_at', $m['year'])
                ->whereMonth('created_at', $m['month'])
                ->count();

            return [
                'label' => $m['label'],
                'count' => $count,
            ];
        });

        $avgResolutionHours = Ticket::whereNotNull('closed_at')
            ->get()
            ->avg(fn (Ticket $ticket) => abs($ticket->created_at->diffInHours($ticket->closed_at)));

        return view('reports.index', compact(
            'statusCounts',
            'priorityCounts',
            'departmentCounts',
            'unassignedCount',
            'totalTickets',
            'monthlyCounts',
            'avgResolutionHours',
        ));
    }
}
