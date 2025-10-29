@extends('Admin.Layouts.App')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Card 1 -->
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-md bg-primary bg-opacity-10 rounded-circle">
                            <iconify-icon icon="solar:globus-outline"
                                class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted mb-0 text-truncate">Clicks</p>
                        <h3 class="text-dark mt-2 mb-0">15,352</h3>
                    </div>
                </div>
            </div>
            <div class="card-footer border-0 py-2 bg-light bg-opacity-50 mx-2 mb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> 3.02%</span>
                        <span class="text-muted ms-1 fs-12">From last month</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-md bg-primary bg-opacity-10 rounded-circle">
                            <iconify-icon icon="solar:bag-check-outline"
                                class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted mb-0 text-truncate">Sales</p>
                        <h3 class="text-dark mt-2 mb-0">8,764</h3>
                    </div>
                </div>
            </div>
            <div class="card-footer border-0 py-2 bg-light bg-opacity-50 mx-2 mb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-danger"> <i class="bx bxs-down-arrow fs-12"></i> 1.15%</span>
                        <span class="text-muted ms-1 fs-12">From last month</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-md bg-primary bg-opacity-10 rounded-circle">
                            <iconify-icon icon="solar:calendar-date-outline"
                                class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted mb-0 text-truncate">Events</p>
                        <h3 class="text-dark mt-2 mb-0">5,123</h3>
                    </div>
                </div>
            </div>
            <div class="card-footer border-0 py-2 bg-light bg-opacity-50 mx-2 mb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> 4.78%</span>
                        <span class="text-muted ms-1 fs-12">From last month</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-md bg-primary bg-opacity-10 rounded-circle">
                            <iconify-icon icon="solar:users-group-two-rounded-outline"
                                class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted mb-0 text-truncate">Users</p>
                        <h3 class="text-dark mt-2 mb-0">12,945</h3>
                    </div>
                </div>
            </div>
            <div class="card-footer border-0 py-2 bg-light bg-opacity-50 mx-2 mb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> 2.35%</span>
                        <span class="text-muted ms-1 fs-12">From last month</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-lg-6">
        <div class="card card-height-100">
            <div class="card-header d-flex align-items-center justify-content-between gap-2">
                <h4 class="card-title flex-grow-1">Top Pages</h4>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-light">ALL</button>
                    <button type="button" class="btn btn-sm btn-outline-light">1M</button>
                    <button type="button" class="btn btn-sm btn-outline-light">6M</button>
                    <button type="button" class="btn btn-sm btn-outline-light active">1Y</button>
                </div>
            </div>

            <div class="card-body pt-0">
                <div dir="ltr">
                    <div id="dash-performance-chart" class="apex-charts"></div>
                </div>
            </div>

        </div> <!-- end card-->
    </div> <!-- end col -->

    <div class="col-lg-6">
        <div class="card">
            <div
                class="d-flex card-header justify-content-between align-items-center border-bottom border-dashed">
                <h4 class="card-title">Sessions by Country</h4>
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        View Data
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item">Download</a>
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item">Export</a>
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item">Import</a>
                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div id="world-map-markers" class="mt-3" style="height: 300px">
                        </div>
                    </div>
                    <div class="col-lg-5" dir="ltr">
                        <div class="p-3 pb-0">
                            <!-- Country Data -->
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-1">
                                    <iconify-icon icon="circle-flags:us"
                                        class="fs-16 align-middle me-1"></iconify-icon> <span
                                        class="align-middle">United States</span>
                                </p>
                            </div>
                            <div class="row align-items-center mb-3">
                                <div class="col">
                                    <div class="progress progress-soft progress-sm">
                                        <div class="progress-bar bg-secondary" role="progressbar"
                                            style="width: 82.05%" aria-valuenow="" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <p class="mb-0 fs-13 fw-semibold">659k</p>
                                </div>
                            </div>

                            <!-- Country Data -->
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-1">
                                    <iconify-icon icon="circle-flags:ru"
                                        class="fs-16 align-middle me-1"></iconify-icon> <span
                                        class="align-middle">Russia</span>
                                </p>
                            </div>
                            <div class="row align-items-center mb-3">
                                <div class="col">
                                    <div class="progress progress-soft progress-sm">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: 70.5%" aria-valuenow="" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <p class="mb-0 fs-13 fw-semibold">485k</p>
                                </div>
                            </div>

                            <!-- Country Data -->
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-1">
                                    <iconify-icon icon="circle-flags:cn"
                                        class="fs-16 align-middle me-1"></iconify-icon> <span
                                        class="align-middle">China</span>
                                </p>
                            </div>
                            <div class="row align-items-center mb-3">
                                <div class="col">
                                    <div class="progress progress-soft progress-sm">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            style="width: 65.8%" aria-valuenow="" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <p class="mb-0 fs-13 fw-semibold">355k</p>
                                </div>
                            </div>

                            <!-- Country Data -->
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-1">
                                    <iconify-icon icon="circle-flags:ca"
                                        class="fs-16 align-middle me-1"></iconify-icon> <span
                                        class="align-middle">Canada</span>
                                </p>
                            </div>
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="progress progress-soft progress-sm">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: 55.8%" aria-valuenow="" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <p class="mb-0 fs-13 fw-semibold">204k</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end card-body-->


        </div> <!-- end card-->
    </div> <!-- end col-->

</div> <!-- End row -->


@endsection
@section('scripts')
 <script src="{{ asset('js/dashboard.js') }}"></script>
@endsection