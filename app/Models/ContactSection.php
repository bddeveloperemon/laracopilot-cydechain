<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'email',
        'phone',
        'address',
        'social_links',
        'contact_form_enabled',
        'is_active',
    ];

    protected $casts = [
        'social_links' => 'array',
        'contact_form_enabled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}