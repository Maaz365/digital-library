<x-app-layout>

    <x-slot name="header">
        <h2 class="h4 mb-0">
            <i class="fas fa-layer-group me-2 text-primary"></i> Edit Category
        </h2>
    </x-slot>

    <div class="container py-4">

        <!-- Alerts -->
        @if(session('status'))
            <div class="alert alert-success shadow-sm">
                <i class="fas fa-check-circle me-1"></i>
                {{ session('status') }}
            </div>
        @endif

        <!-- Page Card -->
        <div class="card border-0 shadow-lg rounded-4">

            <!-- Header -->
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-edit me-2 text-warning"></i>
                    Update Category Details
                </h5>
                <small class="text-muted">Modify category name and save changes</small>
            </div>

            <!-- Body -->
            <div class="card-body p-4">

                <form action="{{ route('admin.updatecat', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Category Name -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-tag me-1 text-secondary"></i> Category Name
                        </label>

                        <input type="text" name="name" class="form-control form-control-lg rounded-3"
                            value="{{ $category->name }}" placeholder="Enter category name" required>
                    </div>

                    <!-- Info Box -->
                    <div class="alert alert-light border rounded-3 mb-4">
                        <i class="fas fa-info-circle text-primary me-1"></i>
                        Updating this category will affect all related books.
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between align-items-center">

                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Update Category
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>