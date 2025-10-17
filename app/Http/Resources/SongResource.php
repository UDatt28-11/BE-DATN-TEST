<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongResource extends JsonResource
{
    public function toArray($request)
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'artist' => $this->artist,
        'album' => $this->album,
        'category' => $this->category->name ?? null,
        'image' => $this->image ? asset($this->image) : null,
        'is_active' => $this->is_active == 1 ? 'Active' : 'Inactive',
        'created_at' => $this->created_at->format('Y-m-d H:i:s'),
    ];
}

}