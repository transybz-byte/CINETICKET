<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    // Khắc phục lỗi Mass Assignment khi lưu vé
    protected $guarded = [];
}