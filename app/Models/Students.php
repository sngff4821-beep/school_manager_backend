<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Students extends Model
{
    // Your actual database table name
    protected $table = 'student';

    protected $fillable = [
        'user_id',
        'major',
        'year',
    ];

    // Student belongs to User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
