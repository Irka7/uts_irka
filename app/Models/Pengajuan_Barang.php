<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan_Barang extends Model
{
    use HasFactory;

    protected $table = 'pengajuan__barangs';

    protected $guarded = ['id'];
}
