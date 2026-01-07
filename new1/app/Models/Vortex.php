<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class vortex extends Model
{
    protected $table = "users";
    protected $fillable = [ "First_name", "Last_name", "Age", "Gender","Address", "Phone", "Email", "Password"];

}
