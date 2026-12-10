<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllowedEmail extends Model
{
    protected $table = 'allowed_emails';
    protected $fillable = ['email',  'role'];
}
