<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserDetail extends Model
{
    use HasFactory;

    public function user()
    {
        // each user has one user_details / each user_details belongs to a single user
        return $this->belongsTo(User::class);
    }
}
