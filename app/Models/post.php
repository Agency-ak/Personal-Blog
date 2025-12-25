<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    protected $fillable = ['title','text', 'category_id'];

    public function category()
    {
        return $this->belongsTo(category::class);
    }   
}
