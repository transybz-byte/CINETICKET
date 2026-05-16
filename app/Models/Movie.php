<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    // Cấp quyền cho phép tương tác với tất cả các cột trong bảng movies
    protected $guarded = [];
}