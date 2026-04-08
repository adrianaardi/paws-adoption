@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">🐾 Animals Available for Adoption</h2>
@if(session('success'))
<div class="alert alert-info text-center">
        {{ session('success') }}
    </div>
@endif

    <div class="row">
        @forelse ($animals as $animal)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">

                    {{-- Animal Image --}}
                    @if($animal->photo)
                        <img src="{{ asset('storage/' . $animal->photo) }}"
                             class="card-img-top"
                             style="height: 220px; object-fit: cover;"
                             alt="{{ $animal->animalName }}">
                    @else
                        <img src="{{ asset('images/default-animal.jpg') }}"
                             class="card-img-top"
                             style="height: 220px; object-fit: cover;"
                             alt="Animal">
                    @endif

                    <div class="card-body d-flex flex-column">
                        {{-- animalName + Status --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">{{ $animal->animalName }}</h5>

                            <span class="badge bg-success">Available</span>
                        </div>

                        {{-- Quick Info --}}
                        <p class="card-text text-muted mb-3">
                            {{ ucfirst($animal->species) }} ·
                            {{ $animal->age ?? 'Unknown age' }} yrs ·
                            {{ ucfirst($animal->gender) ?? 'Unknown' }}
                        </p>

                        {{-- Actions --}}
                        <div class="mt-auto">
                            <button
                                class="btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#animalModal{{ $animal->id }}">
                                View Details
                            </button>

                            <a href="/adopt/{{ $animal->id }}" class="btn btn-outline-primary btn-sm">
                                Adopt
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL: Animal Profile --}}
            <div class="modal fade" id="animalModal{{ $animal->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $animal->animalName }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-5">
                                    @if($animal->photo)
                                        <img src="{{ asset('storage/' . $animal->photo) }}"
                                             class="img-fluid rounded"
                                             alt="{{ $animal->animalName }}">
                                    @else
                                        <img src="{{ asset('images/default-animal.jpg') }}"
                                             class="img-fluid rounded"
                                             alt="Animal">
                                    @endif
                                </div>

                                <div class="col-md-7">
                                    <p><strong>Species:</strong> {{ ucfirst($animal->species) }}</p>
                                    <p><strong>Breed:</strong> {{ $animal->breed ?? 'N/A' }}</p>
                                    <p><strong>Age:</strong> {{ $animal->age ?? 'Unknown' }}</p>
                                    <p><strong>Gender:</strong> {{ ucfirst($animal->gender) ?? 'Unknown' }}</p>
                                    <p><strong>Health Status:</strong> {{ ucfirst($animal->healthStatus) ?? 'N/A' }}</p>

                                    <hr>

                                    <p class="mb-0">
                                        <strong>Description:</strong><br>
                                        {{ $animal->description ?? 'No description available.' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <a href="/adopt/{{ $animal->id }}" class="btn btn-outline-success">
                                Adopt {{ $animal->animalName }}
                            </a>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <p class="text-center text-muted">
                No animals available for adoption at the moment.
            </p>
        @endforelse
    </div>
</div>
@endsection
