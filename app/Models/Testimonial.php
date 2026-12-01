<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_path',
        'alt_text',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function publicUrl(): string
    {
        $disk = Storage::disk(config('admin.profile_disk', 'public'));
        $url = $disk->url($this->image_path);

        if ($disk->exists($this->image_path)) {
            return $url.'?v='.$disk->lastModified($this->image_path);
        }

        return $url;
    }
}
