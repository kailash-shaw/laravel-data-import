<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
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
    protected function footer_text(): Attribute
    {
        return new Attribute(
            get: fn ($value) => html_entity_decode($value),
            set: fn ($value) => htmlentities($value),
        );
    }
    protected function id(): Attribute
    {
        return new Attribute(
            get: fn ($value) => encodeC($value),
            // set: fn ($value) => htmlentities($value),
        );
    }
}
