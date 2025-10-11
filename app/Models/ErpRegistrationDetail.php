<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErpRegistrationDetail extends Model
{
    use HasFactory;

   protected $fillable = [
        'name',
        'packaging_material',
        'registration_number',
        'epr_registration_number',
        'category_of_plastic_packaging',
        'thickness',
        'reg_no_of_compostable_biodegradable_plastic',
        'status', 
    ];
}
