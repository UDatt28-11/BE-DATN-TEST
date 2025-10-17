<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    //
    protected $table = 'songs';
    protected $fillable = [
        'title',
        'artist',
        'album',
        'category_id',
        'is_active',
        'image',
    ];
    public $timestamps = true;
    //Mối quan hệ ràng buộc
    public function category(){
        return $this->belongsTo(Category::class);
    }
}