<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">My Favorites</h2>
    </x-slot>

    <div class="container py-4">

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                Favorite Books
            </div>

            <div class="card-body p-0">
                <table class="table table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Added At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($favorites as $favorite)

                            <tr>
                                <td>{{ $favorite->book->title }}</td>

                                <td>{{ $favorite->book->author }}</td>

                                <td>
                                    {{ $favorite->book->category->name ?? 'Uncategorized' }}
                                </td>

                                <td>
                                    {{ $favorite->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('books.showbook', $favorite->book->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        View
                                    </a>

                                    <a href="{{ route('books.download', $favorite->book->id) }}"
                                        class="btn btn-success btn-sm">
                                        Download
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No favorite books yet.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

    </div>
</x-app-layout>