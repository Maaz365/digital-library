<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            My Uploaded Books
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xxl">
                    <!--  all book   -->
                    <h4 style="color: #333; text-align: left; margin-bottom: 30px;">My Books</h4>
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
                        <div class="card-body table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="padding: 5px; text-align: left;">ID</th>
                                        <th style="padding: 5px; text-align: left;">Title</th>
                                        <th style="padding: 5px; text-align: left;">Author</th>
                                        <th style="padding: 5px; text-align: left;">Description</th>
                                        <th style="padding: 5px; text-align: left;">Category</th>
                                        <th style="padding: 5px; text-align: left;">Image</th>
                                        <th style="padding: 5px; text-align: left;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($myBooks as $book)
                                        <tr style="border-bottom: 1px solid #ddd;">
                                            <td style="padding: 5px">{{$book->id}}</td>
                                            <td style="padding: 5px">{{ $book->title }}</td>
                                            <td style="padding: 5px;">
                                                <p>{{$book->author}}</p>
                                            </td>
                                            <td style="padding: 5px">
                                                <p style="width: 300px">{{Str::limit($book->description, 100, '...')}}</p>
                                            </td>
                                            <td style="padding: 5px">
                                                <p class="fw-bold">{{$book->category->name}}</p>
                                            </td>
                                            <td style="padding: 5px">
                                                <img style="width:70px; height:80px; object-fit: cover;"
                                                    src="{{ asset('storage/' . $book->cover_image) }}" alt="Book Image">
                                            </td>


                                            <td class="d-flex align-items-center justify-content-center"
                                                style="height: 100px">
                                                <a href="{{ route('books.showbook', $book->id) }}"
                                                    class="btn btn-sm btn-outline-primary mt-2 me-1"><i
                                                        class="fa-solid fa-eye"></i></a>
                                                <a href="{{ route('books.edit', $book->id) }}"
                                                    class="btn btn-sm btn-outline-warning mt-2 me-1"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="{{ route('books.destroy', $book) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger mt-2"
                                                        onclick="return confirm('Are you sure?')"><i
                                                            class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </td>
            
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">You haven't uploaded any books
                                                yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="mt-4">
                        {{ $myBooks->links() }} <!-- Pagination links -->
                    </div>






                </div>
            </div>
        </div>
    </div>

</x-app-layout>