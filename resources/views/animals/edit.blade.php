@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="mb-3">
        <a href="{{ url('/animals') }}" class="btn btn-outline-secondary">
            ← Back to Manage Animals
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">✏️ Edit Animal Information 🐾</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/animals/{{ $animal->id }}">
                @csrf
                @method('PUT')

                <!-- Animal Name -->
                <div class="mb-3">
                    <label class="form-label">Animal Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $animal->animalName) }}"
                        required>
                </div>

                <!-- Species -->
                <div class="mb-3">
                    <label class="form-label">Species</label>
                    <select name="species" class="form-select" required>
<option value="cat">Cat</option>
                        <option value="dog">Dog</option>
                        <option value="rabbit">Rabbit</option>
                        <option value="rodent">Rodent</option>
                        <option value="bird">Bird</option>
                        <option value="reptile">Reptile</option>
                        <option value="other">Other</option>                    </select>
                </div>

                <!-- Breed -->
                <div class="mb-3">
                    <label class="form-label">Breed</label>
                    <input
                        type="text"
                        name="breed"
                        class="form-control"
                        value="{{ old('breed', $animal->breed) }}">
                </div>

                <!-- Age & Gender -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Age (years)</label>
                        <input
                            type="number"
                            name="age"
                            class="form-control"
                            min="0"
                            value="{{ old('age', $animal->age) }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Unknown</option>
                            <option value="male" {{ $animal->gender === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $animal->gender === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>

                <!-- Health Status -->
                <div class="mb-3 mt-3">
                    <label class="form-label">Health Status</label>
                    <select name="healthStatus" class="form-select">
                        <option value="healthy" {{ $animal->healthStatus === 'healthy' ? 'selected' : '' }}>Healthy</option>
                        <option value="under treatment" {{ $animal->healthStatus === 'under treatment' ? 'selected' : '' }}>Under Treatment</option>
                        <option value="special care" {{ $animal->healthStatus === 'special care' ? 'selected' : '' }}>Special Care</option>
                    </select>
                </div>

                <!-- Animal Status -->
                <div class="mb-3">
                    <label class="form-label">Adoption Status</label>
                    <select name="animal_status" class="form-select" required>
                        <option value="available" {{ $animal->animal_status === 'available' ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="pending" {{ $animal->animal_status === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="adopted" {{ $animal->animal_status === 'adopted' ? 'selected' : '' }}>
                            Adopted
                        </option>
                    </select>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3">{{ old('description', $animal->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-outline-primary w-100">
                    Update Animal
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
