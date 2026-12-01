<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgressController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $today = Carbon::today();

        $clients = Client::with('payments')
            ->where('status', Client::STATUS_IN_PROGRESS)
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($term) {
                    $sub->whereRaw('LOWER(client_code) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(full_name) LIKE ?', [$term]);
                });
            })
            ->orderByDesc('id')
            ->get()
            ->map(function (Client $client) use ($today) {
                $endDate = $client->computedPlanEndDate();
                $nextMonthPaid = $client->payments->contains('month_number', $client->current_month + 1);
                $hasEnded = $endDate !== null && $today->gte($endDate) && ! $nextMonthPaid;

                return (object) [
                    'client' => $client,
                    'has_ended' => $hasEnded,
                    'programme_complete' => $hasEnded && $client->current_month >= 6,
                ];
            });

        return view('admin.progress.index', [
            'items' => $clients,
            'search' => $search,
        ]);
    }
}
