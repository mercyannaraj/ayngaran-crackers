<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = [
        'code', 'name', 'category', 'emoji', 'per',
        'price', 'old_price', 'description', 'is_active'
    ];

    // Category filter scope
    public function scopeByCategory($query, $category) {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }

    // Search scope
    public function scopeSearch($query, $term) {
        if ($term) {
            return $query->where('name', 'like', "%{$term}%");
        }
        return $query;
    }

    // Discount percentage
    public function getDiscountAttribute() {
        if ($this->old_price > 0) {
            return round((($this->old_price - $this->price) / $this->old_price) * 100);
        }
        return 0;
    }
}