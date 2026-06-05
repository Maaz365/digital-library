<x-app-layout>

<x-slot name="header">
    <h2 class="h4 mb-0">
        <i class="fas fa-list me-2"></i>
        All Categories
    </h2>
</x-slot>

<div class="container-fluid py-4 px-lg-5">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold text-dark">
                <i class="fas fa-tags text-primary me-2"></i>
                Categories
            </h3>

            <p class="text-muted mb-0">
                Manage all available Categories
            </p>
        </div>

        <a href="{{ route('admin.addcategory') }}"
           class="btn btn-primary">

            <i class="fas fa-plus me-1"></i>
            Add New Category

        </a>

    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th width="180">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($category as $categories)

                            <tr>

                                <td>{{ $categories->id }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $categories->name }}
                                    </span>
                                </td>

                                <td>

                                    <a href="{{ route('admin.editcat', $categories->id) }}"
                                       class="btn btn-sm btn-success">

                                        <i class="fas fa-pen"></i>

                                    </a>

                                    <form action="{{ route('admin.destroycat', $categories->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this category?')">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center py-5">

                                    <h5 class="text-muted">
                                        No Categories found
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