<div id="sidebar" class="bg-dark text-white p-3 vh-100 sidebar" style="width:250px;">
  <div class="d-flex align-items-center justify-content-center">
    <a href="{{ route('home') }}">
      <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
    </a>
    <h4 class="text-center mt-2 ms-1" style="color: #4f46e5">Digital<span style="color:#e1648c;">Library</span>
    </h4>

  </div>
  <hr />

  <ul class="nav flex-column">

    <li class="nav-item mb-2">
      <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
        <i class="fas fa-home me-2"></i> <span class="menu-text">Admin Dashboard</span>
      </a>
    </li>

    <!-- Profile -->
    <li class="nav-item">
      <a class="nav-link text-white" data-bs-toggle="collapse" href="#profileMenu" role="button">
        <i class="fas fa-user me-2"></i> <span class="menu-text">Profile</span>
      </a>

      <div class="collapse" id="profileMenu">
        <ul class="nav flex-column ms-3">
          <li class="nav-item">
            <a href="{{ route('profile.edit') }}" class="nav-link text-white">Edit Profile</a>
          </li>

          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf

              <x-dropdown-link class="nav-link" :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                {{ __('Log Out') }}
              </x-dropdown-link>
            </form>
          </li>
        </ul>
      </div>
    </li>

    <!-- Books -->
    <li class="nav-item mt-2">
      <a class="nav-link text-white" data-bs-toggle="collapse" href="#booksMenu" role="button">
        <i class="fas fa-book me-2"></i> <span class="menu-text">Books</span>
      </a>

      <div class="collapse" id="booksMenu">
        <ul class="nav flex-column ms-3">
          <li class="nav-item">
            <a href="{{ route('admin.addbook') }}" class="nav-link text-white">Add Book</a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.allbooks') }}" class="nav-link text-white">All Books</a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.pending.books') }}" class="nav-link text-white">Pending
              Books</a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Categories -->
    <li class="nav-item mt-2">
      <a class="nav-link text-white" data-bs-toggle="collapse" href="#categoryMenu">
        <i class="fas fa-list me-2"></i> <span class="menu-text">Categories</span>
      </a>

      <div class="collapse" id="categoryMenu">
        <ul class="nav flex-column ms-3">

          <li class="nav-item">
            <a href="{{ route('admin.addcategory') }}" class="nav-link text-white">
              Add Category
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.allcategories') }}" class="nav-link text-white">
              All Categories
            </a>
          </li>

        </ul>
      </div>
    </li>

    <!-- Users -->
    <li class="nav-item mt-2">
      <a href="{{ route('admin.users') }}" class="nav-link text-white">
        <i class="fas fa-users me-2"></i> <span class="menu-text">All Users</span>
      </a>
    </li>

    <!-- Users -->
    <li class="nav-item mt-2">
      <a href="{{ route('admin.inbox') }}" class="nav-link text-white">
        <i class="fa-solid fa-message me-2"></i> <span class="menu-text">Messages</span>
      </a>
    </li>

    <li class="nav-item mt-2">
      <a href="" class="nav-link text-white">
        <i class="fa-solid fa-gear me-2"></i> <span class="menu-text">Settings</span>
      </a>
    </li>

  </ul>
</div>