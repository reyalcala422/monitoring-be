<?php

namespace App\Models\Patien;

use Illuminate\Database\Eloquent\Model;
use User;

class PatientInfos extends Model
{
    //
    protected $fillable = [
        'user_id',
        'name',
        'ward',
        'status',
    ];
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
