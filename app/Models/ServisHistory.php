<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Asset;

class ServisHistory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Fungsi yang sama juga diletakkan di dalam class ServisHistory
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
