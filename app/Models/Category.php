<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
      

    protected $fillable = [
        'english_title',
        'sindhi_title',
        'urdu_title',
    ];
}
