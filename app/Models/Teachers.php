<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teachers extends Model
{
    //
      protected $table = 'teacher';
    protected $fillable = [
        'user_id',
        'subject',
        'phone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
