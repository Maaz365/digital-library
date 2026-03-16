<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('All Categories') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          <!--  all categories   -->
          <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Category Management</h1>

          <div style="overflow-x: auto;">
            <table
              style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
              <thead>
                <tr style="background-color: #4CAF50; color: white;">
                  <th style="padding: 12px 15px; text-align: left;">ID</th>
                  <th style="padding: 12px 15px; text-align: left;">Category Name</th>
                  <th style="padding: 12px 15px; text-align: left;">Actions</th>
                  <th style="padding: 12px 15px; text-align: left;">Actions</th>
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
                      <a href=""
                        style="background-color: #2196F3; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px;">Update</a>
                    </td>
                    <td style="padding: 12px 15px;">
                      <a href=""
                        style="background-color: #f44336; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">Delete</a>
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