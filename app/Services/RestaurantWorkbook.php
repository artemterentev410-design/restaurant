<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\SaveClientRequest;
use App\Http\Requests\SaveDishRequest;
use App\Http\Requests\SaveOrderRequest;
use App\Models\Client;
use App\Models\Dish;
use App\Models\Order;
use Box\Spout\Common\Exception\SpoutException;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class RestaurantWorkbook
{
    private const HEADERS = [
        'clients' => ['name', 'phone'],
        'dishes' => ['name', 'price'],
        'orders' => ['client_id', 'dish_ids'],
    ];

    public function export(string $section): StreamedResponse
    {
        return response()->streamDownload(function () use ($section): void {
            $writer = WriterEntityFactory::createXLSXWriter();
            $writer->setTempFolder(storage_path('app'));
            $writer->openToFile('php://output');

            try {
                $writer->addRow(WriterEntityFactory::createRowFromArray(self::HEADERS[$section]));

                $records = match ($section) {
                    'clients' => Client::query()->lazyById(),
                    'dishes' => Dish::query()->lazyById(),
                    'orders' => Order::with('dishes')->lazyById(),
                };

                foreach ($records as $record) {
                    $values = match ($section) {
                        'clients' => [$record->name, $record->phone ?? ''],
                        'dishes' => [$record->name, (float) $record->price],
                        'orders' => [$record->client_id, (string) $record->dishes->first()?->id],
                    };

                    $writer->addRow(WriterEntityFactory::createRowFromArray($values));
                }
            } finally {
                $writer->close();
            }
        }, $section . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(string $section, string $path): int
    {
        $records = $this->read($section, $path);

        return DB::transaction(function () use ($section, $records): int {
            foreach ($records as $record) {
                match ($section) {
                    'clients' => Client::create($record),
                    'dishes' => Dish::create($record),
                    'orders' => Order::create(['client_id' => $record['client_id']])
                        ->dishes()->attach($record['dish_ids']),
                };
            }

            return count($records);
        });
    }

    private function read(string $section, string $path): array
    {
        $reader = ReaderEntityFactory::createXLSXReader();
        $reader->setTempFolder(storage_path('app'));
        $reader->setShouldPreserveEmptyRows(true);
        $rules = match ($section) {
            'clients' => (new SaveClientRequest())->rules(),
            'dishes' => (new SaveDishRequest())->rules(),
            'orders' => (new SaveOrderRequest())->rules(),
        };

        $records = [];
        try {
            $reader->open($path);

            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $number => $row) {
                    $cells = array_slice($row->toArray(), 0, 2);
                    $cells = array_map(static fn($cell) => is_string($cell) ? trim($cell) : $cell, $cells);
                    $cells = array_pad($cells, 2, null);

                    if ($number === 1) {
                        if ($cells !== self::HEADERS[$section]) {
                            $this->invalid('Проверьте заголовки колонок в первой строке.');
                        }

                        continue;
                    }

                    if ($number > 1001) {
                        $this->invalid('Допускается до 1000 строк данных на первом листе.');
                    }

                    if (in_array($cells[0], ['', null], true) && in_array($cells[1], ['', null], true)) {
                        continue;
                    }

                    $data = array_combine(self::HEADERS[$section], $cells);
                    if ($section === 'orders' && (is_string($cells[1]) || is_int($cells[1]))) {
                        $data['dish_ids'] = array_map('trim', explode(',', (string) $cells[1]));
                    }

                    $validator = Validator::make($data, $rules);
                    if ($validator->fails()) {
                        $this->invalid('Строка ' . $number . '. ' . $validator->errors()->first());
                    }

                    $records[] = $validator->validated();
                }

                break;
            }
        } catch (SpoutException | \RuntimeException) {
            $this->invalid('Не удалось прочитать файл XLSX.');
        } finally {
            $reader->close();
        }

        if ($records === []) {
            $this->invalid('На первом листе нет строк для импорта.');
        }

        return $records;
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['workbook' => $message]);
    }
}
