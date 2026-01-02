  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <li class="nav-item">
              <a class="nav-link" href="{{ route('dashboard') }}">
                  <i class="bi bi-grid"></i>
                  <span>Dashboard</span>
              </a>
          </li><!-- End Dashboard Nav -->

          <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('categories') }} ">
                  <i class="bi bi-clipboard-data"></i>
                  <span>Categories</span>
              </a>
          </li>
          <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('news.view') }}">
                  <i class="bi bi-globe"></i>
                  <span>News Article</span>
              </a>

          </li>

          <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('users.index') }}">
                  <i class="bi bi-globe"></i>
                  <span>Users</span>
              </a>

          </li>
      </ul>

  </aside><!-- End Sidebar-->
