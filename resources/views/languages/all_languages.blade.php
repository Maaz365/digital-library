<x-app-layout>

<x-slot name="header">
    <h2 class="h4 mb-0">
        <i class="fas fa-language me-2"></i>
        All Languages
    </h2>
</x-slot>

<div class="container-fluid py-4 px-lg-5">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold text-dark">
                <i class="fas fa-globe text-primary me-2"></i>
                Languages
            </h3>

            <p class="text-muted mb-0">
                Manage all available languages
            </p>
        </div>

        <a href="{{ route('languages.add') }}"
           class="btn btn-primary">

            <i class="fas fa-plus me-1"></i>
            Add Language

        </a>

    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>ID</th>
                            <th>Language Name</th>
                            <th width="180">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($languages as $language)

                            <tr>

                                <td>{{ $language->id }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $language->name }}
                                    </span>
                                </td>

                                <td>

                                    <a href="{{ route('languages.edit', $language->id) }}"
                                       class="btn btn-sm btn-success">

                                        <i class="fas fa-pen"></i>

                                    </a>

                                    <form action="{{ route('languages.delete', $language->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this language?')">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center py-5">

                                    <h5 class="text-muted">
                                        No languages found
                                    </h5>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</x-app-layout>