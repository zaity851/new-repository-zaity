@extends('layouts.employee-layout')

@section('content')
<!-- Employee Welcome Banner -->
<div class="card mb-4 border-0 bg-primary text-white shadow-sm overflow-hidden" style="border-radius: 1rem;">
  <div class="card-body p-4 d-flex align-items-center">
    <div class="avatar avatar-xl border border-3 border-white shadow-sm me-4 d-flex align-items-center justify-content-center bg-white bg-opacity-25">
      <i class="cil-user icon-3xl text-white"></i>
    </div>
    <div>
      <h2 class="mb-1">Hello, {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}! 👋</h2>
      <p class="mb-0 opacity-75">Welcome to your personal dashboard. Have a productive day!</p>
    </div>
  </div>
</div>

<!-- Employee Stats Grid -->
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-4">
    <div class="card border-0 shadow-sm text-center py-4 h-100">
      <div class="card-body">
        <div class="text-info mb-3">
          <i class="cil-calendar icon-3xl"></i>
        </div>
        <div class="fs-2 fw-bold text-dark">18 Days</div>
        <div class="text-body-secondary small text-uppercase fw-semibold">Leave Balance</div>
        <div class="progress progress-thin mt-3 mx-auto" style="width: 60%">
          <div class="progress-bar bg-info" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-4">
    <div class="card border-0 shadow-sm text-center py-4 h-100">
      <div class="card-body">
        <div class="text-warning mb-3">
          <i class="cil-clock icon-3xl"></i>
        </div>
        <div class="fs-2 fw-bold text-dark">2</div>
        <div class="text-body-secondary small text-uppercase fw-semibold">Pending Applications</div>
        <div class="progress progress-thin mt-3 mx-auto" style="width: 60%">
          <div class="progress-bar bg-warning" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-12 col-xl-4">
    <div class="card border-0 shadow-sm text-center py-4 h-100">
      <div class="card-body">
        <div class="text-success mb-3">
          <i class="cil-check-alt icon-3xl"></i>
        </div>
        <div class="fs-2 fw-bold text-dark">15</div>
        <div class="text-body-secondary small text-uppercase fw-semibold">Approved Results</div>
        <div class="progress progress-thin mt-3 mx-auto" style="width: 60%">
          <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Info & Actions -->
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0 py-3 fw-bold d-flex justify-content-between align-items-center">
        <span>Recent Company News</span>
        <i class="cil-bullhorn text-primary"></i>
      </div>
      <div class="card-body">
        <div class="d-flex mb-4">
          <div class="flex-shrink-0">
            <span class="avatar avatar-md bg-primary-subtle text-primary d-flex align-items-center justify-content-center rounded">
              <i class="cil-star"></i>
            </span>
          </div>
          <div class="ms-3">
            <div class="fw-semibold">Monthly Townhall Meeting</div>
            <div class="small text-body-secondary">Join us this Friday for our monthly company update.</div>
          </div>
        </div>
        <div class="d-flex">
          <div class="flex-shrink-0">
            <span class="avatar avatar-md bg-success-subtle text-success d-flex align-items-center justify-content-center rounded">
              <i class="cil-envelope-open"></i>
            </span>
          </div>
          <div class="ms-3">
            <div class="fw-semibold">New Benefits Package</div>
            <div class="small text-body-secondary">Check your email for details on the updated health benefits.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-white border-0 py-3 fw-bold">My Quick Actions</div>
      <div class="card-body d-grid gap-3">
        <button class="btn btn-primary py-2 shadow-sm d-flex align-items-center justify-content-center">
          <i class="cil-pencil me-2"></i> Apply for Leave
        </button>
        <button class="btn btn-info text-white py-2 shadow-sm d-flex align-items-center justify-content-center">
          <i class="cil-description me-2"></i> View Reports
        </button>
        <button class="btn btn-light py-2 border d-flex align-items-center justify-content-center">
          <i class="cil-user me-2"></i> Update Profile
        </button>
      </div>
    </div>
  </div>
</div>
@endsection