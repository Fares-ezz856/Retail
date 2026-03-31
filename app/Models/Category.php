<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Category extends Model
{
    use HasFactory;
    public function tools(){
        return $this->hasMany(Tool::class);
    }
}
