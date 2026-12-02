<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('search', ''));

        $query = Donation::with('contact')->latest('id');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $isPgsql = $query->getConnection()->getDriverName() === 'pgsql';
            $likeOp = $isPgsql ? 'ilike' : 'like';
            $like = "%{$search}%";

            $query->where(function ($q) use ($likeOp, $like) {
                $q->where('donation_reference', $likeOp, $like)
                  ->orWhere('utr_reference', $likeOp, $like)
                  ->orWhere('donor_note', $likeOp, $like)
                  ->orWhereHas('contact', function ($cq) use ($likeOp, $like) {
                      $cq->where('full_name', $likeOp, $like)
                         ->orWhere('email', $likeOp, $like)
                         ->orWhere('phone', $likeOp, $like);
                  });
            });
        }

        $donations = $query->paginate(20)->withQueryString();

        $agg = Donation::query()
            ->selectRaw('COUNT(*) as all_count')
            ->selectRaw('COALESCE(SUM(amount_paise), 0) as total_paise')
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as pending_count', [Donation::STATUS_PENDING_PAYMENT])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as submitted_count', [Donation::STATUS_PAYMENT_SUBMITTED])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as acknowledged_count', [Donation::STATUS_ACKNOWLEDGED])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN amount_paise ELSE 0 END), 0) as acknowledged_paise', [Donation::STATUS_ACKNOWLEDGED])
            ->first();

        return view('admin.donations.index', [
            'donations' => $donations,
            'currentStatus' => $status,
            'search' => $search,
            'stats' => [
                'all_count' => (int) ($agg->all_count ?? 0),
                'pending_count' => (int) ($agg->pending_count ?? 0),
                'submitted_count' => (int) ($agg->submitted_count ?? 0),
                'acknowledged_count' => (int) ($agg->acknowledged_count ?? 0),
                'acknowledged_rupees' => number_format(((int) ($agg->acknowledged_paise ?? 0)) / 100, 0),
                'total_rupees' => number_format(((int) ($agg->total_paise ?? 0)) / 100, 0),
            ],
        ]);
    }
}
