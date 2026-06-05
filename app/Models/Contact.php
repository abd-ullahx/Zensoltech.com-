<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    //
    use HasFactory;

    // Table name (optional if same name "contacts")
    protected $table = 'contacts';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'company',
        'phone',
        'email',
        'service',
        'message',
        'status',
    ];
}
