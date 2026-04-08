@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">📦 Inventory Management</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message (for over-usage) --}}
    @if($errors->any())
        <div class="alert alert-danger text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="/inventory/create" class="btn btn-outline-success">
            + Add Inventory Item
        </a>
    </div>

    @if($items->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover shadow-sm align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Expiry</th>
                        <th>Last Updated</th>
                        <th style="width: 220px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($items as $item)
                    <tr>
                        {{-- Item + Stock Indicator --}}
                        <td>
                            <div class="fw-semibold">{{ $item->item_name }}</div>

                            @if($item->quantity <= 5)
                                <span class="badge bg-danger mt-1">Low Stock</span>
                            @elseif($item->quantity <= 15)
                                <span class="badge bg-warning text-dark mt-1">Medium</span>
                            @else
                                <span class="badge bg-success mt-1">Sufficient</span>
                            @endif
                        </td>

                        <td class="text-center">{{ $item->category }}</td>

                        <td class="text-center fw-semibold">
                            {{ $item->quantity }}
                        </td>

                        <td class="text-center">{{ $item->unit }}</td>

                        <td class="text-center">
                            {{ $item->expiry_date
                                ? \Carbon\Carbon::parse($item->expiry_date)->format('d M Y')
                                : '—' }}
                        </td>

                        <td class="text-center">
                            {{ $item->updated_at->format('d M Y') }}
                        </td>

                        {{-- ACTIONS --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1 flex-wrap">

                                {{-- -1 --}}
                                <form action="{{ route('inventory.use', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="used_quantity" value="1">
                                    <button class="btn btn-sm btn-outline-primary">
                                        −1
                                    </button>
                                </form>

                                {{-- -5 --}}
                                <form action="{{ route('inventory.use', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="used_quantity" value="5">
                                    <button class="btn btn-sm btn-outline-primary">
                                        −5
                                    </button>
                                </form>

                                {{-- -10 --}}
                                <form action="{{ route('inventory.use', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="used_quantity" value="10">
                                    <button class="btn btn-sm btn-outline-primary">
                                        −10
                                    </button>
                                </form>

                                {{-- EDIT --}}
                                <a href="/inventory/{{ $item->id }}/edit"
                                   class="btn btn-sm btn-outline-warning ms-2">
                                    Edit
                                </a>

                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center text-muted">No inventory items found.</p>
    @endif
</div>
@endsection