<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type_id',
        'description',
        'status',
        'image',
    ];

    public function type()
    {
        return $this->belongsTo(ProductType::class, 'type_id');
    }
}
