<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    use SoftDeletes;

    protected $table = 'tours';

    protected $fillable = [
        'title', 
        'about', 
        'highlights', 
        'base_price', 
        'selling_price', 
        'discount', 
        'status'
    ];

    public function amenities()
    {
        return $this->belongsToMany(TourAmenity::class, 'tour_amenity_bridge', 'tour_id', 'amenity_id')
                    ->withPivot('type')
                    ->withTimestamps();
    }

    public function itineraries()
    {
        return $this->hasMany(TourItinerary::class, 'tour_id');
    }
}