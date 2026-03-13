<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Add New Category') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900" style="text-align: center; border: 1px solid blue;">
          @if(session('status'))
            <div style="background-color: lightblue; padding: 7px 0; margin-bottom: 20px;" class="alert alert-success">
              {{ session('status') }}
            </div>
          @endif
          <form action="{{ route('admin.createcategory') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Enter Book Category here!" style="width: 400px; padding: 10px;">
            <br><br>
            <input
              style="background: white; color: rgb(61, 112, 232); border: 1px solid rgb(61, 112, 232); padding: 3px 8px; border-radius: 4px; cursor: pointer;"
              type="submit" name="submit" value="Add Category">
          </form>
        </div>
      </div>
    </div>
  </div>

</x-app-layout>