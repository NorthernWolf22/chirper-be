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
    public function index(): AnonymousResourceCollection //Represents a collection of resources created using Resource::collection()
    {
        // Eloquent database query - results returned as Eloquent collection
        // eager loads the associated user for each Chirp. in descending order
        $chirps = Chirp::with('user')
            ->latest()
            ->paginate(10);

        return ChirpResource::collection($chirps);
        //returns 200 ok by default
        //Laravel transforms every Chirp in the Eloquent collection using the ChirpResource.
    }

    //The parameter is the Chirp model and not an int id. This is because Laravel supports implicit route model binding. 
    //When a request to /chirps/15 is received, Laravel takes the 15 from the route param and queries the chirps database table for a record with that ID. It retrieves the Chirp 15 and injects this in to the show method. 
    //If there is no Chirp 15 then Laravel automatically returns a 404 not found response.
    public function show(Chirp $chirp): JsonResponse
    {
        //using load() eager loads relationships on an existing model that has already been retrieved (via model binding in the parameter)
        $chirp->load('user');

        return (new ChirpResource($chirp))
            ->response()
            ->setStatusCode(200);
    }

    // Laravel injects the incoming HTTP request into the method.
    public function store(Request $request): JsonResponse
    {
        // validates the request body's message.
        // if it fails it returns status 422 Unprocessable content
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:255'],
        ]);

        // retrieves the current authenticated user, accesses that user's HasMany Eloquent relationship and inserts a new Chirp record in to the DB
        $chirp = $request->user()->chirps()->create([
            'message' => $validated['message'],
        ]);

        //load the associated User model to permit ChirpResource access to it
        $chirp->load('user');

        //returns a resource response rather than json
        //creates a resource around the Chirp model, converting the resource into an HTTP response with 201 status. (by default laravel wraps a resource response in a data property)
        return (new ChirpResource($chirp))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Chirp $chirp): JsonResponse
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

        //load the associated User model to permit ChirpResource access to it
        $chirp->load('user');

        //returns the updated chirp as a json response with 200 ok status code
        return (new ChirpResource($chirp))
            ->response()
            ->setStatusCode(200);
    }

    //The parameter is the Chirp model and not an int id. This is because Laravel supports implicit route model binding. 
    //When a request to /chirps/15 is received, Laravel takes the 15 from the route param and queries the chirps database table for a record with that ID. It retrieves the Chirp 15 and injects this in to the show method. 
    //If there is no Chirp 15 then Laravel automatically returns a 404 not found response.
    public function destroy(Chirp $chirp): JsonResponse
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
