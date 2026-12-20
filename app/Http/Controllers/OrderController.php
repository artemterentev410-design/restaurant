<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveOrderRequest;
use App\Models\Client;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => Order::with('dishes')->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Order());
    }

    public function store(SaveOrderRequest $request): RedirectResponse
    {
        $this->save(new Order(), $request);

        return to_route('orders.index')->with('status', 'Заказ добавлен.');
    }

    public function edit(Order $order): View
    {
        return $this->form($order);
    }

    public function update(SaveOrderRequest $request, Order $order): RedirectResponse
    {
        $this->save($order, $request);

        return to_route('orders.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return to_route('orders.index')->with('status', 'Запись удалена.');
    }

    private function form(Order $order): View
    {
        return view('orders.form', [
            'order' => $order,
            'clients' => Client::orderBy('name')->get(),
            'dishes' => Dish::orderBy('name')->get(),
            'selectedDishes' => $order->exists ? $order->dishes()->pluck('dishes.id')->all() : [],
        ]);
    }

    private function save(Order $order, SaveOrderRequest $request): void
    {
        DB::transaction(function () use ($order, $request): void {
            if ($order->exists) {
                $order = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            }

            $order->fill($request->safe()->only('client_id'));
            $order->save();
            $order->dishes()->sync($request->validated('dish_ids'));
        });
    }
}
