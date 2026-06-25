<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourItinerary extends Model
{
    protected $table = 'tour_itineraries';

    protected $fillable = [
        'tour_id', 
        'day_number', 
        'title', 
        'description'
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }
}