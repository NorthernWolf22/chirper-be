<?php

namespace App\Models;

//Laravel uses mass assignment when you pass an array of values to methods such as create()
//e.g. $user->chirps()->create([
//     'message' => 'Hello, Chirper!'
//     ]);
//The Fillable attribute explicitly allows the message field to be mass assigned.
use Illuminate\Database\Eloquent\Attributes\Fillable;
//Chirp class extends Laravel's Eloquent Model class, giving it the functionality to interact with the chirps database table.
use Illuminate\Database\Eloquent\Model;
//This allows us to explicitly declare that our relationship method returns a BelongsTo relationship.
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['message'])]
class Chirp extends Model
{
    public function user():BelongsTo 
    {
        //$this refers to the current object (Chirp)
        //establishes a relationship between a Chirp and the User who created it using the user_id foreign key
        return $this->belongsTo(User::class);
    }
}
