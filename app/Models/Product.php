<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Observers\AssetUploadObserver;

use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand_id', 'bac_category', 'name', 'slug', 'short_description',
        'description', 'image', 'file', 'order', 'status'
    ];

    protected $casts = ['status' => 'string'];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function scopeActive($query)
    {
        return $query->whereRaw('LOWER(status) = ?', ['active']);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Configured BAC category order, then any other categories alphabetically, then product order.
     */
    public function scopeBacOrdered($query)
    {
        $categories = config('bac_categories', []);

        if (!$categories) {
            return $query->ordered();
        }

        $cases = 'CASE bac_category';
        foreach ($categories as $index => $category) {
            $cases .= " WHEN ? THEN {$index}";
        }
        $cases .= ' ELSE ' . count($categories) . ' END';

        return $query->orderByRaw($cases, $categories)
            ->orderBy('bac_category')
            ->orderBy('order');
    }

    protected static function booted(): void
    {
        static::observe(AssetUploadObserver::class);
    }
}
