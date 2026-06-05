<x-app-layout>

    <x-slot name="header">
        <h2 class="h4 mb-0">
            <i class="fa-solid fa-language me-2"></i> Add New Language
        </h2>
    </x-slot>

    <div class="container-fluid py-4 px-lg-5">

        <!-- Title -->
        <div class="mb-4">
            <h3 class="fw-bold text-dark">
                <i class="fa-solid fa-globe me-2"></i>
                Language Management
            </h3>

            <p class="text-muted mb-0">
                Add and organize book language
            </p>
        </div>

         {{-- Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-circle-check me-1"></i>
                        {{ session('success') }}
                    </div>
                @endif

        <!-- Card -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white py-3">
                <i class="fas fa-plus-circle me-2"></i>
                Add New Language
            </div>

            <div class="card-body p-5">

                {{-- Form --}}
                <form action="{{ route('languages.store') }}" method="POST">

                    @csrf

                    <div class="row justify-content-center">

                        <div class="col-lg-8">

                            <label class="form-label fw-semibold mb-2">
                                <i class="fa-solid fa-earth-asia me-1"></i>
                                Language Name *
                            </label>

                            <input type="text" name="name" class="form-control form-control-lg"
                                placeholder="Enter Language name">

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                            <button type="submit" class="btn btn-primary w-100 mt-4">

                                <i class="fas fa-plus-circle me-1"></i>
                                Add Language

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>