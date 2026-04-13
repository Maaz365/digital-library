<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">Edit Book</h2>
    </x-slot>

    <div class="container py-4">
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

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.updatebook', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
                    </div>

                    <!-- Author -->
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-control"
                            placeholder="Short book description">{{ $book->author }}</textarea>
                    </div>

                    <!-- ISBN -->
                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}">
                    </div>

                    <!-- Edition -->
                    <div class="mb-3">
                        <label class="form-label">Edition</label>
                        <input type="text" name="edition" class="form-control" value="{{ $book->edition }}">
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cover Image</label>
                        <input type="file" name="cover_image" class="form-control">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="cover" class="img-fluid mt-2"
                                width="120">
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">PDF File</label>
                        <input type="file" name="pdf_file" class="form-control">
                        @if($book->pdf_file)
                            <a href="{{ asset('storage/' . $book->pdf_file) }}" target="_blank" class="d-block mt-1">
                                Current PDF
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Book
                    </button>
                </form>
            </div>
        </div>
    </div>

</x-app-layout>