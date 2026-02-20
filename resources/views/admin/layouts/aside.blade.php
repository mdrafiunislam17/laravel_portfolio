<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <li>
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
            <div class="sidebar-brand-icon rotate-n-15">
                {{-- <img src="{{ asset("storage/uploads/" . $settings["SETTING_SITE_LOGO"]) }}" class="w-75" alt=""> --}}
            </div>
            <h6 class="sidebar-brand-text mx-3 mt-2 font-weight-bold" title="Portfolio">Portfolio</h6>
        </a>
    </li>

    <!-- Nav Item - Dashboard -->
    {{-- <li class="nav-item {{ request()->routeIs("admin.dashboard.index") ? "active" : "" }}">
        <a class="nav-link" href="{{ route("admin.dashboard.index") }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li> --}}

      <li class="nav-item ">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item {{
    request()->routeIs("admin.resumes.index") ||
    request()->routeIs("admin.resumes.create") ||
    request()->routeIs("admin.resumes.show") ||
    request()->routeIs("admin.resumes.edit")
    ? "active" : "" }}">
        <a class="nav-link" href="{{ route("admin.resumes.index") }}">
            <i class="fas fa-fw fa-file"></i>
            <span>Resumes</span>
        </a>
    </li>

    <li class="nav-item {{
    request()->routeIs("admin.services.index") ||
    request()->routeIs("admin.services.create") ||
    request()->routeIs("admin.services.show") ||
    request()->routeIs("admin.services.edit")
    ? "active" : "" }}">
        <a class="nav-link" href="{{ route("admin.services.index") }}">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Services</span>
        </a>
    </li>

    <li class="nav-item {{
    request()->routeIs("admin.projects.index") ||
    request()->routeIs("admin.projects.create") ||
    request()->routeIs("admin.projects.show") ||
    request()->routeIs("admin.projects.edit")
    ? "active" : "" }}">
        <a class="nav-link" href="{{ route("admin.projects.index") }}">
            <i class="fas fa-fw fa-briefcase"></i>
            <span>Projects</span>
        </a>
    </li>


    <li class="nav-item {{
    request()->routeIs("admin.contacts.index") ||
    request()->routeIs("admin.contacts.create") ||
    request()->routeIs("admin.contacts.show") ||
    request()->routeIs("admin.contacts.edit")
    ? "active" : "" }}">
        <a class="nav-link" href="{{ route("admin.contacts.index") }}">
            <i class="fas fa-fw fa-envelope"></i>
            <span>Contacts</span>
        </a>
    </li>

    <li class="nav-item {{
    request()->routeIs("admin.blogs.index") ||
    request()->routeIs("admin.blogs.create") ||
    request()->routeIs("admin.blogs.show") ||
    request()->routeIs("admin.blogs.edit")
    ? "active" : "" }}">
        <a class="nav-link" href="{{ route("admin.blogs.index") }}">
            <i class="fas fa-fw fa-blog"></i>
            <span>Blogs</span>
        </a>
    </li>


</ul>
