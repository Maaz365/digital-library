<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 fw-bold">
                <i class="fas fa-pen-to-square text-warning me-2"></i> Edit Book
            </h2>
        </div>
    </x-slot>

    <div class="container py-4">

        {{-- Alerts --}}
        @if(session('status'))
            <div class="alert alert-success shadow-sm border-0">
                <i class="fas fa-check-circle me-1"></i>
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-0">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">

            {{-- FORM --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-edit text-primary me-2"></i> Book Information
                        </h5>

                        <form action="{{ route('admin.updatebook', $book->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- TITLE --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Title</label>
                                <input type="text" name="title" class="form-control form-control-lg"
                                    value="{{ $book->title }}" required>
                            </div>

                            <div class="row">
                                {{-- AUTHOR --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Author</label>
                                    <input type="text" name="author" class="form-control"
                                        value="{{ $book->author }}" required>
                                </div>
                                
                                {{-- CO AUTHORS --}}
<div class="mb-3">
    <label class="form-label fw-semibold">
        <i class="fas fa-users me-1"></i> Co Authors
    </label>

    <div id="coAuthorsWrapper">
        @if($book->coAuthors->count() > 0)

            @foreach($book->coAuthors as $index => $coAuthor)

                <div class="input-group mb-2 co-author-group">

                    <input type="text"
                           name="co_authors[]"
                           class="form-control"
                           value="{{ $coAuthor->name }}"
                           placeholder="Enter co-author name">

                    @if($index == 0)
                        <button type="button" class="btn btn-success addCoAuthor">
                            <i class="fas fa-plus"></i>
                        </button>
                    @else
                        <button type="button" class="btn btn-danger removeCoAuthor">
                            <i class="fas fa-minus"></i>
                        </button>
                    @endif

                </div>

            @endforeach

        @else

            <div class="input-group mb-2 co-author-group">

                <input type="text"
                       name="co_authors[]"
                       class="form-control"
                       placeholder="Enter co-author name">

                <button type="button" class="btn btn-success addCoAuthor">
                    <i class="fas fa-plus"></i>
                </button>

            </div>

        @endif

    </div>
</div>
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" rows="4" class="form-control"
                                    placeholder="Write book description...">{{ $book->description }}</textarea>
                            </div>

                            <div class="row">

                                {{-- ISBN --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">ISBN</label>
                                    <input type="text" name="isbn" class="form-control"
                                        value="{{ $book->isbn }}">
                                </div>

                                {{-- EDITION --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Edition</label>
                                    <input type="text" name="edition" class="form-control"
                                        value="{{ $book->edition }}">
                                </div>

                            </div>

                            {{-- CATEGORY --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Category</label>
                                <select name="category_id" class="form-select">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- language --}}
                            <div class="mb-3">
    <label class="form-label">Language</label>

    <select name="language_id" class="form-control">

    <option value="">Select Language</option>

    @foreach($languages as $language)

        <option value="{{ $language->id }}"
            {{ $book->language_id == $language->id ? 'selected' : '' }}>

            {{ $language->name }}

        </option>

    @endforeach

</select>
</div>

                            {{-- FILES --}}
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Cover Image</label>
                                    <input type="file" name="cover_image" class="form-control">

                                    @if($book->cover_image)
                                        <small class="text-muted d-block mt-2">Current Cover:</small>
                                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                                             class="rounded shadow-sm mt-1"
                                             width="100">
                                    @endif
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">PDF File</label>
                                    <input type="file" name="pdf_file" class="form-control">

                                    @if($book->pdf_file)
                                        <a href="{{ asset('storage/' . $book->pdf_file) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary mt-2">
                                            <i class="fas fa-file-pdf me-1"></i> View Current PDF
                                        </a>
                                    @endif
                                </div>

                            </div>

                            {{-- BUTTON --}}
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary px-4 rounded-pill">
                                    <i class="fas fa-save me-1"></i> Update Book
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

            {{-- SIDE PREVIEW PANEL --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 text-center">

                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-eye text-success me-1"></i> Preview
                        </h6>

                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                             class="img-fluid rounded shadow-sm mb-3"
                             style="max-height: 250px; object-fit: cover;">

                        <h5 class="fw-bold">{{ $book->title }}</h5>
                        <p class="text-muted mb-1">author: {{ $book->author }}</p>

                        <span class="badge bg-secondary">
                            {{ $book->category->name ?? 'Uncategorized' }}
                        </span>

                        <hr>

                        <p class="text-muted small">
                            {{ Str::limit($book->description, 120) }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- CO AUTHORS SCRIPT --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const wrapper = document.getElementById('coAuthorsWrapper');

        wrapper.addEventListener('click', function (e) {

            // ADD BUTTON
            if (e.target.closest('.addCoAuthor')) {

                const newField = document.createElement('div');

                newField.classList.add('input-group', 'mb-2', 'co-author-group');

                newField.innerHTML = `
                    <input type="text"
                           name="co_authors[]"
                           class="form-control"
                           placeholder="Enter co-author name">

                    <button type="button" class="btn btn-danger removeCoAuthor">
                        <i class="fas fa-minus"></i>
                    </button>
                `;

                wrapper.appendChild(newField);
            }

            // REMOVE BUTTON
            if (e.target.closest('.removeCoAuthor')) {
                e.target.closest('.co-author-group').remove();
            }

        });

    });
</script>
</x-app-layout>