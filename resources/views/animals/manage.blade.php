@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">🐾 Manage Animals</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Left: Add Animal -->
    <a href="/animals/create" class="btn btn-outline-primary">
        + Add Animal
    </a>

    <!-- Right: Filter -->
    <form method="GET" action="" class="d-flex align-items-center">
        <select name="status" class="form-select w-auto me-2" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>
                Available
            </option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                Pending
            </option>
            <option value="adopted" {{ request('status') === 'adopted' ? 'selected' : '' }}>
                Adopted
            </option>
        </select>

        @if(request('status'))
            <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm">
                Reset
            </a>
        @endif
    </form>
</div>


    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @if($animals->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle shadow-sm">
                <thead class="table-light text-center">
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Species</th>
                        <th>Breed</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($animals as $animal)
                        <tr>
                            {{-- Photo --}}
                            <td class="text-center">
                                @if($animal->photo)
                                    <img
                                        src="{{ asset('storage/' . $animal->photo) }}"
                                        alt="Animal"
                                        style="height: 60px; width: 60px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <img
                                        src="{{ asset('images/default-animal.jpg') }}"
                                        alt="Animal"
                                        style="height: 60px; width: 60px; object-fit: cover; border-radius: 8px;">
                                @endif
                            </td>

                            {{-- Name --}}
                            <td class="fw-semibold">
                                {{ $animal->animalName }}
                            </td>

                            {{-- Details --}}
                            <td>{{ ucfirst($animal->species) }}</td>
                            <td>{{ $animal->breed ?? '—' }}</td>
                            <td class="text-center">{{ $animal->age ?? '—' }}</td>
                            <td class="text-center">{{ ucfirst($animal->gender) ?? '—' }}</td>

                            {{-- Status --}}
                            <td class="text-center">
                                <span class="badge 
                                    @if($animal->animal_status === 'available') bg-success
                                    @elseif($animal->animal_status === 'pending') bg-warning text-dark
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($animal->animal_status) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="text-center">
                                <a href="/animals/{{ $animal->id }}/edit"
                                   class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="/animals/{{ $animal->id }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this animal?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted text-center">
            No animals in the system yet.
        </p>
    @endif
</div>
@endsection
