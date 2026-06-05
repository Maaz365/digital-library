<x-app-layout>

    <x-slot name="header">
        <h2 class="h4 mb-0">
            <i class="fas fa-list me-2"></i> Add New Category
        </h2>
    </x-slot>

    <div class="container-fluid py-4 px-lg-5">

        <!-- Title -->
        <div class="mb-4">
            <h3 class="fw-bold text-dark">
                <i class="fas fa-tags text-primary me-2"></i>
                Category Management
            </h3>

            <p class="text-muted mb-0">
                Add and organize book categories
            </p>
        </div>

         {{-- Alerts --}}
                @if(session('status'))
                    <div class="alert alert-success">
                        <i class="fas fa-circle-check me-1"></i>
                        {{ session('status') }}
                    </div>
                @endif

        <!-- Card -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white py-3">
                <i class="fas fa-plus-circle me-2"></i>
                Add New Category
            </div>

            <div class="card-body p-5">

                {{-- Form --}}
                <form action="{{ route('admin.addcategory') }}" method="POST">

                    @csrf

                    <div class="row justify-content-center">

                        <div class="col-lg-8">

                            <label class="form-label fw-semibold mb-2">
                                <i class="fa-solid fa-table-list me-1"></i>
                                Category Name *
                            </label>

                            <input type="text" name="name" class="form-control form-control-lg"
                                placeholder="Enter category name">

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                            <button type="submit" class="btn btn-primary w-100 mt-4">

                                <i class="fas fa-plus-circle me-1"></i>
                                Add Category

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>