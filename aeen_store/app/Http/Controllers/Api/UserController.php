<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'phone'));

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    public function wallet(Request $request)
    {
        $user = $request->user();
        $transactions = $user->walletTransactions()->latest()->paginate(20);

        return response()->json([
            'balance' => $user->wallet_balance,
            'transactions' => $transactions
        ]);
    }

    public function referrals(Request $request)
    {
        $user = $request->user();
        $referrals = $user->referrals()->latest()->paginate(20);
        $totalEarned = $user->walletTransactions()->where('type', 'reward')->sum('amount');

        return response()->json([
            'referral_code' => $user->referral_code,
            'total_earned' => $totalEarned,
            'referrals' => $referrals
        ]);
    }
}
