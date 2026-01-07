<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $table = "order";
    protected $fillable = [ "First_name", "Last_name", "Size", "Address","Quantity", "Phone", "Email","URL","created_at","updated_at"];
}
