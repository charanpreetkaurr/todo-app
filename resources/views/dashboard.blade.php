<x-app-layout>
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">{{ __('Dashboard') }}</h2>
                <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Total Tasks -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-muted text-uppercase small fw-bold">Total Tasks</h5>
                        <div class="d-flex align-items-baseline">
                            <h2 class="display-4 fw-bold text-primary mb-0">{{ $total }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Tasks -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-muted text-uppercase small fw-bold">Pending Tasks</h5>
                        <div class="d-flex align-items-baseline">
                            <h2 class="display-4 fw-bold text-warning mb-0">{{ $pending }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Tasks -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-muted text-uppercase small fw-bold">Completed Tasks</h5>
                        <div class="d-flex align-items-baseline">
                            <h2 class="display-4 fw-bold text-success mb-0">{{ $completed }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1">Quick Actions</h5>
                            <p class="text-muted mb-0">Manage your tasks or sign out.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('todos.index') }}" class="btn btn-primary">Go to My List</a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>