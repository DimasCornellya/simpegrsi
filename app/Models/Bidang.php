<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;
    //
    protected $table = 'bidang';

    protected $primaryKey = 'id_bidang';
    // add fillable
    protected $fillable = ['nama_bidang'];
    // add guaded
    protected $guarded = ['id_bidang'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];
}
