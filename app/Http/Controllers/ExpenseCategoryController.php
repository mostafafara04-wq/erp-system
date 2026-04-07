<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        // ✅ ترتيب التصنيفات حسب الأحدث مع pagination
        $categories = ExpenseCategory::latest()->paginate(10);
        return view('expense-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
        ]);

        ExpenseCategory::create($data);

        return redirect()->route('expense-categories.index')->with('success', 'تم إضافة التصنيف بنجاح');
    }

    public function update(Request $request, ExpenseCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name,' . $category->id,
        ]);

        $category->update($data);

        return redirect()->route('expense-categories.index')->with('success', 'تم تعديل التصنيف بنجاح');
    }

    public function destroy(ExpenseCategory $category)
    {
        $category->delete();
        return redirect()->route('expense-categories.index')->with('success', 'تم حذف التصنيف بنجاح');
    }
}
