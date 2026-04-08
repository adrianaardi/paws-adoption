@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="mb-3">
    <a href="{{ url('/inventory') }}" class="btn btn-outline-secondary">
        Back to Inventory
    </a>
</div>

    <div class="card shadow-sm">
        
        <div class="card-body">
            <h3 class="card-title text-center mb-4">➕ Add Inventory Item</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/inventory" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="item_name" class="form-control" required placeholder="e.g. Dry Cat Food, Deworming Tablets">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <option value="Food">Food</option>
                        <option value="Medical Supplies">Medical Supplies</option>
                        <option value="Cleaning Supplies">Cleaning Supplies</option>
                        <option value="Accessories">Accessories</option>
                        <option value="Grooming">Grooming</option>
                        <option value="Equipment">Equipment</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" required min="0" placeholder="e.g. 10">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unit</label>
                        <select name="unit" class="form-select" required>
                            <option value="">-- Select Unit --</option>
                            <option value="pcs">pcs</option>
                            <option value="packs">packs</option>
                            <option value="boxes">boxes</option>
                            <option value="bottles">bottles</option>
                            <option value="kg">kg</option>
                            <option value="litres">litres</option>
                            <option value="sachets">sachets</option>
                            <option value="others">others</option>
                        </select>
                        <small class="text-muted">Use consistent units for easier tracking.</small>
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Expiry Date (optional)</label>
                    <input type="date" name="expiry_date" class="form-control">
                    <small class="text-muted">Leave empty if the item has no expiry date.</small>
                </div>

                <button type="submit" class="btn btn-success w-100">Save Item</button>
            </form>
        </div>
    </div>
</div>
@endsection
