<x-layouts.base>
    {{-- Guest Pages --}}
    @if (in_array(request()->route()->getName(), ['static-sign-in','static-sign-up','login','password.forgot','reset-password']))
        {{-- Guest Navbar --}}
        <div class="container position-sticky z-index-sticky top-0">
            <div class="row">
                <div class="col-12">
                    <x-navbars.navs.guest />
                </div>
            </div>
        </div>

        {{-- Guest Content Area --}}
        @if (in_array(request()->route()->getName(), ['static-sign-in','login','password.forgot','reset-password']))
            <main class="main-content mt-0">
                <div class="page-header page-header-bg align-items-start min-vh-100">
                    <span class="mask bg-gradient opacity-0"></span>

                    {{-- Page Content --}}
                    @yield('content')

                    {{-- Guest Footer --}}
                    <x-footers.guest />
                </div>
            </main>
        @else
            @yield('content')
        @endif

    {{-- RTL Page --}}
    @elseif (request()->route()->getName() === 'rtl')
        @yield('content')

    {{-- Virtual Reality Page --}}
    @elseif (request()->route()->getName() === 'virtual-reality')
        <div class="virtual-reality">
            {{-- Auth Navbar --}}
            <x-navbars.navs.auth />
            <div class="border-radius-xl mx-2 mx-md-3 position-relative">
                {{-- Sidebar --}}
                <x-navbars.sidebar />
                <main class="main-content border-radius-lg h-100">
                    @yield('content')
                </main>
            </div>
            <x-footers.auth />
            <x-plugins />
        </div>

    {{-- All Other Authenticated Pages --}}
    @else
        {{-- Sidebar --}}
        <x-navbars.sidebar />

        <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
            {{-- Auth Navbar --}}
            <x-navbars.navs.auth />

            {{-- Page Content --}}
            @yield('content')

            {{-- Auth Footer --}}
            <x-footers.auth />
        </main>

        {{-- Plugins (scripts) --}}
        <x-plugins />
    @endif
</x-layouts.base>
