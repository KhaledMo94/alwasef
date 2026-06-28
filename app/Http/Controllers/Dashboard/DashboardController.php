<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use App\Models\Hotel;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\View\View;


class DashboardController extends Controller
{
    public function index()
    {
        $dashboardStats = [
                'users' => User::query()->count(),
                'hotels' => Hotel::query()->count(),
                'products' => Product::query()->count(),
                'services' => Service::query()->count(),
                'expense_categories' => ExpenseCategory::query()->count(),
                'transactions' => Transactions::query()->count(),
            ];
        return view('dashboard.index', compact('dashboardStats'));
    }
}
