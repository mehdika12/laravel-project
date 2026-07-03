<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'country', 'activities',
        'rating', 'orders_count', 'revenue', 'street', 'street2', 'city', 'state', 'zip',
        'tax_id', 'partner_level', 'website', 'language',
        'tags', 'is_company', 'image',
    ];
}
