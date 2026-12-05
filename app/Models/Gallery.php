<?php

namespace App\Models;

use App\Support\PublicImageStorage;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'before_image',
        'after_image',
        'status',
        'documented_at',
    ];

    protected function casts(): array
    {
        return [
            'documented_at' => 'date',
        ];
    }

    public function beforeImageUrl(): string
    {
        return app(PublicImageStorage::class)->url($this->before_image);
    }

    public function afterImageUrl(): string
    {
        return app(PublicImageStorage::class)->url($this->after_image);
    }
}
