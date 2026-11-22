<?php

namespace App\Models;

//Provides the factory used to generate test users.
use Database\Factories\UserFactory;
//Allows specified attributes to be mass assigned.
use Illuminate\Database\Eloquent\Attributes\Fillable;
//Prevents specified attributes appearing in serialized model output.
use Illuminate\Database\Eloquent\Attributes\Hidden;
//Enables the model's factory functionality.
use Illuminate\Database\Eloquent\Factories\HasFactory;
//
use Illuminate\Database\Eloquent\Relations\HasMany;
//Provides Laravel's authentication functionality for users.
use Illuminate\Foundation\Auth\User as Authenticatable;
//Allows users to receive notifications.
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
//Hidden properties prevent sensitive information, such as passwords, being included when the model is converted into an array or JSON response.
#[Hidden(['password', 'remember_token'])]

//The User model extends Laravel's Authenticatable class rather than the standard Eloquent Model class
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    //usefactory - allows test users to be generated using factories.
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
        //$this refers to the current User class
        //hasMany() tells Eloquent that a user can have multiple Chirp records.
        //Laravel automatically identifies user_id in the chirps table as the foreign key.
        return $this->hasMany(Chirp::class);
    }
}
