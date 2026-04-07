<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\SalesInvoice;
use App\Models\Purchase;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\Cache;

class BranchController extends Controller
{
    public function welcome()
    {
        // ✅ Cache الأرقام لمدة دقيقة لتسريع الأداء
        $stats = Cache::remember('welcome_stats', 60, function () {
            return [
                'salesInvoicesCount' => SalesInvoice::count(),
                'purchaseInvoicesCount' => Purchase::count(),
                'ordersCount' => Order::count(),
                'customersCount' => Customer::count(),
            ];
        });

        return view('welcome', $stats);
    }

    public function index(Request $request)
    {
        $query = Branch::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('active', 'like', "%{$search}%");
            });
        }

        $branches = $query->orderBy('id', 'desc')->paginate(10);

        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'active' => 'in:on,off',
        ]);

        Branch::create([
            'name' => $request->name,
            'location' => $request->location,
            'phone' => $request->phone,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'active' => $request->active ?? 'off',
        ]);

        return redirect()->route('branches.index')->with('success', 'تم إضافة الفرع بنجاح');
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'active' => 'in:on,off',
        ]);

        $branch->update([
            'name' => $request->name,
            'location' => $request->location,
            'phone' => $request->phone,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'active' => $request->active ?? 'off',
        ]);

        return redirect()->route('branches.index')->with('success', 'تم تعديل الفرع بنجاح');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'تم حذف الفرع بنجاح');
    }

    public function show($id)
    {
        $branch = Branch::with('products')->findOrFail($id);
        return view('branches.show', compact('branch'));
    }

    public function branches(Request $request)
    {
        $search = $request->get('q');

        $branches = Branch::query()
            ->where('name', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        return response()->json($branches->map(function ($branch) {
            return [
                'id' => $branch->id,
                'text' => $branch->name,
            ];
        }));
    }
}
