@extends('layouts.hr-layout')

@section('content')
<!-- HR Stats Grid -->
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-primary py-2 shadow-sm border-0">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">1,244</div>
          <div>Total Employees</div>
        </div>
        <i class="cil-people icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3 mx-3" style="height:40px;">
        <canvas class="chart" id="hr-card-chart1" height="40"></canvas>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-info py-2 shadow-sm border-0">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">12</div>
          <div>Pending Leaves</div>
        </div>
        <i class="cil-calendar-check icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3 mx-3" style="height:40px;">
        <canvas class="chart" id="hr-card-chart2" height="40"></canvas>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-warning py-2 shadow-sm border-0">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">5</div>
          <div>New Applications</div>
        </div>
        <i class="cil-user-plus icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3" style="height:40px;">
        <canvas class="chart" id="hr-card-chart3" height="40"></canvas>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card text-white bg-danger py-2 shadow-sm border-0">
      <div class="card-body pb-0 d-flex justify-content-between align-items-start">
        <div>
          <div class="fs-4 fw-semibold">98%</div>
          <div>Payroll Ready</div>
        </div>
        <i class="cil-money icon icon-lg"></i>
      </div>
      <div class="c-chart-wrapper mt-3 mx-3" style="height:40px;">
        <canvas class="chart" id="hr-card-chart4" height="40"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Recruitment & Leave Overview -->
<div class="row g-4 mb-4">
  <div class="col-md-8">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Recent Leave Requests</h5>
        <button class="btn btn-sm btn-outline-primary border-0">View All</button>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-body-secondary small fw-semibold text-uppercase">
              <tr>
                <th class="ps-4">Employee</th>
                <th>Type</th>
                <th>Status</th>
                <th class="text-end pe-4">Applied At</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-md border me-3">JD</div>
                    <div class="fw-semibold">John Doe</div>
                  </div>
                </td>
                <td>Annual</td>
                <td><span class="badge bg-warning-subtle text-warning border border-warning">Pending</span></td>
                <td class="text-end pe-4 small text-body-secondary">2 hours ago</td>
              </tr>
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-md border me-3">SS</div>
                    <div class="fw-semibold">Sarah Smith</div>
                  </div>
                </td>
                <td>Sick</td>
                <td><span class="badge bg-success-subtle text-success border border-success">Approved</span></td>
                <td class="text-end pe-4 small text-body-secondary">Yesterday</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white border-0 py-3 fw-bold">Department Dist.</div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <div style="height: 200px; width: 200px;">
          <canvas id="dept-chart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Simple Dept Chart initialization
  const deptCtx = document.getElementById('dept-chart');
  if (deptCtx) {
    new Chart(deptCtx, {
      type: 'doughnut',
      data: {
        labels: ['IT', 'HR', 'Sales', 'Admin'],
        datasets: [{
          data: [45, 15, 25, 15],
          backgroundColor: ['#321fdb', '#3399ff', '#f9b115', '#e55353'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
      }
    });
  }
</script>
@endsection