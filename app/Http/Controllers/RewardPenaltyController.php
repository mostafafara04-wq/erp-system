<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeReward;
use App\Models\EmployeePenalty;
use App\Models\Employee;
use App\Models\TreasuryTransaction;
use Illuminate\Support\Facades\Auth;

class RewardPenaltyController extends Controller
{
    private function getTreasuryBalance()
    {
        $totalDeposits = TreasuryTransaction::where('type', 'deposit')->sum('amount');
        $totalWithdraws = TreasuryTransaction::where('type', 'withdraw')->sum('amount');
        return $totalDeposits - $totalWithdraws;
    }

    public function index()
    {
        $rewards = EmployeeReward::with('employee')->latest()->get();
        $penalties = EmployeePenalty::with('employee')->latest()->get();

        return view('reward_penalty.index', compact('rewards', 'penalties'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('reward_penalty.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:reward,penalty',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reason' => 'nullable|string',
        ]);

        if ($data['type'] === 'reward') {
            if ($data['amount'] > $this->getTreasuryBalance()) {
                return redirect()->back()->with('danger', '⚠️ لا يمكن تسجيل المكافأة: الرصيد الحالي لا يكفي');
            }

            $reward = EmployeeReward::create($data);

            TreasuryTransaction::create([
                'date' => $data['date'],
                'type' => 'withdraw',
                'amount' => $reward->amount,
                'related_id' => $reward->id,
                'related_type' => EmployeeReward::class,
                'created_by' => Auth::id(),
            ]);
        } else {
            $penalty = EmployeePenalty::create($data);

            TreasuryTransaction::create([
                'date' => $data['date'],
                'type' => 'deposit',
                'amount' => $penalty->amount,
                'related_id' => $penalty->id,
                'related_type' => EmployeePenalty::class,
                'created_by' => Auth::id(),
            ]);
        }

        return redirect()->route('reward-penalty.index')
            ->with('success', 'تم إضافة ' . ($data['type'] === 'reward' ? 'مكافأة' : 'جزاء') . ' بنجاح');
    }

    public function edit($type, $id)
    {
        $item = $type === 'reward' ? EmployeeReward::findOrFail($id) : EmployeePenalty::findOrFail($id);
        return view('reward_penalty.edit', compact('item', 'type'));
    }

    public function update(Request $request, $type, $id)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reason' => 'nullable|string',
        ]);

        $item = $type === 'reward' ? EmployeeReward::findOrFail($id) : EmployeePenalty::findOrFail($id);

        $difference = $data['amount'] - $item->amount;

        if ($difference != 0) {
            if ($difference > 0) {
                if ($type === 'reward' && $difference > $this->getTreasuryBalance()) {
                    return redirect()->back()->with('danger', '⚠️ لا يمكن زيادة المكافأة: الرصيد الحالي لا يكفي');
                }

                TreasuryTransaction::create([
                    'date' => $data['date'],
                    'type' => $type === 'reward' ? 'withdraw' : 'deposit',
                    'amount' => $difference,
                    'related_id' => $item->id,
                    'related_type' => $type === 'reward' ? EmployeeReward::class : EmployeePenalty::class,
                    'created_by' => Auth::id(),
                ]);
            } else {
                TreasuryTransaction::create([
                    'date' => $data['date'],
                    'type' => $type === 'reward' ? 'deposit' : 'withdraw',
                    'amount' => abs($difference),
                    'related_id' => $item->id,
                    'related_type' => $type === 'reward' ? EmployeeReward::class : EmployeePenalty::class,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        $item->update($data);

        return redirect()->route('reward-penalty.index')
            ->with('success', 'تم تعديل ' . ($type === 'reward' ? 'المكافأة' : 'الجزاء') . ' بنجاح');
    }

    public function destroy($type, $id)
    {
        if ($type === 'reward') {
            EmployeeReward::destroy($id);
        } else {
            EmployeePenalty::destroy($id);
        }

        return redirect()->back()->with('success', 'تم حذف ' . ($type === 'reward' ? 'المكافأة' : 'الجزاء') . ' بنجاح');
    }
}
