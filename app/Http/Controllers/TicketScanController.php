<?php

namespace App\Http\Controllers;

use App\Ai\Agents\TicketScanner;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\Request;
use Laravel\Ai\Files;

class TicketScanController extends Controller
{
    public function store(Request $request, Budget $budget)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png|max:1240',
        ]);

        set_time_limit(120); // Aumenta el tiempo de ejecución a 120 segundos

        /**@var \Laravel\Ai\Responses\StructuredAgentResponse $response */
        $response = (new TicketScanner)->prompt(
            'Lee este ticket de venta y extrae la información',
            attachments: [Files\Image::fromUpload($request->file('image'))],
            provider: 'openrouter',
            model: 'google/gemma-4-31b-it:free',
            timeout: 120,
        );


        if (empty($response['items'])) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudieron extraer productos del ticket. Asegúrate de que la imagen sea clara y legible.',
            ]);
        }

        return response()->json(
            $this->createExpenses(
                $budget,
                $response['store'],
                $response['category'],
                $response['items'],
            ),
        );
    }

    private function createExpenses(Budget $budget, string $store, string $category, array $items): array
    {
        $created = [];

        foreach ($items as $item) {
            $expense = Expense::create([
                'budget_id' => $budget->id,
                'name' => $store . ' - ' . $item['name'],
                'amount' => $item['amount'],
                'category' => $budget->isGeneral() ? $category : null,
            ]);

            $cat = $expense->category ? $expense->category->label() : 'Sin categoría';
            $created[] = "- {$expense->name}: \${$expense->amount} ({$cat})";
        }

        $total = array_sum(array_column($items, 'amount'));

        return [
            'success' => true,
            'message' => "Se registraron " . count($created) . " gastos del ticket:\n" .
                implode("\n", $created) .
                "\nTotal: \${$total}",
        ];
    }
}
