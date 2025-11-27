<!-- Left Sidebar Start (Clean) -->
<div class="app-sidebar-menu sidebar-clean">
  <div class="h-100" data-simplebar>
    <div id="sidebar-menu">
      <div class="logo-box">
        <a href="{{ route('dashboard') }}" class="logo logo-light">
          <span class="logo-sm">
            <img src="/images/logo-sm.png" alt="" height="22">
          </span>
          <span class="logo-lg">
            <img src="/images/logo-light.png" alt="" height="24">
          </span>
        </a>
        <a href="{{ route('dashboard') }}" class="logo logo-dark">
          <span class="logo-sm">
            <img src="/images/logo-sm.png" alt="" height="22">
          </span>
          <span class="logo-lg">
            <img src="/images/logo-dark.png" alt="" height="24">
          </span>
        </a>
      </div>

      <ul id="side-menu">
        <li class="menu-title">Main</li>
        <li>
          <a href="{{ route('dashboard') }}">
            <i data-feather="home"></i>
            <span> Dashboard </span>
          </a>
        </li>

        <li class="menu-title mt-2">User Management</li>
        <li>
          <a href="{{ route('users.index') }}">
            <i data-feather="users"></i>
            <span> Users </span>
          </a>
        </li>
        <li>
          <a href="{{ route('roles.index') }}">
            <i data-feather="shield"></i>
            <span> Roles </span>
          </a>
        </li>

        <li class="menu-title mt-2">Docs (Original Menu)</li>
        <li>
          <a href="{{ route('docs.dashboard') }}" target="_blank" rel="noopener noreferrer">
            <i data-feather="book"></i>
            <span> Original Dashboard </span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>
<!-- Left Sidebar End (Clean) -->
