@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Back -->
    <div class="mb-3">
        <a href="{{ url('/animals') }}" class="btn btn-outline-secondary">
            ← Back to Animals
        </a>
    </div>

    <!-- Animal Summary -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    @if($animal->photo)
                        <img src="{{ asset('storage/' . $animal->photo) }}"
                             class="img-fluid rounded"
                             alt="{{ $animal->name }}">
                    @else
                        <img src="{{ asset('images/default-animal.jpg') }}"
                             class="img-fluid rounded"
                             alt="Animal">
                    @endif
                </div>

                <div class="col-md-9">
                    <h4 class="mb-2">🐾 {{ $animal->name }}</h4>
                    <p class="mb-1">
                        <strong>Species:</strong> {{ ucfirst($animal->species) }} |
                        <strong>Breed:</strong> {{ $animal->breed ?? 'N/A' }}
                    </p>
                    <p class="mb-1">
                        <strong>Age:</strong> {{ $animal->age ?? 'Unknown' }} |
                        <strong>Gender:</strong> {{ ucfirst($animal->gender) ?? 'Unknown' }}
                    </p>
                    <p class="mb-0">
                        <strong>Health Status:</strong>
                        {{ ucfirst($animal->health_status) ?? 'Not specified' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Adoption Form -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">
                Adoption Request Form
            </h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/adopt" method="POST">
                @csrf
                <input type="hidden" name="animal_id" value="{{ $animal->id }}">

                <!-- Applicant Details -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Your Name</label>
                        <input
                            type="text"
                            name="applicant_name"
                            class="form-control"
                            value="{{ old('applicant_name') }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            required>
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        placeholder="e.g. 012-3456789"
                        value="{{ old('phone') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Why do you want to adopt {{ $animal->name }}?
                    </label>
                    <textarea
                        name="reason"
                        class="form-control"
                        rows="4"
                        placeholder="Tell us briefly about your experience, home environment, or intentions..."
                        required>{{ old('reason') }}</textarea>
                </div>

                <!-- Notice -->
                <div class="alert alert-info small">
                    <strong>Note:</strong> Submitting this form does not guarantee adoption.
                    Our team will review your request and contact you if shortlisted.
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Submit Adoption Request
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
