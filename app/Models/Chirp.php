<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

//The Fillable attribute explicitly allows the message field to be mass assigned.
#[Fillable(['message'])]

class Chirp extends Model
{
    public function user():BelongsTo 
    {
        //$this refers to the current Chirp object (an instance of the Chirp class)
        //establishes a relationship between a Chirp and the User who created it using the user_id foreign key
        return $this->belongsTo(User::class);
    }
}
