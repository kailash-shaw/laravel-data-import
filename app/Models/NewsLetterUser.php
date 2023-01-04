<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLetterUser extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected function id(): Attribute
    {
        return new Attribute(
            get: fn ($value) => encodeC($value),
            // set: fn ($value) => htmlentities($value),
        );
    }
}
