<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\AnalyticsService;
use App\Services\InventoryService;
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
}
