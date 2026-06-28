<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentAccountRequest;
use App\Http\Requests\UpdatePaymentAccountRequest;
use App\Models\PaymentAccount;
use App\Services\PaymentAccountService;

class PaymentAccountController extends Controller
{
    public function __construct(
        protected PaymentAccountService $paymentAccountService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.payment-accounts.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.payment-accounts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentAccountRequest $request)
    {
        $localeCodes = collect(config('app.dashboard_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();
        if ($localeCodes === []) {
            $localeCodes = ['en', 'ar'];
        }

        $name = [];
        $description = [];
        foreach ($localeCodes as $code) {
            $name[$code] = $request->input('name.'.$code);
            $description[$code] = $request->input('description.'.$code);
        }

        $this->paymentAccountService->create([
            'name' => $name,
            'description' => $description,
            'status' => $request->validated('status', PaymentAccount::STATUS_ACTIVE),
        ]);

        return redirect()
            ->route('dashboard.payment-accounts.index')
            ->with('success', __('Payment account created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(PaymentAccount $paymentAccount)
    {
        return view('dashboard.payment-accounts.show', compact('paymentAccount'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PaymentAccount $paymentAccount)
    {
        return view('dashboard.payment-accounts.edit', compact('paymentAccount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentAccountRequest $request, PaymentAccount $paymentAccount)
    {
        $localeCodes = collect(config('app.dashboard_locales', []))
            ->pluck('code')
            ->filter()
            ->values()
            ->all();
        if ($localeCodes === []) {
            $localeCodes = ['en', 'ar'];
        }

        $name = [];
        $description = [];
        foreach ($localeCodes as $code) {
            $name[$code] = $request->input('name.'.$code);
            $description[$code] = $request->input('description.'.$code);
        }

        $this->paymentAccountService->update($paymentAccount, [
            'name' => $name,
            'description' => $description,
            'status' => $request->validated('status', PaymentAccount::STATUS_ACTIVE),
        ]);

        return redirect()
            ->route('dashboard.payment-accounts.index')
            ->with('success', __('Payment account updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaymentAccount $paymentAccount)
    {
        if ($paymentAccount->transactions()->exists() || $paymentAccount->balance > 0) {
            return redirect()
                ->route('dashboard.payment-accounts.index')
                ->with('error', __('Payment account cannot be deleted because it has transactions or balance.'));
        }

        $this->paymentAccountService->delete($paymentAccount);

        return redirect()
            ->route('dashboard.payment-accounts.index')
            ->with('success', __('Payment account deleted successfully.'));
    }
}
