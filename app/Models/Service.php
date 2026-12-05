<?php

namespace App\Models;

use App\Support\PublicImageStorage;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'image',
        'category',
        'status',
    ];

    public function imageUrl(): string
    {
        return app(PublicImageStorage::class)->url($this->image);
    }
}
