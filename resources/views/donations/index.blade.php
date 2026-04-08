@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">💸 Donation Records</h2>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    {{-- Filter --}}
    <form method="GET" action="{{ url('/donations') }}" class="d-flex gap-2 align-items-center">
        <select name="purpose" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">All Purposes</option>
            @foreach($purposes as $p)
                <option value="{{ $p }}" {{ request('purpose') === $p ? 'selected' : '' }}>
                    {{ $p }}
                </option>
            @endforeach
        </select>

        @if(request('purpose'))
            <a href="{{ url('/donations') }}" class="btn btn-outline-secondary">
                Reset
            </a>
        @endif
    </form>

    {{-- Export --}}
    <a href="{{ route('donations.export', request()->query()) }}" class="btn btn-outline-success">
        ⬇ Export CSV
    </a>
</div>


    @if($donations->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle shadow-sm">
                <thead class="table-light text-center">
                    <tr>
                        <th>Date</th>
                        <th>Donor</th>
                        <th>Email</th>
                        <th>Amount (RM)</th>
                        <th>Purpose</th>
                        <th>Method</th>
                        <th>Note</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($donations as $donation)
                        <tr>
                            {{-- Date --}}
                            <td class="text-center">
                                {{ $donation->created_at->format('d M Y') }}
                            </td>

                            {{-- Donor --}}
                            <td class="fw-semibold">
                                {{ $donation->donor_name ?? 'Anonymous' }}
                            </td>

                            {{-- Email --}}
                            <td>
                                {{ $donation->email }}
                            </td>

                            {{-- Amount --}}
                            <td class="text-center fw-semibold text-success">
                                RM {{ number_format($donation->amount, 2) }}
                            </td>

                            {{-- Purpose --}}
                            <td class="text-center">
                                <span>
                                    {{ $donation->purpose }}
                                </span>
                            </td>

                            {{-- Method --}}
                            <td class="text-center">
                                <span>
                                    {{ $donation->payment_method }}
                                </span>
                            </td>

                            {{-- Note --}}
                            <td style="max-width: 220px;">
                                <span class="text-muted">
                                    {{ $donation->note ?? '—' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                {{-- Optional summary footer --}}
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="text-end">Total Donations</th>
                        <th class="text-center text-success fw-bold">
                            RM {{ number_format($donations->sum('amount'), 2) }}
                        </th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    @else
        <p class="text-center text-muted">No donations found yet.</p>
    @endif
</div>
@endsection
