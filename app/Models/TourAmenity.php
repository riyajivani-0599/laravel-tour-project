<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourAmenity extends Model
{
    protected $table = 'tour_amenities';

    protected $fillable = ['name'];

    public function tours()
    {
        return $this->belongsToMany(Tour::class, 'tour_amenity_bridge', 'amenity_id', 'tour_id')
                    ->withPivot('type')
                    ->withTimestamps();
    }
}