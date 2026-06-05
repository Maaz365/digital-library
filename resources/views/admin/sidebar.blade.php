<div id="sidebar" class="bg-dark text-white p-3 vh-100 sidebar position-fixed"
  style="width:250px; top:0; left:0; height:100vh; z-index:1000;">
  <div class="d-flex align-items-center justify-content-center">
    <a style="text-decoration: none; display: flex;" href="{{ route('home') }}">
      <img src="{{ asset('img/maaz-logo-sm.jpg') }}" alt="" style="width: 40px">
      <h4 class="text-center mt-2 ms-1" style="color: #4f46e5">Digital<span style="color:#e1648c;">Library</span>
      </h4>
    </a>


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
    
    <!-- Language -->
    <li class="nav-item mt-2">
      <a class="nav-link text-white" data-bs-toggle="collapse" href="#languageMenu">
        <i class="fa-solid fa-earth-asia me-2"></i> <span class="menu-text">Languages</span>
      </a>

      <div class="collapse" id="languageMenu">
        <ul class="nav flex-column ms-3">

          <li class="nav-item">
            <a href="{{ route('languages.add') }}" class="nav-link text-white">
              Add Language
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('languages.all') }}" class="nav-link text-white">
              All Languages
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

    <!-- messages -->
    <li class="nav-item mt-2">
      <a href="{{ route('admin.contact.messages') }}" class="nav-link text-white">
        <i class="fas fa-message me-2"></i> <span class="menu-text">Messages</span>
      </a>
    </li>

    <!-- Settings -->
    <li class="nav-item mt-2">
      <a class="nav-link text-white" data-bs-toggle="collapse" href="#settingMenu">
        <i class="fas fa-gear me-2"></i> <span class="menu-text">Settings</span>
      </a>

      <div class="collapse" id="settingMenu">
        <ul class="nav flex-column ms-3">

          <li class="nav-item">
            <a href="{{ route('admin.about.edit') }}" class="nav-link text-white">
              Edit About
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.contact.edit') }}" class="nav-link text-white">
              Edit Contact
            </a>
          </li>

        </ul>
      </div>
    </li>

  </ul>
</div>