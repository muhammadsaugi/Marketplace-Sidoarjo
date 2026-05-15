<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    // Melindungi ID, tapi mengizinkan kolom lain untuk disimpan secara massal
    protected $guarded = ['id'];
}
