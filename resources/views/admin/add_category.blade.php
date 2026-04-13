<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Add New Category') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
      <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">

          <div class="card-header">
            <h4 class="mb-2">+ Add Category</h4>
          </div>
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
          <form action="{{ route('admin.createcategory') }}" method="POST">
            @csrf
            <label class="form-label pb-2">Category Name <span class="required">*</span></label>

            <input class="form-control" type="text" name="name" placeholder="Enter Book Category here!">
            <br><br>
            <input class="btn" style="background: #4f46e5; color: white;" type="submit" name="submit"
              value="Add Category" />
          </form>
        </div>
      </div>
    </div>
  </div>

</x-app-layout>