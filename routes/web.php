<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WorkScheduleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\RewardPenaltyController;
use App\Http\Controllers\EmployeeLoanController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\TreasuryTransactionController;
use App\Http\Controllers\ReportsController;
Route::get('/warehouses/select2', [WarehouseController::class, 'warehouses'])->name('warehouses.select2');

Route::middleware(['auth'])->group(function () {
    Route::get('/', [BranchController::class, 'welcome'])->name('welcome');

    /////----------------------WareHouses-------------------------///
    Route::resource('warehouses', WarehouseController::class);
    Route::get('/stock-transfers', [WarehouseController::class, 'transfers'])->name('stock_transfers.index');
    Route::get('/warehouses/{id}/products', [WarehouseController::class, 'warehouseProducts'])->name('warehouses.products');
    Route::get('/account', function () {
        return view('warehouses.account');
    })->name('stock.balance');

    ////-------------branches---------/////////////
    Route::resource('branches', BranchController::class);
    Route::get('/api/branches', [BranchController::class, 'branches']);

    ////----------departments----------------------//////
    Route::resource('departments', DepartmentController::class)->only([
        'index',
        'store',
        'update',
        'destroy'
    ]);

    ///--------------products------///////
    Route::resource('products', ProductController::class)->except(['show']);
    Route::get('/product-details/{product}', [ProductController::class, 'details'])->name('product.details.edit');
    Route::get('/api/products', [ProductController::class, 'products'])->name('api.products');

    ///--------------------Suppliers-------------/////
    Route::resource('suppliers', SupplierController::class)->except(['show']);

    // فواتير المشتريات
    Route::resource('purchases', PurchaseController::class);
    Route::post('/purchases/{purchase}/items', [PurchaseController::class, 'addItem'])->name('purchases.items.add');
    Route::put('/purchases/{purchase}/items/{item}', [PurchaseController::class, 'updateItem'])->name('purchases.items.update');
    Route::delete('/purchases/{purchase}/items/{item}', [PurchaseController::class, 'deleteItem'])->name('purchases.items.delete');
    Route::post('/purchases/{purchase}/close', [PurchaseController::class, 'close'])->name('purchases.close');
    Route::post('/purchases/{purchase}/reopen', [PurchaseController::class, 'reopen'])->name('purchases.reopen');
    Route::get('/purchases/{purchase}/print', [PurchaseController::class, 'print'])->name('purchases.print');
    Route::get('/products/search', [PurchaseController::class, 'products'])->name('products.search');

    ///------------------Customers----------//
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::get('/api/customers', [CustomerController::class, 'search'])->name('api.customers.search');
    Route::get('/reports/customers', [ReportsController::class, 'customers'])->name('reports.customers');

    /////-------------------------------------///
    ////---------------------sales-invoices---------------///
    Route::resource('sales-invoices', SalesInvoiceController::class)->only([
        'index',
        'create',
        'store',
        'show',
        'destroy'
    ]);
    Route::get('/sales-invoices/{id}/print', [SalesInvoiceController::class, 'print'])->name('sales-invoices.print');
    Route::get('/api/sales-invoices', [SalesInvoiceController::class, 'salesInvoices'])->name('api.salesInvoices');
    Route::get('/sales-invoices/details/{id}', [SalesInvoiceController::class, 'details'])->name('sales-invoices.details');

    ///-----Orders-------------///
    Route::resource('orders', OrderController::class)->only([
        'index',
        'create',
        'store',
        'show'
    ]);
    Route::post('/orders/{id}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::get('/orders/{order}/approve', [OrderController::class, 'approvePage'])->name('orders.approve.page');
    Route::get('/api/orders/search', [OrderController::class, 'ordersSearch'])->name('api.orders.search');

    ////-----------------work-schedules----------/////
    Route::resource('work-schedules', WorkScheduleController::class);

    ////////////////////----------employees---------------///
    Route::resource('employees', EmployeeController::class)->except(['show']);
    Route::get('/api/employees', [EmployeeController::class, 'search'])->name('api.employees.search');

    //--------------attendances-----------////
    Route::resource('attendances', AttendanceController::class)->except(['show']);
    Route::get('/attendances/checkout', [AttendanceController::class, 'checkoutForm'])->name('attendances.checkout.form');
    Route::post('/attendances/checkout', [AttendanceController::class, 'checkout'])->name('attendances.checkout');

    ////------------------payrolls-----------////
    Route::resource('payrolls', PayrollController::class)->only(['index', 'show']);
    Route::get('payrolls/generate', [PayrollController::class, 'generateMonthlyPayroll'])->name('payrolls.generate');
    Route::post('/employee-salaries/store', [PayrollController::class, 'earn'])->name('employee_salaries.earn');
    Route::get('/export-excel', [PayrollController::class, 'exportExcel'])->name('payrolls.exportExcel');

    ////-----------EmployeeLoan---------//
    Route::resource('employee_loans', EmployeeLoanController::class)->except(['show']);

    ///------------reward-penalty----------------//////
    Route::get('/reward-penalty', [RewardPenaltyController::class, 'index'])->name('reward-penalty.index');
    Route::post('/reward-penalty/store', [RewardPenaltyController::class, 'store'])->name('reward-penalty.store');
    Route::get('/reward-penalty/{type}/{id}/edit', [RewardPenaltyController::class, 'edit'])->name('reward-penalty.edit');
    Route::get('/reward-penalty/create', [RewardPenaltyController::class, 'create'])->name('reward-penalty.create');
    Route::post('/reward-penalty/{type}/{id}/update', [RewardPenaltyController::class, 'update'])->name('reward-penalty.update');
    Route::delete('/reward-penalty/{type}/{id}', [RewardPenaltyController::class, 'destroy'])->name('reward-penalty.destroy');

    ///----------------expenses----------///
    Route::resource('expenses', ExpenseController::class);

    ////----expense-categories----------///
    Route::resource('expense-categories', ExpenseCategoryController::class)->except(['show']);
    Route::get('/balance', [TreasuryTransactionController::class, 'balance'])->name('treasury_transactions.balance');

    Route::get('/treasury-transactions', [TreasuryTransactionController::class, 'index'])->name('treasury_transactions.index');
    Route::get('/treasury-transactions/{id}', [TreasuryTransactionController::class, 'show'])->name('treasury_transactions.show');
    //--------reports-----///
    Route::get('/reports/warehouse-stock', [ReportsController::class, 'warehouseStock'])->name('reports.warehouseStock');
    Route::get('/reports/warehouse-stock-page', [ReportsController::class, 'reports'])->name('reports');
    Route::get('/reports/suppliers', [ReportsController::class, 'suppliers'])->name('reports.suppliers');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
