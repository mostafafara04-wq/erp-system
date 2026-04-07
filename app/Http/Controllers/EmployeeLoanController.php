<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeLoan;
use App\Models\Employee;
use Carbon\Carbon;
use App\Models\TreasuryTransaction;
use Illuminate\Support\Facades\Auth;

class EmployeeLoanController extends Controller
{
    public function index()
    {
        $loans = EmployeeLoan::with('employee')->latest()->get();
        return view('employee_loans.index', compact('loans'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('employee_loans.create', compact('employees'));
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
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:1',
            'deduction_plan' => 'required|string',
            'installment_amount' => 'nullable|numeric|min:1',
            'installment_count' => 'nullable|integer|min:1',
            'installment_frequency' => 'nullable|string',
        ]);

        // ✅ تحقق من الرصيد
        if ($data['amount'] > $this->getTreasuryBalance()) {
            return redirect()->back()->with('danger', '⚠️ لا يمكن تسجيل السلفة: الرصيد الحالي لا يكفي');
        }

        $loan = EmployeeLoan::create([
            'employee_id' => $data['employee_id'],
            'amount' => $data['amount'],
            'month' => Carbon::now()->format('F Y'),
            'status' => 'pending',
            'deduction_plan' => $data['deduction_plan'],
            'paid_back_amount' => 0,
            'installment_amount' => $data['deduction_plan'] === 'installments' ? $data['installment_amount'] : null,
            'installment_count' => $data['deduction_plan'] === 'installments' ? $data['installment_count'] : null,
            'installment_frequency' => $data['deduction_plan'] === 'installments' ? $data['installment_frequency'] : null,
        ]);

        TreasuryTransaction::create([
            'date' => Carbon::now()->toDateString(),
            'type' => 'withdraw',
            'amount' => $loan->amount,
            'related_id' => $loan->id,
            'related_type' => EmployeeLoan::class,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('employee_loans.index')->with('success', '✅ تم تسجيل السلفة بنجاح');
    }

    public function edit(EmployeeLoan $loan)
    {
        $employees = Employee::all();
        return view('employee_loans.edit', compact('loan', 'employees'));
    }

    public function update(Request $request, EmployeeLoan $loan)
    {
        $data = $request->validate([
            'paid_back_amount' => 'nullable|numeric|min:0',
            'status' => 'required|string',
            'installment_amount' => 'nullable|numeric|min:1',
            'installment_count' => 'nullable|integer|min:1',
            'installment_frequency' => 'nullable|string',
            'amount' => 'nullable|numeric|min:1',
        ]);

        // ✅ سداد جديد
        if (!empty($data['paid_back_amount']) && $data['paid_back_amount'] > $loan->paid_back_amount) {
            $newPayment = $data['paid_back_amount'] - $loan->paid_back_amount;

            TreasuryTransaction::create([
                'date' => now()->toDateString(),
                'type' => 'deposit',
                'amount' => $newPayment,
                'related_id' => $loan->id,
                'related_type' => EmployeeLoan::class,
                'created_by' => Auth::id(),
            ]);
        }

        // ✅ زيادة في قيمة السلفة
        if (!empty($data['amount']) && $data['amount'] > $loan->amount) {
            $extraWithdraw = $data['amount'] - $loan->amount;

            if ($extraWithdraw > $this->getTreasuryBalance()) {
                return redirect()->back()->with('danger', '⚠️ لا يمكن زيادة السلفة: الرصيد الحالي لا يكفي');
            }

            TreasuryTransaction::create([
                'date' => now()->toDateString(),
                'type' => 'withdraw',
                'amount' => $extraWithdraw,
                'related_id' => $loan->id,
                'related_type' => EmployeeLoan::class,
                'created_by' => Auth::id(),
            ]);
        }

        // ✅ تحديث بيانات السلفة
        $loan->update([
            'paid_back_amount' => $data['paid_back_amount'] ?? $loan->paid_back_amount,
            'status' => $data['status'],
            'installment_amount' => $loan->deduction_plan === 'installments' ? $data['installment_amount'] : null,
            'installment_count' => $loan->deduction_plan === 'installments' ? $data['installment_count'] : null,
            'installment_frequency' => $loan->deduction_plan === 'installments' ? $data['installment_frequency'] : null,
            'amount' => $data['amount'] ?? $loan->amount,
        ]);

        return redirect()->route('employee_loans.index')->with('success', '✅ تم تحديث السلفة بنجاح');
    }

    public function destroy(EmployeeLoan $loan)
    {
        $loan->delete();
        return redirect()->route('employee_loans.index')->with('success', 'تم حذف السلفة بنجاح');
    }
}
