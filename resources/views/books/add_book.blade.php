<x-app-layout>

<x-slot name="header">
    <h2 class="h4 mb-0">
        <i class="fas fa-plus-circle me-2"></i> Add New Book
    </h2>
</x-slot>

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Card -->
            <div class="card shadow-sm border-0">

                <!-- Header -->
                <div class="card-header bg-secondary text-white">
                    <i class="fas fa-book me-2"></i> Book Form
                </div>

                <div class="card-body">

                    <!-- Alerts -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-1"></i>
                            {{ session('success') }}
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

                    <form action="{{ route('createbook') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">

                            <!-- Title -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-heading me-1"></i> Book Title *
                                </label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Enter book title" value="{{ old('title') }}">
                            </div>

                            <!-- Author -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-user me-1"></i> Author *
                                </label>
                                <input type="text" name="author" class="form-control"
                                    placeholder="Author name" value="{{ old('author') }}">
                            </div>
                            
                            <!-- Co Author -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-user me-1"></i> Co_Author
                                </label>
                                <input type="text" name="co_author" class="form-control"
                                    placeholder="Co Author Name" value="{{ old('co_author') }}">
                            </div>

                            <!-- ISBN -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-barcode me-1"></i> ISBN
                                </label>
                                <input type="text" name="isbn" class="form-control"
                                    placeholder="ISBN number" value="{{ old('isbn') }}">
                            </div>

                            <!-- Edition -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-layer-group me-1"></i> Edition
                                </label>
                                <input type="text" name="edition" class="form-control"
                                    placeholder="e.g. 1st Edition" value="{{ old('edition') }}">
                            </div>

                            <!-- Published Date -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-1"></i> Published Date
                                </label>
                                <input type="date" name="published_at" class="form-control"
                                    value="{{ old('published_at') }}">
                            </div>

                            <!-- Category -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-list me-1"></i> Category *
                                </label>

                                <select name="category_id" id="category" class="form-select">
                                    <option value="">Select Category</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <!-- New Category -->
                            <div class="col-md-6" id="otherCategoryDiv" style="display:none;">
                                <label class="form-label">
                                    <i class="fas fa-plus me-1"></i> New Category
                                </label>
                                <input type="text" name="new_category" class="form-control"
                                    placeholder="Enter new category name">
                            </div>

                            <!-- Cover Image -->
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-image me-1"></i> Cover Image
                                </label>
                                <input type="file" name="cover_image" class="form-control">
                            </div>

                            <!-- PDF File -->
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-file-pdf text-danger me-1"></i> PDF File *
                                </label>
                                <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-align-left me-1"></i> Description
                                </label>
                                <textarea name="description" rows="4" class="form-control"
                                    placeholder="Short book description...">{{ old('description') }}</textarea>
                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fas fa-save me-1"></i> Save Book
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    let categorySelect = document.getElementById('category');
    let otherDiv = document.getElementById('otherCategoryDiv');

    function toggleOther() {
        otherDiv.style.display = categorySelect.value === 'other' ? 'block' : 'none';
    }

    toggleOther();
    categorySelect.addEventListener('change', toggleOther);
});
</script>

</x-app-layout>