<x-app-layout>
  <div class="container py-4">

    <div class="row justify-content-center">
      <div class="col-lg-9">

        <!-- Header Card -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body d-flex align-items-center gap-3">

            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
              style="width:50px;height:50px;">
              <i class="fa-solid fa-address-book"></i>
            </div>

            <div>
              <h5 class="mb-0">Contact Section Manager</h5>
              <small class="text-muted">Edit your website contact information</small>
            </div>

          </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 shadow">

          <div class="card-header bg-white border-0">
            <h5 class="mb-0">
              <i class="fa-solid fa-pen-to-square text-primary me-2"></i>
              Edit Contact Content
            </h5>
          </div>

          <div class="card-body">

            @if(session('success'))
              <div class="alert alert-success">
                <i class="fa-solid fa-check-circle me-1"></i>
                {{ session('success') }}
              </div>
            @endif

            <form action="{{ route('admin.contact.update') }}" method="POST">
              @csrf

              <!-- Title -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-heading text-primary me-1"></i>
                  Title
                </label>
                <input type="text"
                       name="title"
                       value="{{ $contact->title ?? '' }}"
                       class="form-control"
                       placeholder="Enter contact title">
              </div>

              <!-- Heading -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-heading text-secondary me-1"></i>
                  Heading
                </label>
                <input type="text"
                       name="heading"
                       value="{{ $contact->heading ?? '' }}"
                       class="form-control"
                       placeholder="Enter contact heading">
              </div>

              <!-- Description -->
              <div class="mb-4">
                <label class="form-label">
                  <i class="fa-solid fa-paragraph text-primary me-1"></i>
                  Description
                </label>
                <textarea name="description"
                          rows="4"
                          class="form-control"
                          placeholder="Enter contact description">{{ $contact->description ?? '' }}</textarea>
              </div>

              <div class="row">

                <!-- Email -->
                <div class="col-md-6 mb-4">
                  <label class="form-label">
                    <i class="fa-solid fa-envelope text-primary me-1"></i>
                    Email
                  </label>
                  <input type="email"
                         name="email"
                         value="{{ $contact->email ?? '' }}"
                         class="form-control"
                         placeholder="Enter email">
                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-4">
                  <label class="form-label">
                    <i class="fa-solid fa-phone text-primary me-1"></i>
                    Phone
                  </label>
                  <input type="text"
                         name="phone"
                         value="{{ $contact->phone ?? '' }}"
                         class="form-control"
                         placeholder="Enter phone number">
                </div>

              </div>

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