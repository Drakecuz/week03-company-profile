{{-- Footer Component --}}
<footer class="bg-surface-900 text-surface-300">
    {{-- Main Footer Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

            {{-- Company Info --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-brand-600 flex items-center justify-center">
                        <i class="fas fa-brain text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white">
                        Nexus<span class="text-brand-400">Tech</span>
                    </span>
                </a>
                <p class="text-sm leading-relaxed text-surface-400 mb-4">
                    Empowering businesses with cutting-edge digital solutions. We build, we scale, we transform.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-9 h-9 rounded-full bg-surface-800 flex items-center justify-center text-surface-400 hover:bg-brand-600 hover:text-white transition-all duration-200">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-surface-800 flex items-center justify-center text-surface-400 hover:bg-brand-600 hover:text-white transition-all duration-200">
                        <i class="fab fa-twitter text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-surface-800 flex items-center justify-center text-surface-400 hover:bg-brand-600 hover:text-white transition-all duration-200">
                        <i class="fab fa-linkedin-in text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-surface-800 flex items-center justify-center text-surface-400 hover:bg-brand-600 hover:text-white transition-all duration-200">
                        <i class="fab fa-github text-sm"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Quick Links</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-sm hover:text-brand-400 transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-sm hover:text-brand-400 transition-colors">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm hover:text-brand-400 transition-colors">Services</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm hover:text-brand-400 transition-colors">Contact</a></li>
                </ul>
            </div>

            {{-- Services --}}
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Services</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('services') }}" class="text-sm hover:text-brand-400 transition-colors">Web Development</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm hover:text-brand-400 transition-colors">Mobile Apps</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm hover:text-brand-400 transition-colors">Cloud Solutions</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm hover:text-brand-400 transition-colors">Cybersecurity</a></li>
                </ul>
            </div>

            {{-- Contact Info --}}
            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Contact</h3>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3 text-sm">
                        <i class="fas fa-map-marker-alt mt-1 text-brand-400"></i>
                        <span>123 Innovation Drive, Suite 400<br>San Francisco, CA 94105</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <i class="fas fa-envelope text-brand-400"></i>
                        <a href="mailto:hello@nexustech.com" class="hover:text-brand-400 transition-colors">hello@nexustech.com</a>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <i class="fas fa-phone text-brand-400"></i>
                        <a href="tel:+15551234567" class="hover:text-brand-400 transition-colors">+1 (555) 123-4567</a>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <i class="fas fa-clock text-brand-400"></i>
                        <span>Mon–Fri: 9:00 AM – 6:00 PM</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-surface-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-sm text-surface-500">
                &copy; {{ date('Y') }} NexusTech Solutions. All rights reserved.
            </p>
            <div class="flex gap-6 text-sm text-surface-500">
                <a href="#" class="hover:text-surface-300 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-surface-300 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>