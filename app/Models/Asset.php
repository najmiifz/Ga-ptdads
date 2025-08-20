<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    // Lindungi dari mass assignment
    protected $guarded = ['id'];

    public function pajak()
    {
        return $this->hasOne(Pajak::class);
    }

    public function servisHistories()
    {
        return $this->hasMany(ServisHistory::class);
    }
}
