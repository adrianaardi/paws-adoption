@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="mb-3">
        <a href="{{ url('/inventory') }}" class="btn btn-outline-secondary">
            ← Back to Inventory
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">✏️ Edit Inventory Item</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/inventory/{{ $item->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input
                        type="text"
                        name="item_name"
                        class="form-control"
                        required
                        placeholder="e.g. Dry Cat Food, Deworming Tablets"
                        value="{{ old('item_name', $item->item_name) }}"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        @foreach ([
                            'Food',
                            'Medical Supplies',
                            'Cleaning Supplies',
                            'Accessories',
                            'Grooming',
                            'Equipment',
                            'Other'
                        ] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $item->category) === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input
                            type="number"
                            name="quantity"
                            class="form-control"
                            required
                            min="0"
                            placeholder="e.g. 10"
                            value="{{ old('quantity', $item->quantity) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unit</label>
                        <select name="unit" class="form-select" required>
                            <option value="">-- Select Unit --</option>
                            @foreach ([
                                'pcs',
                                'packs',
                                'boxes',
                                'bottles',
                                'kg',
                                'litres',
                                'sachets',
                                'others'
                            ] as $u)
                                <option value="{{ $u }}" {{ old('unit', $item->unit) === $u ? 'selected' : '' }}>
                                    {{ $u }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Use consistent units for easier tracking.</small>
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Expiry Date (optional)</label>
                    <input
                        type="date"
                        name="expiry_date"
                        class="form-control"
                        value="{{ old('expiry_date', $item->expiry_date) }}"
                    >
                    <small class="text-muted">Leave empty if the item has no expiry date.</small>
                </div>

                <button type="submit" class="btn btn-outline-primary w-100">
                    Update Item
                </button>
            </form>
            <hr class="my-4">

            <div class="text-center">
                <h6 class="text-danger mb-3">⚠️ Danger Zone</h6>

                <form action="/inventory/{{ $item->id }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete this item?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger">
                        Delete Inventory Item
                    </button>
                </form>

                <small class="text-muted d-block mt-2">
                    This action cannot be undone.
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
