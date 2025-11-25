<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    protected $guarded = []; // للسماح بالـ mass assignment
    protected $table = 'subscribes'; // تأكد أن اسم الجدول صحيح
}
