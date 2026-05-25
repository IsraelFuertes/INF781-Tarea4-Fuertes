<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    /**
     * Campos permitidos
     */
    protected $fillable = [

        'name',

        'email',

        'message',

        'ip_address',

    ];
}