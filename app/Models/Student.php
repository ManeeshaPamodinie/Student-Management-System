<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory,Notifiable;
     protected $fillable = [
            'reg_no',
            'name',
            'email',
            'address',
            'DOB',
            'phone_no',
            'password',
            'image',
    
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function setPasswordAttribute($value){
    if (!Hash::needsRehash($value)) {
        $this->attributes['password'] = $value;
    } else {
        $this->attributes['password'] = Hash::make($value); }
    }
}




