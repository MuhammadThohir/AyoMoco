<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
    public function books()
{
    return $this->hasMany(Book::class);
}
}
