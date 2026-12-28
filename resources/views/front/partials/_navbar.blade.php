 <div class="container-fluid nav-bar p-0">
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
            <a href="{{ route('frontend.home') }}" class="navbar-brand p-0" aria-label="Asia Europe Study Centre home"><img
                    src="{{ getStorageImage(config('settings.small_site_logo')) }}" class="img-fluid" alt="Asia Europe Study Centre"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                aria-label="Toggle navigation"><span class="fa fa-bars"></span></button>
            <div class="collapse navbar-collapse" id="navbarCollapse">

                <div class="navbar-nav ms-auto py-0">

    <a href="{{ route('frontend.home') }}"
       class="nav-item nav-link {{ request()->routeIs('frontend.home') ? 'active' : '' }}">
        Home
    </a>

    <a href="{{ route('frontend.about') }}"
       class="nav-item nav-link {{ request()->routeIs('frontend.about') ? 'active' : '' }}">
        About
    </a>

    <a href="{{ route('frontend.service') }}"
       class="nav-item nav-link {{ request()->routeIs('frontend.service') ? 'active' : '' }}">
        Student Services
    </a>

    <div class="nav-item dropdown">
        <a href="#" class="nav-link {{ request()->routeIs('frontend.destinations', 'frontend.planning') ? 'active' : '' }}"
           data-bs-toggle="dropdown">
            <span class="dropdown-toggle">Explore</span>
        </a>

        <div class="dropdown-menu m-0">
            <a href="{{ route('frontend.destinations') }}"
               class="dropdown-item {{ request()->routeIs('frontend.destinations') ? 'active' : '' }}">
                Study in Malaysia
            </a>

            <a href="{{ route('frontend.planning') }}"
               class="dropdown-item {{ request()->routeIs('frontend.planning') ? 'active' : '' }}">
                Student Planning
            </a>
        </div>
    </div>

    <a href="{{ route('frontend.contact') }}"
       class="nav-item nav-link {{ request()->routeIs('frontend.contact') ? 'active' : '' }}">
        Contact
    </a>

</div>
                <a href="{{ route('frontend.contact') }}"
                    class="btn btn-primary border-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0">Talk to
                    an Advisor</a>
            </div>
        </nav>
    </div>
