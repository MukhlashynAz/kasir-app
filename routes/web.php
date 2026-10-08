<?php

use App\Exports\TransactionReportExport;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Auth\PasswordSetupController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Super Admin
    |--------------------------------------------------------------------------
    */

    if ($user->role === 'super_admin') {
        return redirect()->route('admin.tenants.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Tenant Validation
    |--------------------------------------------------------------------------
    |
    | Owner dan Cashier wajib memiliki business yang aktif.
    |
    */

    if (
        !in_array($user->role, ['owner', 'cashier'], true) ||
        !$user->business_id ||
        !$user->business ||
        $user->business->status !== 'active'
    ) {
        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Owner Dashboard
    |--------------------------------------------------------------------------
    */

    if ($user->role === 'owner') {
        $business = $user->business;

        $todayTransactions = Transaction::where(
            'business_id',
            $user->business_id
        )
            ->whereDate('created_at', today())
            ->where('payment_status', 'paid');

        $todayRevenue = (clone $todayTransactions)->sum('total');

        $todayTransactionCount = (clone $todayTransactions)->count();

        $productCount = $business?->products()->count() ?? 0;

        $categoryCount = $business?->categories()->count() ?? 0;

        $lowStockCount = $business
            ? $business->products()
                ->where('stock', '<=', 5)
                ->count()
            : 0;

        $recentTransactions = Transaction::where(
            'business_id',
            $user->business_id
        )
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.owner', [
            'todayRevenue' => $todayRevenue,
            'todayTransactionCount' => $todayTransactionCount,
            'productCount' => $productCount,
            'categoryCount' => $categoryCount,
            'lowStockCount' => $lowStockCount,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cashier Dashboard
    |--------------------------------------------------------------------------
    */

    if ($user->role === 'cashier') {
        return view('dashboard.cashier');
    }

    abort(403);
})->middleware([
    'auth',
    'verified',
])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Transactions
|--------------------------------------------------------------------------
|
| Owner dan Cashier dapat melakukan transaksi.
|
*/

Route::middleware([
    'auth',
    'verified',
    'tenant',
])->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/history', [TransactionController::class, 'history'])
        ->name('transactions.history');

    Route::get(
        '/transactions/{transactionId}',
        [TransactionController::class, 'show']
    )->name('transactions.show');

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::post(
        '/transactions/cart',
        [TransactionController::class, 'addToCart']
    )->name('transactions.cart.add');

    Route::patch(
        '/transactions/cart/{productId}',
        [TransactionController::class, 'updateCart']
    )->name('transactions.cart.update');

    Route::delete(
        '/transactions/cart/{productId}',
        [TransactionController::class, 'removeFromCart']
    )->name('transactions.cart.remove');

    Route::delete(
        '/transactions/cart',
        [TransactionController::class, 'clearCart']
    )->name('transactions.cart.clear');
});


/*
|--------------------------------------------------------------------------
| Owner Management
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'tenant',
    'role:owner',
])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('products', ProductController::class)
        ->except(['show']);

    Route::get(
        '/reports',
        [ReportController::class, 'index']
    )->name('reports.index');

    /*
    |--------------------------------------------------------------------------
    | Export Laporan Excel
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/reports/export',
        function (Request $request) {
            $startDate = $request->input(
                'start_date',
                now()->startOfMonth()->toDateString()
            );

            $endDate = $request->input(
                'end_date',
                now()->toDateString()
            );

            if ($startDate > $endDate) {
                [$startDate, $endDate] = [
                    $endDate,
                    $startDate,
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Nama File
            |--------------------------------------------------------------------------
            */

            // 1 hari
            if ($startDate === $endDate) {
                $fileName =
                    "Laporan-Penjualan-{$startDate}.xlsx";
            }

            // 1 bulan penuh
            elseif (
                date('Y-m', strtotime($startDate)) ===
                date('Y-m', strtotime($endDate)) &&
                date('d', strtotime($startDate)) === '01' &&
                date('d', strtotime($endDate)) ===
                date(
                    'd',
                    strtotime(
                        date(
                            'Y-m-t',
                            strtotime($endDate)
                        )
                    )
                )
            ) {
                $months = [
                    1 => 'Januari',
                    2 => 'Februari',
                    3 => 'Maret',
                    4 => 'April',
                    5 => 'Mei',
                    6 => 'Juni',
                    7 => 'Juli',
                    8 => 'Agustus',
                    9 => 'September',
                    10 => 'Oktober',
                    11 => 'November',
                    12 => 'Desember',
                ];

                $monthName = $months[
                    (int) date(
                        'm',
                        strtotime($startDate)
                    )
                ];

                $year = date(
                    'Y',
                    strtotime($startDate)
                );

                $fileName =
                    "Laporan-Penjualan-{$monthName}-{$year}.xlsx";
            }

            // Custom range
            else {
                $fileName =
                    "Laporan-Penjualan-{$startDate}-sd-{$endDate}.xlsx";
            }

            return Excel::download(
                new TransactionReportExport($request),
                $fileName
            );
        }
    )->name('reports.export');
});


/*
|--------------------------------------------------------------------------
| Cashier Management
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'tenant',
    'role:owner',
])
    ->prefix('cashiers')
    ->name('cashiers.')
    ->group(function () {
        Route::get('/', [CashierController::class, 'index'])
            ->name('index');

        Route::get('/create', [CashierController::class, 'create'])
            ->name('create');

        Route::post('/', [CashierController::class, 'store'])
            ->name('store');

        Route::get('/{cashierId}/edit', [CashierController::class, 'edit'])
            ->name('edit');

        Route::put('/{cashierId}', [CashierController::class, 'update'])
            ->name('update');

        Route::delete('/{cashierId}', [CashierController::class, 'destroy'])
            ->name('destroy');
    });


/*
|--------------------------------------------------------------------------
| Super Admin
|--------------------------------------------------------------------------
|
| Super Admin tidak menggunakan tenant middleware karena business_id
| memang bernilai null.
|
*/

Route::middleware([
    'auth',
    'superadmin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/tenants', [TenantController::class, 'index'])
            ->name('tenants.index');

        Route::get('/tenants/create', [TenantController::class, 'create'])
            ->name('tenants.create');

        Route::post('/tenants', [TenantController::class, 'store'])
            ->name('tenants.store');

        Route::patch(
            '/tenants/{business}/status',
            [TenantController::class, 'updateStatus']
        )->name('tenants.status');

        Route::get(
            '/tenants/{business}/categories',
            [TenantController::class, 'categories']
        )->name('tenants.categories');

        Route::delete(
            '/tenants/{business}',
            [TenantController::class, 'destroy']
        )->name('tenants.destroy');
    });


/*
|--------------------------------------------------------------------------
| Password Setup
|--------------------------------------------------------------------------
*/

Route::get(
    '/password-setup/{token}',
    [PasswordSetupController::class, 'create']
)->name('password.setup');

Route::post(
    '/password-setup/{token}',
    [PasswordSetupController::class, 'store']
)->name('password.setup.store');


require __DIR__.'/auth.php';