@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">💖 Donation Contribution</h3>

            @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/donate" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                    <input type="text" name="donor_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Donation Purpose</label>
                    <select name="purpose" class="form-select" required>
                        <option value="">-- Select Purpose --</option>
                        <option value="Medical Treatment">Medical Treatment</option>
                        <option value="Food Supplies">Food Supplies</option>
                        <option value="Shelter Maintenance">Shelter Maintenance</option>
                        <option value="Emergency Rescue">Emergency Rescue</option>
                        <option value="General Fund">General Fund</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount (MYR)</label>
                    <input type="number" name="amount" step="0.01" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Donation Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Select Method --</option>
                        <option value="Cash">Cash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Fundraising Event">Fundraising Event</option>
                        <option value="External Online Transfer">External Online Transfer</option>
                    </select>
                    <small class="text-muted">
                        Payment is handled externally. This form records donation details.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Note (optional)</label>
                    <textarea name="note" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Record Donation
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
