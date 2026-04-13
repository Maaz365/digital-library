<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Uploaded Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xxl">
                    <!--  all book   -->
                    <h4 style="color: #333; text-align: left; margin-bottom: 30px;">Books Management</h4>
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
                                    @foreach($book as $books)
                                        <tr style="border-bottom: 1px solid #ddd;">
                                            <td style="padding: 5px;">{{$books->id}}</td>
                                            <td style="padding: 5px;">
                                                <p class="h5">{{$books->title}}</p>
                                            </td>
                                            <td style="padding: 5px;">
                                                <p>{{$books->author}}</p>
                                            </td>
                                            <td style="padding: 5px;">
                                                <p style="width: 300px">{{Str::limit($books->description, 100, '...')}}</p>
                                            </td>
                                            <td style="padding: 5px">
                                                <p class="fw-bold">{{$books->category->name}}</p>
                                            </td>
                                            <td style="padding: 5px;"><img
                                                    style="height: 80px; width: 70x; object-fit: cover;"
                                                    src="{{asset('storage/' . $books->cover_image)}}"
                                                    alt="{{$books->cover_image}}">
                                            </td>
                                            <td class="d-flex align-items-center justify-content-center"
                                                style="height: 100px">
                                                <a href="{{ route('admin.showbook', $books->id) }}"
                                                    class="btn btn-sm btn-primary mt-2 text-white me-1"><i
                                                        class="fa-solid fa-tv"></i></a>
                                                <a href="{{ route('admin.editbook', $books->id) }}"
                                                    class="btn btn-sm btn-warning mt-2 text-white me-1"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="{{ route('admin.destroybook', $books->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger mt-2"
                                                        onclick="return confirm('Are you sure?')"><i
                                                            class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>