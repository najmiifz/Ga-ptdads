<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Asset;

class Pajak extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Ini fungsi yang Anda tanyakan, diletakkan di dalam class Pajak
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
