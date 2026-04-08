<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Animal;
use App\Models\Donation;
use App\Models\AdoptionRequest; // (change to your real class if different)
use App\Models\Inventory;

class ReportController extends Controller
{
    public function index()
{
    // Top cards you already show
    $totalAnimals   = Animal::count();
    $totalAdoptions = AdoptionRequest::count();
    $totalDonations = Donation::sum('amount');
    $totalInventory = Inventory::count();
    $lowStockItems = Inventory::where('quantity', '<=', 5)
    ->orderBy('quantity', 'asc')
    ->get();


    // ---- Charts data ----

    // (A) Monthly Donations (last 12 months)
    $months = [];
    $donationTotals = [];
    for ($i = 11; $i >= 0; $i--) {
        $dt = Carbon::now()->subMonths($i);
        $months[] = $dt->format('M Y');
        $donationTotals[] = (float) Donation::whereYear('created_at', $dt->year)
            ->whereMonth('created_at', $dt->month)
            ->sum('amount');
    }

    // (B) Adoptions by Status (pending/approved/denied)
    $adoptionMap = AdoptionRequest::select('status', DB::raw('COUNT(*) as total'))
        ->groupBy('status')
        ->pluck('total','status')
        ->toArray();
    $adoptionLabels = array_keys($adoptionMap);
    $adoptionCounts = array_values($adoptionMap);

    // (C) Animals by Species (cat/dog/etc.)
   // $speciesMap = Animal::select('species', DB::raw('COUNT(*) as total'))
   //     ->groupBy('species')
   //     ->pluck('total','species')
   //     ->toArray();
   // $animalTypes  = array_keys($speciesMap);
   // $animalCounts = array_values($speciesMap);

    // (D) Inventory low stock
   // $lowStock = Inventory::where('quantity', '<', 5)
    //    ->orderBy('quantity')
   //     ->limit(8)
    //    ->get(['item_name','quantity','category']);

    // Return your existing view with extra data
    return view('dashboard.index', compact(
        'totalAnimals','totalAdoptions','totalDonations','totalInventory',
        'months','donationTotals','adoptionLabels','adoptionCounts','lowStockItems'
    ));



}
}
