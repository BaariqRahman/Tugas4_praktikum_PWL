<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }
}
