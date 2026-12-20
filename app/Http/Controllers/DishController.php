<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveDishRequest;
use App\Models\Dish;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class DishController extends Controller
{
    public function index(): View
    {
        return view('dishes.index', [
            'dishes' => Dish::orderByDesc('name')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->edit(new Dish());
    }

    public function store(SaveDishRequest $request): RedirectResponse
    {
        Dish::create($request->validated());

        return to_route('dishes.index')->with('status', 'Блюдо добавлено.');
    }

    public function edit(Dish $dish): View
    {
        return view('dishes.form', compact('dish'));
    }

    public function update(SaveDishRequest $request, Dish $dish): RedirectResponse
    {
        $dish->update($request->validated());

        return to_route('dishes.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(Dish $dish): RedirectResponse
    {
        try {
            $dish->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000' || !$dish->orders()->exists()) {
                throw $exception;
            }

            return to_route('dishes.index')->withErrors('Запись используется в заказах.');
        }

        return to_route('dishes.index')->with('status', 'Запись удалена.');
    }
}