<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">My Downloads</h2>
    </x-slot>

    <div class="container py-4">

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                Downloaded Books
            </div>

            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Downloaded At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($downloads as $download)
                            <tr>
                                <td>{{ $download->book->title }}</td>

                                <td>{{ $download->book->author }}</td>

                                <td>
                                    {{ $download->book->category->name ?? 'Uncategorized' }}
                                </td>

                                <td>
                                    {{ $download->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('books.showbook', $download->book->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        View
                                    </a>

                                    <a href="{{ route('books.download', $download->book->id) }}"
                                        class="btn btn-success btn-sm">
                                        Download Again
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted h3 py-4">
                                    You have not downloaded any books yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</x-app-layout>