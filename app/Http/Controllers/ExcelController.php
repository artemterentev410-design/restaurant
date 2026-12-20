<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ImportWorkbookRequest;
use App\Services\RestaurantWorkbook;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ExcelController extends Controller
{
    public function export(string $section, RestaurantWorkbook $workbook): StreamedResponse
    {
        return $workbook->export($section);
    }

    public function import(ImportWorkbookRequest $request, string $section, RestaurantWorkbook $workbook): RedirectResponse
    {
        $count = $workbook->import($section, $request->file('workbook')->getPathname());

        return to_route('excel.index')->with('status', "Импорт завершён. Добавлено записей: {$count}.");
    }
}
