<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChirpResource;
use App\Models\Chirp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ChirpController extends Controller
{
    // public means the method can be accessed from outside the class
    public function index(): AnonymousResourceCollection //Represents a collection of resources created using Resource::collection()
    {
        // Eloquent query
        // Chirp:: calls a static method on the Chirp model
        // with('user') tells Eloquent to eager load the associated user for each Chirp
        // latest - orders query result using the created_at property (descending order (most recent first))
        // get() executes the eloquent query and retrieves the result
        // the results are returned as an Eloquent Collection
        $chirps = Chirp::with('user')
            ->latest()
            ->paginate(10);

        return ChirpResource::collection($chirps);
        //returns 200 ok by default
        //This tells Laravel to transform every Chirp in the Eloquent collection using your ChirpResource.
        //Each Chirp will have the same structure you defined in the resource.
    }

    // public means the method can be accessed from outside the class
    //The parameter is the Chirp model and not an int id. This is because Laravel supports implicit route model binding. 
    //When a request to /chirps/15 is received, Laravel takes the 15 from the route param and queries the chirps database table for a record with that ID. It retrieves the Chirp 15 and injects this in to the show method. 
    //If there is no Chirp 15 then Laravel automatically returns a 404 not found response.
    public function show(Chirp $chirp): JsonResponse // Explicit return type - represents a single resource like one chirp
    {
        //using load() eager loads relationships on an existing model that has already been retrieved (via model binding in the parameter)
        $chirp->load('user');

        return (new ChirpResource($chirp))
            ->response()
            ->setStatusCode(200);
    }

    // public means the method can be accessed from outside the class
    // Laravel injects the incoming HTTP request into the method.
    // The Request object gives us access to the submitted data, authenticated user, headers, cookies etc
    public function store(Request $request): JsonResponse // Explicit return type - represents a single resource like one chirp
    {
        // validates the request body's message.
        // if it fails it returns status 422 Unprocessable content
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:255'],
        ]);

        // $request->user() - retrieves the current authenticated user
        // chirps() accesses that user's HasMany Eloquent relationship
        // create() inserts a new Chirp record in to the DB
        $chirp = $request->user()->chirps()->create([
            'message' => $validated['message'],
        ]);

        //this loads the associated User model so that ChirpResource can access:
        //$this->user->id etc
        $chirp->load('user');

        //returns a resource response rather than json
        //new ChirpResource($chirp) creates a resource around the Chirp model.
        //response() converts the resource into an HTTP response.
        //setStatusCode(201) preserves the successful creation status. (by default laravel wraps a resource response in a data property)
        return (new ChirpResource($chirp))
            ->response()
            ->setStatusCode(201);

        /* The new response looks like this:
        {
            "data": {
                "id": 4,
                "message": "Hello from Chirper!",
                "created_at": "2026-11-22T10:00:00.000000Z",
                "updated_at": "2026-11-22T10:00:00.000000Z",
                "user": {
                    "id": 2,
                    "name": "Jane Smith"
                }
            }
        }        

        instead of this:
        return response()->json([
            'chirp' => $chirp,
        ], 201);

        resulting in this:
        {
            "chirp": {
                "message": "Hello from Chirper!",
                "user_id": 2,
                "updated_at": "2026-11-22T10:00:00.000000Z",
                "created_at": "2026-11-22T10:00:00.000000Z",
                "id": 4
            }
        }

        */
    }

    // public means the method can be accessed from outside the class
    public function update(Request $request, Chirp $chirp): JsonResponse // Explicit return type
    {
        //request authorisation from the ChirpPolicy's update method. It will return true if the current user is authorised to edit the chirp, false and 403 Forbidden response if not.
        Gate::authorize('update', $chirp);

        //validates the request body's message.
        //if it fails it returns status 422 Unprocessable content
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:255'],
        ]);

        //using update() method to replace the existing chirp with the new values.
        $chirp->update($validated);

        $chirp->load('user');

        //returns the updated chirp as a json response with 200 ok status code
        return (new ChirpResource($chirp))
            ->response()
            ->setStatusCode(200);
    }

    //The parameter is the Chirp model and not an int id. This is because Laravel supports implicit route model binding. 
    //When a request to /chirps/15 is received, Laravel takes the 15 from the route param and queries the chirps database table for a record with that ID. It retrieves the Chirp 15 and injects this in to the show method. 
    //If there is no Chirp 15 then Laravel automatically returns a 404 not found response.
    public function destroy(Chirp $chirp): JsonResponse // Explicit return type
    {
        //request authorisation from the ChirpPolicy's delete method. It will return true if the current user is authorised to destroy the chirp, false and 403 Forbidden response if not.
        Gate::authorize('delete', $chirp);

        //using delete() method to destroy the chirp.
        $chirp->delete();

        //returns a json response with 200 ok status code
        return response()->json([
            'message' => 'Chirp deleted successfully.',
        ], 200);
    }
}
