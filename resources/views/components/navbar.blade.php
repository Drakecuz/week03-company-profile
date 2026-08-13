{{-- Navigation Bar Component --}}
<nav class="fixed top-0 left-0 right-0 z-40 bg-white/80 backdrop-blur-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-9 h-9 rounded-lg bg-brand-600 flex items-center justify-center transition-transform group-hover:scale-105">
                    <i class="fas fa-brain text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-surface-900">
                    Nexus<span class="text-brand-600">Tech</span>
                </span>
            </a>

            {{-- Desktop Nav Links --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-brand-600' : 'text-surface-600 hover:text-brand-600' }}">
                    Home
                </a>
                <a href="{{ route('about') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('about') ? 'text-brand-600' : 'text-surface-600 hover:text-brand-600' }}">
                    About
                </a>
                <a href="{{ route('services') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('services') ? 'text-brand-600' : 'text-surface-600 hover:text-brand-600' }}">
                    Services
                </a>
                <a href="{{ route('contact') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->routeIs('contact') ? 'text-brand-600' : 'text-surface-600 hover:text-brand-600' }}">
                    Contact
                </a>
                <a href="{{ route('contact') }}"
                   class="ml-4 px-5 py-2.5 bg-brand-600 text-white text-sm font-semibold rounded-lg hover:bg-brand-700 transition-all duration-200 shadow-sm hover:shadow-md">
                    Get a Quote
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-surface-600 hover:bg-surface-100 transition-colors">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-surface-200">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}"
               class="block px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-brand-50 text-brand-600' : 'text-surface-600 hover:bg-surface-50' }}">
                Home
            </a>
            <a href="{{ route('about') }}"
               class="block px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('about') ? 'bg-brand-50 text-brand-600' : 'text-surface-600 hover:bg-surface-50' }}">
                About
            </a>
            <a href="{{ route('services') }}"
               class="block px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('services') ? 'bg-brand-50 text-brand-600' : 'text-surface-600 hover:bg-surface-50' }}">
                Services
            </a>
            <a href="{{ route('contact') }}"
               class="block px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('contact') ? 'bg-brand-50 text-brand-600' : 'text-surface-600 hover:bg-surface-50' }}">
                Contact
            </a>
            <a href="{{ route('contact') }}"
               class="block px-4 py-2.5 bg-brand-600 text-white text-sm font-semibold rounded-lg text-center">
                Get a Quote
            </a>
        </div>
    </div>
</nav>