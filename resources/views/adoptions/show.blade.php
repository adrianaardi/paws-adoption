@extends('layouts.app')

@section('content')
<div class="container mt-5">

    {{-- Back --}}
    <a href="{{ url('/adoptions') }}" class="btn btn-outline-secondary mb-4">
        ← Back to Requests
    </a>

    <div class="row g-4">

        {{-- ANIMAL INFO --}}
        <div class="col-md-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">🐾 Animal Information</h5>
                </div>

                <div class="card-body text-center">
                    @if($adoption->animal && $adoption->animal->photo)
                        <img src="{{ asset('storage/' . $adoption->animal->photo) }}"
                             class="img-fluid rounded mb-3"
                             style="max-height: 180px; object-fit: cover;">
                    @else
                        <img src="{{ asset('images/default-animal.jpg') }}"
                             class="img-fluid rounded mb-3"
                             style="max-height: 180px;">
                    @endif

                    @if($adoption->animal)
                        <div class="text-start">
                            <p><strong>Name:</strong> {{ $adoption->animal->animalName }}</p>
                            <p><strong>Species:</strong> {{ ucfirst($adoption->animal->species) }}</p>
                            <p><strong>Breed:</strong> {{ $adoption->animal->breed ?? '—' }}</p>
                            <p><strong>Age:</strong> {{ $adoption->animal->age ?? '—' }}</p>
                            <p><strong>Gender:</strong> {{ ucfirst($adoption->animal->gender) ?? '—' }}</p>
                            <p><strong>Health:</strong> {{ ucfirst($adoption->animal->healthStatus) ?? '—' }}</p>

                            <p class="mt-3">
                                <strong>Status:</strong>
                                <span class="badge bg-secondary">
                                    {{ ucfirst($adoption->animal->animal_status) }}
                                </span>
                            </p>
                        </div>
                    @else
                        <p class="text-muted">Animal record not found.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ADOPTION REQUEST --}}
        <div class="col-md-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📄 Adoption Request</h5>

                    {{-- STATUS --}}
                    <span class="badge
                        @if($adoption->status === 'pending') bg-warning text-dark
                        @elseif($adoption->status === 'approved') bg-success
                        @else bg-danger
                        @endif">
                        {{ ucfirst($adoption->status) }}
                    </span>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <small class="text-muted">Applicant Name</small>
                        <div class="fw-semibold">{{ $adoption->applicant_name }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <div>{{ $adoption->email }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Phone</small>
                        <div>{{ $adoption->phone }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Reason for Adoption</small>
                        <div class="border rounded p-2 bg-light">
                            {{ $adoption->reason }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
