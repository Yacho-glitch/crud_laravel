<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['nomModule', 'duree'];
    public function inscriptions() {
        return $this->hasMany(Inscription::class);
    }
}
