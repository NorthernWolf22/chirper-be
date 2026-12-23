<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

//The Fillable attribute explicitly allows the message field to be mass assigned.
#[Fillable(['name', 'email', 'password'])]
//Hidden properties prevent sensitive information, such as passwords, being included when the model is converted into an array or JSON response.
#[Hidden(['password', 'remember_token'])]

//The User model extends Laravel's Authenticatable class rather than the standard Eloquent Model class
class User extends Authenticatable
{
    //hasfactory - allows test users to be generated using factories.
    //notifiable - supports notifications, such as email notifications.
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    //Laravel automatically converts attributes into their specified types.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', //Automatically hashes passwords when assigned
        ];
    }

    public function chirps():HasMany 
    {
        //$this refers to the current User object (an instance of the User class)
        //hasMany() tells Eloquent that a user can have multiple Chirp records.
        //Laravel automatically identifies user_id in the chirps table as the foreign key.
        return $this->hasMany(Chirp::class);
    }
}
