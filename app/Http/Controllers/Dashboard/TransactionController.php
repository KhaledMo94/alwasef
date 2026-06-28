<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\PaymentAccount;
use App\Models\Transactions;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $transactionService,
    ) {}

    /**
     * Display a listing of the resource (Livewire table on the index view).
     */
    public function index(): View
    {
        return view('dashboard.transactions.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $paymentAccounts = PaymentAccount::query()->active()->orderBy('id')->get();

        return view('dashboard.transactions.create', compact('paymentAccounts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $this->transactionService->create($request->validated());

        return redirect()
            ->route('dashboard.transactions.index')
            ->with('success', __('Transaction created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Transactions $transaction): View
    {
        $transaction->load('paymentAccount');

        return view('dashboard.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transactions $transaction): View
    {
        $transaction->load('paymentAccount');
        $paymentAccounts = PaymentAccount::query()
            ->where(function ($q) use ($transaction) {
                $q->where('status', PaymentAccount::STATUS_ACTIVE)
                    ->orWhere('id', $transaction->payment_account_id);
            })
            ->orderBy('id')
            ->get();

        return view('dashboard.transactions.edit', compact('transaction', 'paymentAccounts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transactions $transaction): RedirectResponse
    {
        $this->transactionService->update($transaction, $request->validated());

        return redirect()
            ->route('dashboard.transactions.index')
            ->with('success', __('Transaction updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transactions $transaction): RedirectResponse
    {
        $this->transactionService->delete($transaction);

        return redirect()
            ->route('dashboard.transactions.index')
            ->with('success', __('Transaction deleted successfully.'));
    }
}
