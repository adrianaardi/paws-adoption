@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">📊 Dashboard</h2>

  {{-- Summary cards (compact, consistent theme) --}}
  <div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm" style="background:#5b79db;color:#fff;border-radius:10px;">
        <div class="card-body text-center py-3">
          <div class="small">Total Animals</div>
          <div class="fs-5 fw-bold">{{ $totalAnimals }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm" style="background:#f1bf51;color:#fff;border-radius:10px;">
        <div class="card-body text-center py-3">
          <div class="small">Adoption Requests</div>
          <div class="fs-5 fw-bold">{{ $totalAdoptions }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm" style="background:#7dc753;color:#fff;border-radius:10px;">
        <div class="card-body text-center py-3">
          <div class="small">Total Donations</div>
          <div class="fs-5 fw-bold">RM {{ number_format($totalDonations, 2) }}</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm" style="background:#e76fe7;color:#fff;border-radius:10px;">
        <div class="card-body text-center py-3">
          <div class="small">Inventory Items</div>
          <div class="fs-5 fw-bold">{{ $totalInventory }}</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Charts (equal height, compact) --}}
  <div class="row g-3">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm chart-card">
        <div class="card-header bg-white fw-semibold border-0">Monthly Donations</div>
        <div class="card-body p-3">
          <div class="chart-box"><canvas id="donationsChart"></canvas></div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border-0 shadow-sm chart-card">
        <div class="card-header bg-white fw-semibold border-0">Adoptions by Status</div>
        <div class="card-body p-3">
          <div class="chart-box"><canvas id="adoptionsChart"></canvas></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-5">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-danger">⚠️ Low Stock Alert</h5>
            </div>

            <div class="card-body">
                @if($lowStockItems->count())
                    <ul class="list-group list-group-flush">
                        @foreach($lowStockItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $item->item_name }}</strong>
                                    <div class="text-muted small">
                                        {{ $item->category }} · {{ $item->unit }}
                                    </div>
                                </div>

                                <span class="badge bg-danger">
                                    {{ $item->quantity }} left
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="text-end mt-3">
                        <a href="{{ url('/inventory') }}" class="btn btn-sm btn-outline-danger">
                            View Inventory
                        </a>
                    </div>
                @else
                    <p class="text-muted mb-0">
                        All inventory items are sufficiently stocked ✅
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>


{{-- Minimal CSS so both charts are same height and not stretched --}}
<style>
  .chart-card { border-radius: 10px; }
  .chart-box { height: 200px; }                  /* <- adjust this to make charts taller/shorter */
  .chart-box canvas { height: 100% !important; width: 100% !important; }
  .card.shadow-sm { box-shadow: 0 4px 14px rgba(0,0,0,0.06) !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // ---- unified palette (fixed) ----
  const green  = '#7dc753';  // bars
  const blue   = '#5b79db';  // approved
  const yellow = '#f1bf51';  // pending
  const amber  = '#e76fe7';  // denied (darker yellow/amber)

  // ---- Donations (bar, green) ----
  new Chart(document.getElementById('donationsChart'), {
    type: 'bar',
    data: {
      labels: {!! json_encode($months) !!},
      datasets: [{
        data: {!! json_encode($donationTotals) !!},
        backgroundColor: green,
        borderRadius: 6,
        maxBarThickness: 24
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,              // uses .chart-box height
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, grid: { color:'rgba(0,0,0,0.05)' }, ticks: { precision: 0 } }
      },
      plugins: {
        legend: { display: false },
        tooltip: { backgroundColor: green, titleColor:'#fff', bodyColor:'#fff' }
      }
    }
  });

  // ---- Adoptions (doughnut): Approved=blue, Pending=yellow, Denied=amber ----
  // If you want 100% control, pass $adoptionColors from controller; here we normalize on the client:
  const adLabels = {!! json_encode($adoptionLabels ?? []) !!};
  const adCounts = {!! json_encode($adoptionCounts ?? []) !!};

  // normalize label -> color
  const colorFor = (label) => {
    const s = (label || '').toString().toLowerCase();
    if (s.includes('approve')) return blue;
    if (s.includes('pending')) return yellow;
    if (s.includes('deny') || s.includes('reject')) return amber;
    return '#e76fe7';
  };
  const adColors = adLabels.map(colorFor);

  new Chart(document.getElementById('adoptionsChart'), {
    type: 'doughnut',
    data: {
      labels: adLabels,
      datasets: [{
        data: adCounts,
        backgroundColor: adColors,
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,              // uses .chart-box height
      cutout: '60%',
      plugins: {
        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 10, font: { size: 12 } } }
      }
    }
  });
</script>
@endsection
