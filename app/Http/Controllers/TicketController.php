<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TicketController extends Controller
{
    
    private const STATUS_FILTERS = [
        'new' => ['new'],
        'incomplete' => ['new', 'in_progress', 'waiting_employee'],
        'in_progress' => ['in_progress', 'waiting_employee'],
        'completed' => ['resolved', 'closed'],
    ];

   
    public function index(Request $request): View
{
    $user = Auth::user();

    $query = Ticket::with(['user', 'department'])->latest();

  
    if (! $user->isManager() && ! $user->isAdmin()) {
        $query->where('user_id', $user->id);
    }

    $filter = $request->query('filter');

    if ($filter && isset(self::STATUS_FILTERS[$filter])) {
        $query->whereIn('status', self::STATUS_FILTERS[$filter]);
    } else {
        $filter = null;
    }

  
    $employees = collect();

    if ($user->isManager() || $user->isAdmin()) {

        $employees = User::orderBy('name')->get();

        if ($request->filled('employee')) {
            $query->where('user_id', $request->employee);
        }
    }

    $tickets = $query->paginate(10)->withQueryString();

    return view('tickets.index', compact(
        'tickets',
        'filter',
        'employees'
    ));
}

   
    public function create(): View
    {
        $departments = Department::where('active', true)->orderBy('name')->get();

        return view('tickets.create', compact('departments'));
    }

   
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'new';

        $ticket = Ticket::create($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم إنشاء الطلب بنجاح.');
    }

   
    public function show(Ticket $ticket): View
    {
        $this->authorizeAccess($ticket);

        $ticket->load(['user', 'department', 'assignedTo']);

        $messages = $ticket->visibleMessages();

        $isStaff = Auth::user()->isManager() || Auth::user()->isAdmin();

        
        $assignees = $isStaff
            ? User::whereIn('role', ['manager', 'admin'])->orderBy('name')->get()
            : collect();

        return view('tickets.show', compact('ticket', 'messages', 'isStaff', 'assignees'));
    }

   
    public function edit(Ticket $ticket): View
    {
        $this->authorizeAccess($ticket);

        $departments = Department::where('active', true)->orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'departments'));
    }

   
    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeAccess($ticket);

        $user = Auth::user();
        $isStaff = $user->isManager() || $user->isAdmin();

        if ($isStaff) {
            
            $validated = $request->validate([
                'department_id' => ['nullable', 'exists:departments,id'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'priority' => ['required', 'in:low,medium,high,urgent'],
                'status' => ['required', 'in:new,in_progress,waiting_employee,resolved,closed'],
            ]);

            $this->syncClosedAt($validated);
        } else {
          
            abort_if($ticket->status !== 'new', 403, 'لا يمكن تعديل الطلب بعد بدء معالجته.');

            $validated = $request->validate([
                'department_id' => ['nullable', 'exists:departments,id'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'priority' => ['required', 'in:low,medium,high,urgent'],
            ]);
        }

        $ticket->update($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم تحديث الطلب بنجاح.');
    }

  
    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->isManager() || $user->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,waiting_employee,resolved,closed'],
        ]);

        $this->syncClosedAt($validated);

        $ticket->update($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'تم تحديث حالة الطلب.');
    }

  
    public function assign(Request $request, Ticket $ticket): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->isManager() || $user->isAdmin(), 403);

        $validated = $request->validate([
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $ticket->update($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', $validated['assigned_to'] ? 'تم تعيين الطلب.' : 'تم إلغاء التعيين.');
    }

   
    public function destroy(Ticket $ticket): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user->isManager() || $user->isAdmin(), 403);

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'تم حذف الطلب.');
    }

   
    private function syncClosedAt(array &$validated): void
    {
        if (in_array($validated['status'], ['resolved', 'closed'])) {
            $validated['closed_at'] = now();
        } else {
            $validated['closed_at'] = null;
        }
    }

  
    private function authorizeAccess(Ticket $ticket): void
    {
        $user = Auth::user();

        abort_unless(
            $user->isManager() || $user->isAdmin() || $ticket->user_id === $user->id,
            403,
            'لا تملك صلاحية الوصول لهذا الطلب.'
        );
    }
}
