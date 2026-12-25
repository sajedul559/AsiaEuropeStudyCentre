<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">{{__("Dashboard")}}</li>
                <li>
                    <a href="{{ route('dashboard') }}" class="waves-effect {{ Route::is('dashboard') ? 'active' : '' }}">
                        <i class="ti-dashboard"></i>
                        <span>{{__('Dashboard')}}</span>
                    </a>
                </li>

                <li class="menu-title">{{__("Main")}}</li>
                @canany(['User','Role'])
                <li class="{{ isActiveRoute(['roles', 'users']) }}">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa fa-user-tie"></i>
                        <span>{{__('Administration')}}</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="{{ isActiveRoute('roles') }}">
                            <a href="{{ route('roles.index') }}">{{ __('Roles') }}</a>
                        </li>
                        <li class="{{ isActiveRoute('users') }}">
                            <a href="{{ route('users.index') }}">{{ __('Users') }}</a>
                        </li>
                    </ul>
                </li>
                @endcanany

                @canany(['Page','Page List'])
                <li class="{{ isActiveRoute(['roles', 'users']) }}">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ti-list"></i>
                        <span>{{__('Pages') }}</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="{{ isActiveRoute('admin.pages.create') }}">
                            <a href="{{ route('admin.pages.create') }}">{{ __('Create') }}</a>
                        </li>
                        <li class="{{ isActiveRoute('admin.pages.index') }}">
                            <a href="{{ route('admin.pages.index') }}">{{ __('Page List') }}</a>
                        </li>
                    </ul>
                </li>
                @endcanany

                @canany(['List Menu Item','List Menu'])
                <li class="{{ isActiveRoute(['menu-items','menus']) }}">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa fa-folder-open"></i>
                        <span>{{__('Menu')}}</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li class="{{ isActiveRoute('menus') }}">
                            <a href="{{ route('admin.add-menu-items',['slug'=>'primary']) }}">{{ __('Menus') }}</a>
                        </li>
                        <li class="{{ isActiveRoute('menu-items') }}">
                            <a href="{{ route('admin.menu-items.index') }}">{{ __('Menu Items') }}</a>
                        </li>
                    </ul>
                </li>
                @endcanany
                @can('List Footer Content')

                <li>
                    <a href="{{ route('admin.footer-contents.index') }}" class="waves-effect {{ Route::is('admin.footer-contents.index') ? 'active' : '' }}">
                        <i class="ti-settings"></i>
                        <span>{{__('Footer Content')}}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.footer-labels.index') }}" class="waves-effect {{ Route::is('admin.footer-labels.index') ? 'active' : '' }}">
                        <i class="ti-tag"></i>
                        <span>{{ __('Footer Label') }}</span>
                    </a>
                </li>
                @endcan
                @can('Review')
                    <li>
                        <a href="{{ route('admin.reviews.index') }}"
                           class="waves-effect {{ Route::is('admin.reviews.index') ? 'active' : '' }}">
                            <i class="ti-star"></i>
                            <span>{{ __('Reviews') }}</span>
                        </a>
                    </li>
                @endcan

                @can('Newsletter')
                    <li>
                        <a href="{{ route('admin.newsletter.index') }}"
                           class="waves-effect {{ Route::is('admin.newsletter.index') ? 'active' : '' }}">
                            <i class="ti-themify-favicon"></i>
                            <span>{{ __('Newsletter') }}</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.newsletter.contact-messages') }}"
                        class="waves-effect {{ Route::is('admin.newsletter.contact-messages') ? 'active' : '' }}">
                            <i class="ti-email"></i>
                            <span>{{ __('Contact Messages') }}</span>
                        </a>
                    </li>


                @endcan

                @can('Settings')
                <li class="menu-title">{{ __('Settings') }}</li>
                <li>
                    <a href="{{ route('settings.index') }}" class="waves-effect {{ Route::is('settings.index') ? 'active' : '' }}">
                        <i class="ti-settings"></i>
                        <span>{{__('Settings')}}</span>
                    </a>
                </li>
                @endcan


{{--                <li>--}}
{{--                    <a href="pages-starter.html" class="waves-effect">--}}
{{--                        <i class="ti-home"></i><span class="badge rounded-pill bg-primary float-end">2</span>--}}
{{--                        <span>Starter Pages</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li>--}}
{{--                    <a href="layouts-horizontal.html" class="waves-effect">--}}
{{--                        <i class="ti-layout"></i>--}}
{{--                        <span>Horizontal</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li class="menu-title">Pages</li>--}}
{{--                <li>--}}
{{--                    <a href="javascript: void(0);" class="has-arrow waves-effect">--}}
{{--                        <i class="ti-archive"></i>--}}
{{--                        <span> Authentication </span>--}}
{{--                    </a>--}}
{{--                    <ul class="sub-menu" aria-expanded="false">--}}
{{--                        <li><a href="pages-login.html">Login 1</a></li>--}}
{{--                        <li><a href="pages-login-2.html">Login 2</a></li>--}}
{{--                        <li><a href="pages-register.html">Register 1</a></li>--}}
{{--                        <li><a href="pages-register-2.html">Register 2</a></li>--}}
{{--                        <li><a href="pages-recoverpw.html">Recover Password 1</a></li>--}}
{{--                        <li><a href="pages-recoverpw-2.html">Recover Password 2</a></li>--}}
{{--                        <li><a href="pages-lock-screen.html">Lock Screen 1</a></li>--}}
{{--                        <li><a href="pages-lock-screen-2.html">Lock Screen 2</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li>--}}
{{--                    <a href="javascript: void(0);" class="has-arrow waves-effect">--}}
{{--                        <i class="ti-more"></i>--}}
{{--                        <span>Multi Level</span>--}}
{{--                    </a>--}}
{{--                    <ul class="sub-menu" aria-expanded="true">--}}
{{--                        <li><a href="javascript: void(0);">Level 1.1</a></li>--}}
{{--                        <li><a href="javascript: void(0);" class="has-arrow">Level 1.2</a>--}}
{{--                            <ul class="sub-menu" aria-expanded="true">--}}
{{--                                <li><a href="javascript: void(0);">Level 2.1</a></li>--}}
{{--                                <li><a href="javascript: void(0);">Level 2.2</a></li>--}}
{{--                            </ul>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </li>--}}

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
