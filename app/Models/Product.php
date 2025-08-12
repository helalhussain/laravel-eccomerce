<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',

    ];

    protected $casts = [
        'images' => 'array',

    ];
    public function card()
    {
        return $this->hasOne(Card::class);
    }

    // public function stock(){
    //     return $this->hasOne(Stock::class);
    // }


    /**
     * The categories that belong to the Product
     *
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
    public function subcategories()
    {
        return $this->belongsToMany(SubCategory::class,'sub_category_product');
    }

    public function fittings()
    {
        return $this->belongsToMany(Fitting::class);
    }

    /**
     * The sizes that belong to the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function sizes()
    {
        return $this->belongsToMany(Size::class);
    }
    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_color');
    }


}
