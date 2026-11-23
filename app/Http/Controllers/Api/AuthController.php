<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        //validate the registration details
        //unique:users, email - Prevents duplicate email addresses.
        //Requires a matching password_confirmation field.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed']
        ]);

        //Create the user in DB
        $user = User::create($validated);

        //Authenticate the newly registered user
        Auth::login($user);

        //Regenerate the session ID
        $request->session()->regenerate();

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);

        //the response looks like this using the user resource defined response:
        // {
        //     "data": {
        //         "id": 2,
        //         "name": "Jane Smith",
        //         "email": "jane@example.com",
        //         "created_at": "2026-11-19T21:44:21.000000Z"
        //     }
        // }
    }

    public function login(Request $request): JsonResponse
    {
        //validate the login details
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string']
        ]);

        //Attempt to authenticate the user
        if (!Auth::attempt($validated)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 401);
        }

        //Regenerate the session ID - helps protect against fixation attacks
        $request->session()->regenerate();

        //$request->user() is used here because it retrieves the currently authenticated user, that has just been established by Auth::attempt()
        return (new UserResource($request->user()))
            ->response()
            ->setStatusCode(200);
    }

    public function logout(Request $request): JsonResponse
    {
        //invalidate the current session - removing its session data and regenerating the session ID. This helps prevent someone from reusing the previous authenticated session.
        $request->session()->invalidate();

        //generate a new CSRF token
        $request->session()->regenerateToken();

        //Returns HTTP 200 OK with a json confirmation message.
        return response()->json([
            'message' => 'Successfully logged out.'
        ]);
    }
}
