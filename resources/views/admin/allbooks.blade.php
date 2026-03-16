<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Uploaded Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-8 lg:px-10">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!--  all book   -->
                    <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Books Management</h1>

                    <div style="overflow-x: auto;">
                        <table
                            style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                            <thead>
                                <tr style="background-color: #4CAF50; color: white;">
                                    <th style="padding: 8px 12px; text-align: left;">ID</th>
                                    <th style="padding: 8px 12px; text-align: left;">Title</th>
                                    <th style="padding: 8px 12px; text-align: left;">Description</th>
                                    <th style="padding: 8px 12px; text-align: left;">Image</th>
                                    <th style="padding: 8px 12px; text-align: left;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($book as $books)
                                    <tr style="border-bottom: 1px solid #ddd;">
                                        <td style="padding: 8px 12px;">{{$books->id}}</td>
                                        <td style="padding: 8px 12px;">
                                            <p class="h5">{{$books->title}}</p>
                                        </td>
                                        <td style="padding: 8px 12px;">{{Str::limit($books->description, 100)}}</td>
                                        <td style="padding: 8px 12px;"><img style="width: 100px; height: 100px;"
                                                src="{{asset('storage/' . $books->cover_image)}}"
                                                alt="{{$books->cover_image}}">
                                        <td class="d-flex align-items-center justify-content-center" style="height: 100px">
                                            <a href="" class="btn btn-sm btn-warning mt-2 text-white me-1"><i
                                                    class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="" class="btn btn-sm btn-danger mt-2"><i
                                                    class="fa-solid fa-trash-can"></i></a>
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
</x-app-layout>