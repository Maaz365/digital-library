<x-app-layout>
  <div class="container py-4">

    <div class="row justify-content-center">
      <div class="col-lg-9">

        <!-- Header Card -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
              style="width:50px;height:50px;">
              <i class="fa-solid fa-circle-info"></i>
            </div>

            <div>
              <h5 class="mb-0">About Section Manager</h5>
              <small class="text-muted">Edit your homepage About content</small>
            </div>
          </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 shadow">

          <div class="card-header bg-white border-0">
            <h5 class="mb-0">
              <i class="fa-solid fa-pen-to-square text-primary me-2"></i>
              Edit Content
            </h5>
          </div>

          <div class="card-body">

            @if(session('success'))
              <div class="alert alert-success">
                <i class="fa-solid fa-check-circle me-1"></i>
                {{ session('success') }}
              </div>
            @endif

            <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <!-- Title -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-heading text-primary me-1"></i>
                  Title
                </label>
                <input type="text" name="title" value="{{ $about->title ?? '' }}" class="form-control"
                  placeholder="Enter about title">
              </div>

              <!-- First Paragraph -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-paragraph text-primary me-1"></i>
                  First Paragraph
                </label>
                <textarea name="description1" rows="4" class="form-control"
                  placeholder="Enter first paragraph">{{ $about->description1 ?? '' }}</textarea>
              </div>

              <!-- Second Paragraph -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-paragraph text-secondary me-1"></i>
                  Second Paragraph
                </label>
                <textarea name="description2" rows="4" class="form-control"
                  placeholder="Enter second paragraph">{{ $about->description2 ?? '' }}</textarea>
              </div>

              <!-- Image Upload -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-image text-primary me-1"></i>
                  Upload Image
                </label>
                <input type="file" name="image" class="form-control">
              </div>

              <!-- Current Image -->
              @if($about && $about->image)
                <div class="mb-4">
                  <label class="form-label">
                    <i class="fa-solid fa-image text-success me-1"></i>
                    Current Image
                  </label>
                  <div class="p-2 border rounded bg-light d-inline-block">
                    <img src="{{ asset('storage/' . $about->image) }}?v={{ time() }}"
                      style="max-width: 120px; border-radius: 8px;">
                  </div>
                </div>
              @endif

              <!-- Submit -->
              <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="fa-solid fa-floppy-disk me-2"></i>
                Save Changes
              </button>

            </form>
          </div>
        </div>

      </div>
    </div>

  </div>
</x-app-layout>