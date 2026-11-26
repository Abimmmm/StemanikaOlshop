<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'products_id',
        'category_id',
        'image',
         'name',
        'desc',
    ];

    public function category(){
            return $this->belongsTo(Category::class, 'category_id', 'category_id');
        }
    }



    // protected function name(): Attribute
    // {

    //     return Attribute::make(
    //         get: fn ($value) => url('p/' . $value),
    //     );
    // }

