<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\ExpensesCategoriesService;

class ExpenseCategoryController extends Controller
{
    public function __construct(
        protected ExpensesCategoriesService $expensesCategoriesService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.expense-categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.expense-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $name = [];
        $description = [];
        foreach (['en', 'ar'] as $code) {
            $name[$code] = $request->input('name.'.$code);
            $description[$code] = $request->input('description.'.$code);
        }
        $data = [
            'name' => $name,
            'description' => $description,
        ];
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('expense-categories', 'public');
        }

        $this->expensesCategoriesService->create($data);

        return redirect()
            ->route('dashboard.expense-categories.index')
            ->with('success', __('Expense category created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ExpenseCategory $expenseCategory)
    {
        return view('dashboard.expense-categories.show', compact('expenseCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('dashboard.expense-categories.edit', compact('expenseCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $name = [];
        $description = [];
        foreach (['en', 'ar'] as $code) {
            $name[$code] = $request->input('name.'.$code);
            $description[$code] = $request->input('description.'.$code);
        }
        $data = [
            'name' => $name,
            'description' => $description,
        ];

        if ($request->hasFile('image')) {
            $expenseCategory->deleteStoredImageFile();
            $data['image'] = $request->file('image')->store('expense-categories', 'public');
        } elseif ($request->boolean('remove_image')) {
            $expenseCategory->deleteStoredImageFile();
            $data['image'] = null;
        }

        $this->expensesCategoriesService->update($expenseCategory, $data);

        return redirect()
            ->route('dashboard.expense-categories.index')
            ->with('success', __('Expense category updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        $this->expensesCategoriesService->delete($expenseCategory);

        return redirect()
            ->route('dashboard.expense-categories.index')
            ->with('success', __('Expense category deleted successfully.'));
    }
}
