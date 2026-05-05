<x-app-layout>

<x-slot name="header">
    <h2 class="h4 mb-0">
        <i class="fas fa-list me-2"></i> All Categories
    </h2>
</x-slot>

<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold text-dark">
            <i class="fas fa-tags text-primary me-2"></i> Category Management
        </h4>
    </div>

    <!-- Alerts -->
    @if(session('status'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Card -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-dark text-white">
            <i class="fas fa-folder-open me-2"></i> Categories List
        </div>

        <div class="card-body p-0 table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($category as $categories)

                        <tr>

                            <!-- ID -->
                            <td class="fw-bold text-muted">
                                #{{ $categories->id }}
                            </td>

                            <!-- Name -->
                            <td class="fw-semibold text-dark">
                                {{ $categories->name }}
                            </td>

                            <!-- Actions -->
                            <td class="text-center">

                                <!-- Edit -->
                                <a href="{{ route('admin.editcat', $categories->id) }}"
                                   class="btn btn-sm btn-outline-warning me-1">
                                    <i class="fas fa-pen"></i> Edit
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.destroycat', $categories->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                                No categories found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

</x-app-layout>