<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'department_id', 'message', 'status', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('status', 'new');
    }

    public function markRead(): void
    {
        if ($this->status === 'new') {
            $this->update(['status' => 'read']);
        }
    }

    public function markProcessed(): void
    {
        $this->update(['status' => 'processed']);
    }
}
