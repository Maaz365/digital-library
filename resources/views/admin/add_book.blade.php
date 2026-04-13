<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Add New Book') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
      <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">

          <div class="">
            <div class="card-header">
              <h4 class="mb-2">+ Add Book</h4>
            </div>

            <div class="card-body">
              @if(session('status'))
                <div class="alert alert-success">
                  {{ session('status') }}
                </div>
              @endif
              @if ($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form action="{{ route('admin.createbook') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Title -->
                <div class="mb-3">
                  <label class="form-label">Book Title <span class="required">*</span></label>
                  <input type="text" name="title" class="form-control" placeholder="Enter book title"
                    value="{{ old('title') }}">
                </div>

                <!-- Author -->
                <div class="mb-3">
                  <label class="form-label">Author <span class="required">*</span></label>
                  <input type="text" name="author" class="form-control" placeholder="Author name"
                    value="{{ old('author') }}">
                </div>

                <!-- ISBN -->
                <div class="mb-3">
                  <label class="form-label">ISBN</label>
                  <input type="text" name="isbn" class="form-control" placeholder="Enter ISBN number"
                    value="{{ old('isbn') }}">
                </div>

                <!-- Edition -->
                <div class="mb-3">
                  <label class="form-label">Edition</label>
                  <input type="text" name="edition" class="form-control" placeholder="Example: 1st Edition"
                    value="{{ old('edition') }}">
                </div>

                {{-- category --}}
                <div class="mb-3">
                  <label class="form-label">Category <span class="required">*</span></label>

                  <select name="category_id" id="category" class="form-select">
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                      <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                      </option>
                    @endforeach

                    {{-- NEW OPTION --}}
                    <option value="other" {{ old('category_id') == 'other' ? 'selected' : '' }}>
                      Other
                    </option>
                  </select>
                </div>

                {{-- NEW CATEGORY INPUT --}}
                <div class="mb-3" id="otherCategoryDiv" style="display: none;">
                  <label class="form-label">Enter New Category</label>
                  <input type="text" name="new_category" class="form-control" placeholder="Enter new category name"
                    value="{{ old('new_category') }}">
                </div>

                <!-- Description -->
                <div class="mb-3">
                  <label class="form-label">Description</label>
                  <textarea name="description" rows="4" class="form-control"
                    placeholder="Short book description">{{ old('description') }}</textarea>
                </div>

                <!-- Cover Image -->
                <div class="mb-3">
                  <label class="form-label">Cover Image</label>
                  <input type="file" name="cover_image" class="form-control">
                </div>

                <!-- PDF File -->
                <div class="mb-3">
                  <label class="form-label">PDF File <span class="required">*</span></label>
                  <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                </div>

                <!-- Published Date -->
                <div class="mb-4">
                  <label class="form-label">Published Date</label>
                  <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}">
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                  <button type="submit" class="btn btn-primary">Save Book</button>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- SCRIPT --}}
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      let categorySelect = document.getElementById('category');
      let otherDiv = document.getElementById('otherCategoryDiv');

      function toggleOther() {
        if (categorySelect.value === 'other') {
          otherDiv.style.display = 'block';
        } else {
          otherDiv.style.display = 'none';
        }
      }

      toggleOther(); // for old values
      categorySelect.addEventListener('change', toggleOther);
    });
  </script>
</x-app-layout>