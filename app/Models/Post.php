<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Post extends Model
{

    use HasFactory;
    protected $fillable = [
        'title',
        'author',
        'slug',
        'body',
    ];

    protected $with = ['author', 'category'];
    public function author() {
        return $this->belongsTo(User::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }


}

