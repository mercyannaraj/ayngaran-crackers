<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; // Puthiya Accessor syntax-ku idhu vendum
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model 
{
    use HasFactory;

    protected $fillable = [
        'code', 
        'name', 
        'category', 
        'emoji', 
        'per',
        'price', 
        'old_price', 
        'description', 
        'image', // AdminController-il image save seivadhal idhaiyum fillable-il serkapavum
        'is_active'
    ];

    // Database casts (Emoji prachanai varamaal iruka)
    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
    ];

    // Category filter scope
    public function scopeByCategory($query, $category) 
    {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }

    // Search scope
    public function scopeSearch($query, $term) 
    {
        if ($term) {
            return $query->where('name', 'like', "%{$term}%");
        }
        return $query;
    }

    /**
     * Puthiya Laravel Syntax-il Discount percentage Accessor
     * Blade file-il: $product->discount endru ezhudhinal automatic-aga % varum.
     */
    protected function discount(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->old_price > 0 && $this->old_price > $this->price) {
                    return round((($this->old_price - $this->price) / $this->old_price) * 100);
                }
                return 0;
            }
        );
    }
}