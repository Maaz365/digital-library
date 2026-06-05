<x-app-layout>

    <x-slot name="header">
        <h2 class="h4 mb-0">
            <i class="fas fa-pen me-2"></i>
            Edit Language
        </h2>
    </x-slot>

    <div class="container-fluid py-4 px-lg-5">

        <!-- Title -->
        <div class="mb-4">

            <h3 class="fw-bold text-dark">
                <i class="fas fa-language text-primary me-2"></i>
                Update Language
            </h3>

            <p class="text-muted mb-0">
                Modify language information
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

            <div class="card-header bg-success text-white py-3">

                <i class="fas fa-pen-to-square me-2"></i>
                Edit Language

            </div>

            <div class="card-body p-5">


                <form action="{{ route('languages.update', $language->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row justify-content-center">

                        <div class="col-lg-8">

                            <label class="form-label fw-semibold mb-2">
                                Language Name
                            </label>

                            <input type="text" name="name" value="{{ $language->name }}"
                                class="form-control form-control-lg">

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                            <button class="btn btn-success w-100 mt-4">

                                <i class="fas fa-check-circle me-1"></i>
                                Update Language

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>