<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'town',
        'category',
        'contact_method',
        'message',
        'ip_hash',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function markAsRead(): void
    {
        if (! $this->is_read) {
            $this->is_read = true;
            $this->save();
        }
    }
}