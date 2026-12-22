<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriBerkas extends Model
{
    use HasFactory;
    use SoftDeletes;
    // add table
    protected $table = 'kategori_berkas';
    // add primary key
    protected $primaryKey = 'id_kategori_berkas';

    // add fillable
    protected $fillable = ['id_kategori_berkas', 'nama_kategori_berkas'];
    // add guaded
    protected $guarded = ['id_kategori_berkas'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];
}
