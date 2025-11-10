<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Article extends Model
{
    use HasFactory,SoftDeletes; 


    protected $fillable = [
        'title','slug','content','image_path','is_published','user_id',

       ];
       public function author()
       {
        return $this->belongsTo(User::class);
       }

       public function getImageUrlAttribute()
    {
        return $this->image_path ? asset($this->image_path) : null;
    }
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
