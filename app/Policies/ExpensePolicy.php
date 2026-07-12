<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExpensePolicy
{


    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Budget $budget): Response
    {
        return $user->id === $budget->user_id ? Response::allow() : Response::deny(
            "No puedes crear un gasto en un presupuesto que no es tuyo",
        );
    }


    public function update(User $user, Expense $expense): Response
    {
        return $user->id === $expense->budget->user_id ? Response::allow() : Response::deny(
            "No puedes actualizar un gasto que no es tuyo",
        );
    }

    public function delete(User $user, Expense $expense): Response
    {
        return $user->id === $expense->budget->user_id ? Response::allow() : Response::deny(
            "No puedes eliminar un gasto que no es tuyo",
        );
    }
}
