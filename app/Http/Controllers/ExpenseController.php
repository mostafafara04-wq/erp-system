<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\TreasuryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('category')->latest()->paginate(10);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = ExpenseCategory::all();
        return view('expenses.create', compact('categories'));
    }

    private function getTreasuryBalance()
    {
        $totalDeposits = TreasuryTransaction::where('type', 'deposit')->sum('amount');
        $totalWithdraws = TreasuryTransaction::where('type', 'withdraw')->sum('amount');
        return $totalDeposits - $totalWithdraws;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        if ($data['amount'] > $this->getTreasuryBalance()) {
            return redirect()->back()->with('danger', '⚠️ لا يمكن تسجيل المصروف: الرصيد الحالي لا يكفي');
        }

        $expense = Expense::create([
            'date' => $data['date'],
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        TreasuryTransaction::create([
            'date' => $data['date'],
            'type' => 'withdraw',
            'amount' => $expense->amount,
            'related_id' => $expense->id,
            'related_type' => Expense::class,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('expenses.index')->with('success', '✅ تم إضافة المصروف بنجاح');
    }

    public function show(Expense $expense)
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::all();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        if ($data['amount'] > $expense->amount) {
            $extraWithdraw = $data['amount'] - $expense->amount;

            if ($extraWithdraw > $this->getTreasuryBalance()) {
                return redirect()->back()->with('danger', '⚠️ لا يمكن تعديل المصروف: الرصيد الحالي لا يكفي');
            }

            TreasuryTransaction::create([
                'date' => $data['date'],
                'type' => 'withdraw',
                'amount' => $extraWithdraw,
                'related_id' => $expense->id,
                'related_type' => Expense::class,
                'created_by' => Auth::id(),
            ]);
        }

        $expense->update([
            'date' => $data['date'],
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('expenses.index')->with('success', '✅ تم تعديل المصروف بنجاح');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'تم حذف المصروف بنجاح');
    }
}
