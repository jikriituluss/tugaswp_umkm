<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
        use HasFactory; 
    
    protected $table = 'mitra';
    protected $primaryKey = 'id';
    protected $fillable = ['*'];
}
