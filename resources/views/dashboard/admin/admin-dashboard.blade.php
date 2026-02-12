@extends('layouts.admin-layout')

@section('content')
<!-- Stat Cards -->
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-primary py-2 shadow-sm">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">Admin <span class="fs-6 fw-normal">(v5.0)</span></div>
          <div>Active Role</div>
        </div>
        <i class="cil-shield-check icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3 mx-3" style="height:40px;">
        <canvas class="chart" id="card-chart1" height="40"></canvas>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-info py-2 shadow-sm">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">1,244</div>
          <div>Total Employees</div>
        </div>
        <i class="cil-people icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3 mx-3" style="height:40px;">
        <canvas class="chart" id="card-chart2" height="40"></canvas>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-warning py-2 shadow-sm">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">98%</div>
          <div>System Health</div>
        </div>
        <i class="cil-speedometer icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3" style="height:40px;">
        <canvas class="chart" id="card-chart3" height="40"></canvas>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-danger py-2 shadow-sm">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">44</div>
          <div>Notifications</div>
        </div>
        <i class="cil-bell icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3 mx-3" style="height:40px;">
        <canvas class="chart" id="card-chart4" height="40"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Main Traffic Chart -->
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between">
      <div>
        <h4 class="card-title mb-0">System Activity Overview</h4>
        <div class="small text-body-secondary">January - July 2026</div>
      </div>
      <div class="btn-toolbar d-none d-md-block" role="toolbar">
        <div class="btn-group btn-group-toggle mx-3" data-coreui-toggle="buttons">
          <input class="btn-check" id="option1" type="radio" name="options" autocomplete="off" checked="">
          <label class="btn btn-outline-secondary active"> Month</label>
          <input class="btn-check" id="option2" type="radio" name="options" autocomplete="off">
          <label class="btn btn-outline-secondary"> Year</label>
        </div>
        <button class="btn btn-primary" type="button">
          <i class="cil-cloud-download"></i>
        </button>
      </div>
    </div>
    <div class="c-chart-wrapper" style="height:300px;margin-top:40px;">
      <canvas class="chart" id="main-chart" height="300"></canvas>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Simple initialization for the main chart
  const ctx = document.getElementById('main-chart');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        datasets: [{
          label: 'Activity',
          backgroundColor: 'rgba(0, 0, 0, 0.1)',
          borderColor: '#321fdb',
          pointBackgroundColor: '#321fdb',
          data: [10, 30, 20, 45, 35, 60, 50],
          fill: true
        }]
      },
      options: {
        maintainAspectRatio: false,
        elements: {
          line: { tension: 0.4 },
          point: { radius: 0 }
        },
        scales: {
          x: { display: true },
          y: { beginAtZero: true, display: true }
        }
      }
    });
  }
</script>
@endsection
