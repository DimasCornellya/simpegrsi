<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenKepegawaian extends Model
{
    protected $table = 'dokumen_kepegawaian';

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'nama_dokumen',
        'file_path'
    ];
    
    protected $guarded = ['id'];
    
    protected $hidden = [
        'created_at', 
        'updated_at', 
        'deleted_at'
    ];

    protected $dates = ['deleted_at'];
}
