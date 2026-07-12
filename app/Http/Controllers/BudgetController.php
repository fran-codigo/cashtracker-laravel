<?php

namespace App\Http\Controllers;

use App\ExpenseCategory;
use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

#[Middleware("auth")]
#[Middleware("verified")]

class BudgetController extends Controller
{
    use SoftDeletes;

    public function index()
    {
        $budgets = Auth::user()->budgets()->get();

        return view("dashboard", [
            "budgets" => $budgets,
        ]);
    }

    public function create()
    {
        return view("budgets.create");
    }

    public function store(BudgetRequest $request)
    {

        $budget = Auth::user()->budgets()->create($request->validated());

        return redirect()
            ->route("budgets.show", $budget)
            ->with("success", "Presupuesto creado correctamente");
    }

    #[Authorize("view", 'budget')]
    public function show(Budget $budget)
    {
        $budget->load([
            "expenses" => fn($query) =>
            $query->latest(),
        ]);
        $spent = $budget->expenses->sum("amount");

        return Inertia::render("Budgets/Show", [
            "budget" => $budget,
            "spent" => $spent,
            "categories" => collect(ExpenseCategory::cases())->map(fn($category) => [
                "value" => $category->value,
                "label" => $category->label(),
                "color" => $category->color(),
            ]),
        ]);
    }


    #[Authorize("update", 'budget')]
    public function edit(Budget $budget)
    {
        return view("budgets.edit", [
            "budget" => $budget,
        ]);
    }

    #[Authorize("update", 'budget')]
    public function update(BudgetRequest $request, Budget $budget)
    {
        $budget->update($request->validated());

        return redirect()
            ->route("budgets.show", $budget)
            ->with("success", "Presupuesto actualizado correctamente");
    }

    #[Authorize("delete", 'budget')]
    public function destroy(Budget $budget)
    {
        $budget->delete();

        return redirect()
            ->route("dashboard")
            ->with("success", "Presupuesto eliminado correctamente");
    }
}
