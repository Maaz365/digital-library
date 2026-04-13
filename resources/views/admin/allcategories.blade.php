<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('All Categories') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
      <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xxl">
          <!--  all categories   -->
          <h4 style="color: #333; text-align: left; margin-bottom: 30px;">Category Management</h4>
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
          <div style="overflow-x: auto;">
            <table
              style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
              <thead class="bg-dark text-light">
                <tr>
                  <th style="padding: 12px 15px; text-align: left;">ID</th>
                  <th style="padding: 12px 15px; text-align: left;">Category Name</th>
                  <th style="padding: 12px 15px; text-align: left;">Action</th>
                  <th style="padding: 12px 15px; text-align: left;">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($category as $categories)
                  <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px 15px;">{{$categories->id}}</td>
                    <td style="padding: 12px 15px;">
                      <h5>{{$categories->name}}</h5>
                    </td>

                    <td style="padding: 12px 15px;">
                      <a href="{{ route('admin.editcat', $categories->id) }}" class="btn btn-sm btn-warning"><i
                          class="fa-solid fa-pen-to-square"> </i>Update</a>
                    </td>
                    <td style="padding: 12px 15px;">
                      <form action="{{ route('admin.destroycat', $categories->id) }}" method="POST"
                        style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                          <i class="fa-solid fa-trash"></i> Delete
                        </button>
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
</x-app-layout>