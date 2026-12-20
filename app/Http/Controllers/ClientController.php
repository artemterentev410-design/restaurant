<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveClientRequest;
use App\Models\Client;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class ClientController extends Controller
{
    public function index(): View
    {
        return view('clients.index', [
            'clients' => Client::orderBy('name')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->edit(new Client());
    }

    public function store(SaveClientRequest $request): RedirectResponse
    {
        Client::create($request->validated());

        return to_route('clients.index')->with('status', 'Клиент добавлен.');
    }

    public function edit(Client $client): View
    {
        return view('clients.form', compact('client'));
    }

    public function update(SaveClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return to_route('clients.index')->with('status', 'Клиент добавлен.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        try {
            $client->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000' || !$client->orders()->exists()) {
                throw $exception;
            }

            return to_route('clients.index')->withErrors('Запись используется в заказах.');
        }

        return to_route('clients.index')->with('status', 'Запись удалена.');
    }
}
