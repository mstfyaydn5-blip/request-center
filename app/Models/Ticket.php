<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'department_id',
    'assigned_to',
    'title',
    'description',
    'priority',
    'status',
    'closed_at',
])]
class Ticket extends Model
{
    /**
     * Ticket Owner
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Department
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * الموظف المعيّن على الطلب (من طرف المدير/الأدمن)
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Ticket Messages (كل الرسائل بما فيها الملاحظات الداخلية)
     */
    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    /**
     * الرسائل المرئية حسب الدور (الملاحظات الداخلية تظهر بس للمدير/الأدمن)
     */
    public function visibleMessages()
    {
        $user = auth()->user();
        $isStaff = $user && ($user->isManager() || $user->isAdmin());

        return $this->messages()
            ->when(! $isStaff, fn ($q) => $q->where('is_internal', false))
            ->with('user')
            ->oldest()
            ->get();
    }

    /**
     * عدد الملفات المرفقة بالمحادثة
     */
    public function attachmentsCount(): int
    {
        return $this->messages()->whereNotNull('attachment')->count();
    }
}
