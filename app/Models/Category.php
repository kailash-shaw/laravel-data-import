<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected function description(): Attribute
    {
        return new Attribute(
            get: fn ($value) => html_entity_decode($value),
            set: fn ($value) => htmlentities($value),
        );
    }

    protected function title(): Attribute
    {
        return new Attribute(
            get: fn ($value) => ucfirst($value),
        );
    }

    /**
     * Get all of the comments for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function getProductList()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
