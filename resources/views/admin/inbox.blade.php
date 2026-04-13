<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Add New Book') }}
    </h2>
  </x-slot>


<div class="container py-4">
    <h4 class="mb-4">Messages</h4>

    <div class="list-group">
        @forelse($users as $user)
            <a href="{{ route('chat', $user->id) }}" 
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                
                <div>
                    <strong>{{ $user->name }}</strong><br>
                    <small class="text-muted">{{ $user->email }}</small>
                </div>

                <span class="badge bg-primary">Open Chat</span>
            </a>
        @empty
            <p>No messages yet.</p>
        @endforelse
    </div>
</div>

</x-app-layout>
