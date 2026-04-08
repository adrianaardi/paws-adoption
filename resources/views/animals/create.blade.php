@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ url('/animals') }}" class="btn btn-outline-secondary">
            ← Back to Manage Animals
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">➕ Add New Animal 🐾</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/animals" enctype="multipart/form-data">
                @csrf

                <!-- Animal Name -->
                <div class="mb-3">
                    <label class="form-label">Animal Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required>
                </div>

                <!-- Species -->
                <div class="mb-3">
                    <label class="form-label">Species</label>
                    <select name="species" class="form-select" required>
                        <option value="">Select species</option>
                        <option value="cat">Cat</option>
                        <option value="dog">Dog</option>
                        <option value="rabbit">Rabbit</option>
                        <option value="rodent">Rodent</option>
                        <option value="bird">Bird</option>
                        <option value="reptile">Reptile</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <!-- Breed -->
                <div class="mb-3">
                    <label class="form-label">Breed</label>
                    <input
                        type="text"
                        name="breed"
                        class="form-control"
                        value="{{ old('breed') }}">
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
                            value="{{ old('age') }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Unknown</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>

                <!-- Health Status -->
                <div class="mb-3 mt-3">
                    <label class="form-label">Health Status</label>
                    <select name="health_status" class="form-select" required>
                        <option value="">Select health status</option>
                        <option value="healthy">Healthy</option>
                        <option value="needs minimal care">Needs Minimal Care</option>
                        <option value="needs special care">Needs Special Care</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Brief description about the animal...">{{ old('description') }}</textarea>
                </div>

                <!-- Photo -->
                <div class="mb-3">
                    <label class="form-label">Animal Photo</label>
                    <input
                        type="file"
                        name="photo"
                        class="form-control">
                </div>

                <button type="submit" class="btn btn-outline-primary w-100">
                    Save Animal
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
