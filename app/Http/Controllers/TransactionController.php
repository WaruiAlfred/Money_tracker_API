<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    /**
     * POST /api/wallets/{wallet}/transactions
     *
     * Add a new transaction (income or expense) to a wallet.
     *
     * Balance update rules:
     *  - income  → balance increases by the given amount
     *  - expense → balance decreases by the given amount
     *
     * @param  StoreTransactionRequest  $request  Validated request data
     * @param  Wallet                   $wallet   Route-model-bound wallet instance
     * @return JsonResponse
     */
    public function store(StoreTransactionRequest $request, Wallet $wallet): JsonResponse
    {
        $data = $request->validated();

        // Create the transaction record
        $transaction = $wallet->transactions()->create($data);

        // Update the wallet's balance based on transaction type
        if ($data['type'] === 'income') {
            $wallet->increment('balance', $data['amount']);
        } else {
            $wallet->decrement('balance', $data['amount']);
        }

        // Refresh wallet to get updated balance
        $wallet->refresh();

        return response()->json([
            'message'         => 'Transaction recorded successfully.',
            'transaction'     => $transaction,
            'wallet_balance'  => $wallet->balance,
        ], 201);
    }
}
