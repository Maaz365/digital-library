<x-app-layout>
    <x-slot name="header">
        <h2 class="h4">All Users</h2>
    </x-slot>

    <div class="container py-4">

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('admin.users') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
                    value="{{ $search }}">
                <button class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Stats</th>
                            <th>User Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $key => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $key }}</td>

                                {{-- User Info --}}
                                <td>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small>{{ $user->email }}</small>
                                </td>

                                {{-- Stats Cards --}}
                                <td class="d-flex flex-wrap gap-2">
                                    <div class="p-2 shadow-sm text-center flex-fill"
                                        style="min-width:100px; background:#f8f9fa; border-radius:10px;">
                                        <i class="fas fa-book fa-2x text-primary"></i>
                                        <div class="mt-1 fw-bold">{{ $user->books_count }}</div>
                                        <small>Books</small>
                                    </div>
                                    <div class="p-2 shadow-sm text-center flex-fill"
                                        style="min-width:100px; background:#f8f9fa; border-radius:10px;">
                                        <i class="fas fa-download fa-2x text-info"></i>
                                        <div class="mt-1 fw-bold">{{ $user->downloads_count }}</div>
                                        <small>Downloads</small>
                                    </div>
                                </td>

                                {{-- Role --}}
                                <td>
                                    <form action="{{ route('admin.users.role', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()"
                                            class="form-select form-select-sm">
                                            <option value="user" {{ $user->usertype === 'user' ? 'selected' : '' }}>User
                                            </option>
                                            <option value="admin" {{ $user->usertype === 'admin' ? 'selected' : '' }}>Admin
                                            </option>
                                        </select>
                                    </form>
                                </td>

                                {{-- Status Toggle --}}
                                <td>
                                    <form method="POST" action="{{ route('admin.users.status', $user->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="switch mb-0">
                                            <input type="checkbox" onchange="this.form.submit()" {{ $user->status === 'active' ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </form>
                                </td>

                                {{-- Actions --}}
                                <td class="text-center align-middle">
                                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Toggle Switch CSS --}}
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #dc3545;
            transition: 0.4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #28a745;
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }
    </style>
</x-app-layout>