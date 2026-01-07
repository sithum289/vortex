<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class admin extends Model
{
    protected $table = "admin";
    protected $fillable = [ "First_name", "Last_name", "Gender", "Email", "Password"];
}
