<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('All Pending Books') }}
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
                  <th style="padding: 7px 10px; text-align: left;">ID</th>
                  <th style="padding: 7px 10px; text-align: left;">Title</th>
                  <th style="padding: 7px 10px; text-align: left;">Description</th>
                  <th style="padding: 7px 10px; text-align: left;">Image</th>
                  <th style="padding: 7px 10px; text-align: left;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($books as $book)
                  <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 7px 10px;">{{$book->id}}</td>
                    <td style="padding: 7px 10px;">
                      <h5>{{$book->title}}</h5>
                    </td>
                    <td style="padding: 7px 10px;">{{Str::limit($book->description, 100)}}</td>
                    <td style="padding: 7px 10px;">
                      <img style="width:100px;height:100px" src="{{ asset('storage/' . $book->cover_image) }}"
                        alt="Book Image">
                    </td>
                    <td class="d-flex align-items-center justify-content-center" style="height: 100px">
                      <a href="{{route('admin.approve.book', $book->id)}}" class="btn btn-sm btn-success mt-2 text-white me-1"><i
                          class="fa-regular fa-circle-check"></i></a>
                      <a href="{{route('admin.reject.book', $book->id)}}" class="btn btn-sm btn-danger mt-2"><i class="fa-regular fa-circle-xmark"></i></a>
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