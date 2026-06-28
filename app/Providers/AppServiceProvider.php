<?php

namespace App\Providers;

use App\Models\ExpenseCategory;
use App\Models\Hotel;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transactions;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        Route::bind('transaction', function (string $value) {
            return Transactions::whereKey($value)->firstOrFail();
        });

        view()->composer('layouts.dashboard', function ($view) {
            $stats = [
                'users' => User::query()->count(),
                'hotels' => Hotel::query()->count(),
                'products' => Product::query()->count(),
                'services' => Service::query()->count(),
                'expense_categories' => ExpenseCategory::query()->count(),
                'transactions' => Transactions::query()->count(),
            ];

            $view->with('dashboardStats', $stats);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );

        Paginator::useBootstrapFive();
    }
}
