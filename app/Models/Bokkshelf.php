<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bokkshelf extends Model
{
    protected $fillabel = ['code', 'name'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
