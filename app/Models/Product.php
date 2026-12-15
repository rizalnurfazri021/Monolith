<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'sizes',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Return available sizes as an array of trimmed labels.
     *
     * @return array<int, string>
     */
    public function sizeList(): array
    {
        if (! $this->sizes) {
            return ['ONE SIZE'];
        }

        $parts = array_filter(array_map('trim', explode(',', $this->sizes)));

        return $parts !== [] ? array_values($parts) : ['ONE SIZE'];
    }

    /**
     * Resolve either a full external URL or a locally stored image path.
     */
    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        return asset('storage/'.$this->image);
    }
}
