<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
//Laravel's base class for API Resources. 
use Illuminate\Http\Resources\Json\JsonResource;

//$this: Inside a resource, $this represents the underlying resource being transformed (in this case, a Chirp model).

class ChirpResource extends JsonResource //ChirpResource inherits JSONResource's functionality.
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'message' => $this->message,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->whenLoaded('user', function() {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name
                ];
            })
        ];
    }
}


//$this->user() accesses the relationship method and returns a BelongsTo relationship object.
//$this->user accesses the associated User model.
//this is why we use $this->user here