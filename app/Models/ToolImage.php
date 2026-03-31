<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class ToolImage extends Model
{
   public function tool(){
    return $this->belongsTo(Tool::class);
   }
}
