<?php

namespace App\Http\Controllers;

use App\Models\TreasuryTransaction;
use Illuminate\Http\Request;

class TreasuryTransactionController extends Controller
{
    private function getTreasuryBalance()
    {
        $totalDeposits = TreasuryTransaction::where('type', 'deposit')->sum('amount');
        $totalWithdraws = TreasuryTransaction::where('type', 'withdraw')->sum('amount');
        return [
            'totalDeposits' => $totalDeposits,
            'totalWithdraws' => $totalWithdraws,
            'balance' => $totalDeposits - $totalWithdraws,
        ];
    }

    public function index()
    {
        $transactions = TreasuryTransaction::with(['related', 'user'])
            ->orderByDesc('date')
            ->get();

        return view('treasury_transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = TreasuryTransaction::with(['related', 'user'])->findOrFail($id);

        return view('treasury_transactions.show', compact('transaction'));
    }

    public function balance()
    {
        $data = $this->getTreasuryBalance();

        return view('treasury_transactions.balance', [
            'totalDeposits' => $data['totalDeposits'],
            'totalWithdraws' => $data['totalWithdraws'],
            'balance' => $data['balance'],
        ]);
    }
}
