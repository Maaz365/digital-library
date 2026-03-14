<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('All Pending Books') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          <!--  all book   -->
          <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Books Management</h1>

          <div style="overflow-x: auto;">
            <table
              style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
              <thead>
                <tr style="background-color: #4CAF50; color: white;">
                  <th style="padding: 12px 15px; text-align: left;">ID</th>
                  <th style="padding: 12px 15px; text-align: left;">Title</th>
                  <th style="padding: 12px 15px; text-align: left;">Description</th>
                  <th style="padding: 12px 15px; text-align: left;">Image</th>
                  <th style="padding: 12px 15px; text-align: left;">Actions</th>
                  <th style="padding: 12px 15px; text-align: left;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($books as $book)
                  <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px 15px;">{{$book->id}}</td>
                    <td style="padding: 12px 15px;">
                      <h5>{{$book->title}}</h5>
                    </td>
                    <td style="padding: 12px 15px;">{{Str::limit($book->description, 100)}}</td>
                    <td style="padding: 12px 15px;">
                      <img style="width:100px;height:100px" src="{{ asset('storage/' . $book->cover_image) }}"
                        alt="Book Image">
                    </td>
                    <td style="padding: 12px 15px;">
                      <a href="{{route('admin.approve.book', $book->id)}}" class="btn btn-success">Approve</a>
                    </td>
                    <td style="padding: 12px 15px;">
                      <a href="{{route('admin.reject.book', $book->id)}}" class="btn btn-danger">
                        Reject
                      </a>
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