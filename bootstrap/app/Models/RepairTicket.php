<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepairTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number', 'customer_name', 'contact_number',
        'device_type', 'device_model', 'problem_description', 'status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(TicketItem::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusLog::class);
    }
}
