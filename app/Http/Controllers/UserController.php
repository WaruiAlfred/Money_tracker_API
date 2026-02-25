<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * POST /api/users
     *
     * Create a new user account.
     * No authentication is required.
     *
     * @param  StoreUserRequest  $request  Validated request data
     * @return JsonResponse
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        // Create the user with the validated name and email
        $user = User::create($request->validated());

        return response()->json([
            'message' => 'User created successfully.',
            'user'    => $user,
        ], 201);
    }

    /**
     * GET /api/users/{user}
     *
     * Show a user's profile including:
     *  - all their wallets with individual balances
     *  - total balance across all wallets
     *
     * @param  User  $user  Route-model-bound user instance
     * @return JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        // Load wallets for the user (no need to load transactions here)
        $wallets = $user->wallets;

        // Sum the balance across all wallets
        $totalBalance = $wallets->sum('balance');

        return response()->json([
            'user' => [
                'id'            => $user->id,
                'name'          => $user->name,
                'email'         => $user->email,
                'created_at'    => $user->created_at,
            ],
            'total_balance' => $totalBalance,
            'wallets'       => $wallets,
        ]);
    }
}
