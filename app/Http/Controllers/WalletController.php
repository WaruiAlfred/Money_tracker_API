<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWalletRequest;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;

class WalletController extends Controller
{
    /**
     * POST /api/users/{user}/wallets
     *
     * Create a new wallet for the given user.
     * The initial balance defaults to 0.00.
     *
     * @param  StoreWalletRequest  $request  Validated request data
     * @param  User                $user     Route-model-bound user instance
     * @return JsonResponse
     */
    public function store(StoreWalletRequest $request, User $user): JsonResponse
    {
        // Create the wallet associated with the user
        $wallet = $user->wallets()->create([
            'name'    => $request->validated()['name'],
            'balance' => 0.00,
        ]);

        return response()->json([
            'message' => 'Wallet created successfully.',
            'wallet'  => $wallet,
        ], 201);
    }

    /**
     * GET /api/users/{user}/wallets/{wallet}
     *
     * Show a single wallet, including:
     *  - the wallet's current balance
     *  - all transactions belonging to that wallet
     *
     * Also verifies that the wallet belongs to the given user.
     *
     * @param  User    $user    Route-model-bound user instance
     * @param  Wallet  $wallet  Route-model-bound wallet instance
     * @return JsonResponse
     */
    public function show(User $user, Wallet $wallet): JsonResponse
    {
        // Ensure the wallet belongs to this user
        if ($wallet->user_id !== $user->id) {
            return response()->json([
                'message' => 'This wallet does not belong to the specified user.',
            ], 403);
        }

        // Load all transactions for the wallet
        $wallet->load('transactions');

        return response()->json([
            'wallet'       => [
                'id'         => $wallet->id,
                'name'       => $wallet->name,
                'balance'    => $wallet->balance,
                'created_at' => $wallet->created_at,
            ],
            'transactions' => $wallet->transactions,
        ]);
    }
}
