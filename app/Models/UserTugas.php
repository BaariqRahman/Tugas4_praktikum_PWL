<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTugas extends Model
{
    protected $primaryley = 'npm';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable =[
        'npm', 'username', 'first_name', 'last_name', 'email', 'password'
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'user_name', 'npm');
    }
}
