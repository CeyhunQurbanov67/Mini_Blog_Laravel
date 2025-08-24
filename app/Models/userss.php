<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class userss extends Authenticatable
{
    protected $table = "userss";
    protected $fillable = ["name","email","password"];
}
