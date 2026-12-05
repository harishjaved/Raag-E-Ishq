<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\InventoryHold;
use App\Services\AnalyticsService;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AnalyticsService $analyticsService, InventoryService $inventoryService): View
    {
        $inventoryService->releaseExpiredHolds();
        $metrics = $analyticsService->getDashboardMetrics();
        $recentDonations = Donation::with('contact')->latest('id')->limit(8)->get();

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'recentDonations' => $recentDonations,
        ]);
    }

    /**
     * Lightweight polling endpoint for Back Office real-time auto-refresh.
     */
    public function liveState(AnalyticsService $analyticsService, InventoryService $inventoryService): JsonResponse
    {
        $hasExpiredActiveHold = InventoryHold::query()
            ->where('status', InventoryHold::STATUS_ACTIVE)
            ->where('expires_at', '<=', Carbon::now())
            ->exists();

        if ($hasExpiredActiveHold) {
            $inventoryService->releaseExpiredHolds();
        }

        return response()->json($analyticsService->getBackOfficeLiveState(), 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
