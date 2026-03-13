<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            My Uploaded Books
        </h2>
    </x-slot>

    <div class="container py-4">

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                My Books
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Uploaded At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myBooks as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->category->name ?? 'Uncategorized' }}</td>
                                <td>{{ $book->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('books.showbook', $book->id) }}"
                                        class="btn btn-outline-primary btn-sm">View</a>
                                    <a href="{{ route('books.edit', $book->id) }}"
                                        class="btn btn-outline-warning btn-sm">Edit</a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">You haven't uploaded any books yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-3">
                    {{ $myBooks->links() }} <!-- Pagination links -->
                </div>
            </div>
        </div>

    </div>
</x-app-layout>