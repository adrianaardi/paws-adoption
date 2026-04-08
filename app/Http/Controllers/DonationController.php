<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $query = Donation::query()->latest();

        // Filter by purpose
        if ($request->filled('purpose')) {
            $query->where('purpose', $request->purpose);
        }

        // Get distinct purposes for dropdown
        $purposes = Donation::select('purpose')
            ->whereNotNull('purpose')
            ->distinct()
            ->orderBy('purpose')
            ->pluck('purpose');

        $donations = $query->get();

        return view('donations.index', compact('donations', 'purposes'));
    }


    public function create()
    {
        return view('donations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name'      => 'required|string|max:255',
            'email'           => 'required|email',
            'amount'          => 'required|numeric|min:1',
            'payment_method'  => 'required|string|max:100',
            'purpose'         => 'required|string|max:255',
            'note'            => 'nullable|string|max:1000',
        ]);

        Donation::create($validated);

        // stay on donate page + show success, and clear old errors
        return redirect('/donate')
            ->with('success', 'Donation recorded successfully. Thank you!')
            ->withErrors([]);
    }

    public function export(Request $request)
{
    $query = Donation::query()->latest();

    // Apply same filter as index
    if ($request->filled('purpose')) {
        $query->where('purpose', $request->purpose);
    }

    $donations = $query->get();

    $fileName = 'donations_' . now()->format('Y-m-d_His') . '.csv';

    return response()->streamDownload(function () use ($donations) {
        $handle = fopen('php://output', 'w');

        // CSV header
        fputcsv($handle, [
            'Date',
            'Donor Name',
            'Email',
            'Amount (RM)',
            'Purpose',
            'Payment Method',
            'Note',
        ]);

        foreach ($donations as $d) {
            fputcsv($handle, [
                $d->created_at->format('d M Y'),
                $d->donor_name ?? 'Anonymous',
                $d->email,
                number_format($d->amount, 2),
                $d->purpose,
                $d->payment_method,
                $d->note ?? '',
            ]);
        }

        fclose($handle);
    }, $fileName);
}


}
