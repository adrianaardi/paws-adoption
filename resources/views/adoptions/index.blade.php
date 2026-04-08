@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">📬 Adoption Requests</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @php
        $userVotes = isset($userVotes) ? collect($userVotes) : collect();
    @endphp

    @if($requests->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle shadow-sm">
                <thead class="table-light text-center">
                    <tr>
                        <th>Applicant</th>
                        <th>Animal</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Approved</th>
                        <th>Denied</th>
                        <th>Status</th>
                        <th style="width: 220px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($requests as $adoption)
                    @php
                        $alreadyVoted = $userVotes->has($adoption->id);
                        $finalized    = $adoption->status !== 'pending';
                    @endphp

                    <tr>
                        <td>{{ $adoption->applicant_name }}</td>
                        <td>{{ $adoption->animal->animalName ?? '—' }}</td>
                        <td>{{ $adoption->email }}</td>
                        <td>{{ $adoption->phone }}</td>

                        {{-- Vote Counts --}}
                        <td class="text-center">
                            <span>
                                {{ $adoption->approved_votes_count ?? 0 }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span>
                                {{ $adoption->denied_votes_count ?? 0 }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td class="text-center">
                            @if($adoption->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($adoption->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($adoption->status === 'denied')
                                <span class="badge bg-danger">Denied</span>
                            @endif

                            {{-- Small helper label --}}
                            @if($finalized)
                                <div class="small text-muted mt-1">Finalized</div>
                            @elseif($alreadyVoted)
                                <div class="small text-muted mt-1">You voted</div>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex flex-wrap gap-1 justify-content-center">
                                <a href="{{ route('adoptions.show', $adoption->id) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    View
                                </a>

                                @if($adoption->status === 'pending')
                                    <form action="{{ route('adoptions.approve', $adoption->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-success"
                                                {{ ($alreadyVoted || $finalized) ? 'disabled' : '' }}>
                                            Approve
                                        </button>
                                    </form>

                                    <form action="{{ route('adoptions.deny', $adoption->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                {{ ($alreadyVoted || $finalized) ? 'disabled' : '' }}>
                                            Deny
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center text-muted">No adoption requests found.</p>
    @endif
</div>
@endsection
