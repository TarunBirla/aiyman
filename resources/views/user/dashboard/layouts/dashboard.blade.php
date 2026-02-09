@extends('user.layouts.app')

@section('content')
    <!-- ============================================== -->
    <!-- DASHBOARD CONTENT -->
    <!-- ============================================== -->

    <div class="dashboard-wrapper">
        <div class="dashboard-container">

            <!-- Sidebar -->
            @include('user.dashboard.partials.sidebar')

            <!-- Content Area -->
            <main class="dashboard-content">
                @yield('dashboard-content')
            </main>

        </div>
    </div>
@endsection

@push('scripts')
    @stack('dashboard-scripts')
@endpush
