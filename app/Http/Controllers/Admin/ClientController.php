<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $clients = Client::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($term) {
                    $sub->whereRaw('LOWER(client_code) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(full_name) LIKE ?', [$term]);
                });
            })
            ->orderByDesc('id')
            ->get();

        return view('admin.clients.index', [
            'clients' => $clients,
            'search' => $search,
            'programmes' => Client::PROGRAMMES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'programme' => ['required', 'string', Rule::in(array_keys(Client::PROGRAMMES))],
        ], [
            'programme.required' => 'Please choose a programme for this client.',
        ]);

        $client = Client::createWithNextCode([
            'full_name' => trim($validated['full_name']),
            'programme' => $validated['programme'],
        ]);

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Client {$client->client_code} ({$client->full_name}) added.");
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'programme' => ['required', 'string', Rule::in(array_keys(Client::PROGRAMMES))],
        ], [
            'programme.required' => 'Please choose a programme for this client.',
        ]);

        $client->update([
            'full_name' => trim($validated['full_name']),
            'programme' => $validated['programme'],
        ]);

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Client {$client->client_code} updated.");
    }

    public function destroy(Request $request, Client $client): RedirectResponse
    {
        $code = $client->client_code;
        $client->delete();

        if ($request->input('redirect') === 'payments') {
            return redirect()
                ->route('admin.payments')
                ->with('status', "Client {$code} deleted.");
        }

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Client {$code} deleted.");
    }
}
