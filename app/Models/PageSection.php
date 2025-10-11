<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = ['page_id','type','content','order'];

    protected $casts = [
        'content' => 'array', // Auto convert JSON to PHP array
    ];

    public function page()
    {
        return $this->belongsTo(Page::class); // Each section belongs to a page
    }

    // Automatically set order if not specified
    protected static function booted()
    {
        static::creating(function ($section) {
            if ($section->order === null) {
                $max = self::where('page_id', $section->page_id)->max('order');
                $section->order = is_null($max) ? 0 : $max + 1;
            }
        });
    }
}
