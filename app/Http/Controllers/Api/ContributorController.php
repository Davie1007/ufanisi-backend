<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ContributorController extends Controller
{
    /**
     * Unified list of contributors (members + donors).
     * GET /api/contributors?page=1&per_page=15&filter=all|members|wellwishers
     */
    public function index(Request $request): JsonResponse
    {
        $filter = $request->query('filter', 'all');
        $perPage = min((int) $request->query('per_page', 15), 50);
        $page = (int) $request->query('page', 1);

        // Collect members
        $members = Member::active()->get()->map(function ($m) {
            return [
                'id' => 'member-' . $m->id,
                'name' => $m->name,
                'amount' => 100, // Membership fee
                'type' => 'Membership Fee',
                'created_at' => $m->created_at->toIso8601String(),
                'is_member' => true,
            ];
        });

        // Collect successful donations
        $donations = Donation::successful()->get()->map(function ($d) {
            return [
                'id' => 'donation-' . $d->id,
                'name' => $d->name ?? 'Anonymous Donor',
                'amount' => (float) $d->amount,
                'type' => $d->type,
                'created_at' => $d->created_at->toIso8601String(),
                'is_member' => false, // Can be enhanced by cross-referencing email
            ];
        });

        // Merge and filter
        $all = $members->concat($donations)->sortByDesc('created_at')->values();

        if ($filter === 'members') {
            $all = $all->where('is_member', true)->values();
        } elseif ($filter === 'wellwishers') {
            $all = $all->where('is_member', false)->values();
        }

        // Manual pagination for the merged collection
        $total = $all->count();
        $items = $all->slice(($page - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return response()->json($paginator);
    }
}
