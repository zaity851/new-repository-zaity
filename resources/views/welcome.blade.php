@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Database Structure Overview</h5>
                <span class="badge bg-success-gradient">Active</span>
            </div>
            <div class="card-body">
                <p class="text-medium-emphasis">Welcome to the Zaity Management System. CoreUI has been successfully integrated via CDN.</p>
                <div class="row g-4 mt-2">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card text-white bg-primary shadow-sm">
                            <div class="card-body">
                                <div class="fs-4 fw-semibold">Users</div>
                                <div class="small text-white-50 text-uppercase fw-bold">Profiles & Info</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card text-white bg-info shadow-sm">
                            <div class="card-body">
                                <div class="fs-4 fw-semibold">Departments</div>
                                <div class="small text-white-50 text-uppercase fw-bold">Organization</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card text-white bg-warning shadow-sm">
                            <div class="card-body">
                                <div class="fs-4 fw-semibold">Employment</div>
                                <div class="small text-white-50 text-uppercase fw-bold">Salary & Stats</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card text-white bg-danger shadow-sm">
                            <div class="card-body">
                                <div class="fs-4 fw-semibold">Leaves</div>
                                <div class="small text-white-50 text-uppercase fw-bold">Tracking</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <h6 class="mb-3">Quick Actions</h6>
                    <button class="btn btn-primary" type="button">
                        <i class="cil-user-plus"></i> Add User
                    </button>
                    <button class="btn btn-info text-white" type="button">
                        <i class="cil-building"></i> Manage Departments
                    </button>
                    <button class="btn btn-success" type="button">
                        <i class="cil-check-alt"></i> Approve Leaves
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
