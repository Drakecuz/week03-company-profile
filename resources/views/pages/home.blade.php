@extends('layouts.app')

@section('title', 'NexusTech Solutions – Digital Transformation Partners')

@section('content')

{{-- ============================================ --}}
{{-- HERO SECTION                             --}}
{{-- ============================================ --}}
<section class="relative min-h-[90vh] flex items-center overflow-hidden bg-surface-950">
    {{-- Background image with overlay --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1920&q=80"
             alt="Digital transformation"
             class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 hero-overlay"></div>
    </div>

    {{-- Animated grid pattern --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.3) 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="max-w-3xl">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-600/20 border border-brand-500/30 text-brand-300 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-brand-400 animate-pulse"></span>
                Trusted by 200+ companies worldwide
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white leading-tight mb-6">
                We Build Digital
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-purple-400">Solutions</span>
                That Drive Growth
            </h1>

            <p class="text-lg sm:text-xl text-surface-300 leading-relaxed mb-8 max-w-2xl">
                From startups to enterprises, we craft custom web and mobile experiences that
                elevate brands, streamline operations, and deliver measurable results.
            </p>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('services') }}"
                   class="px-8 py-4 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl transition-all duration-200 text-center shadow-lg shadow-brand-600/25 cta-pulse">
                    Explore Our Services
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
                <a href="{{ route('contact') }}"
                   class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl transition-all duration-200 text-center border border-white/20 backdrop-blur-sm">
                    <i class="fas fa-phone mr-2"></i>
                    Schedule a Call
                </a>
            </div>

            {{-- Social proof --}}
            <div class="mt-12 flex items-center gap-4 text-surface-400 text-sm">
                <div class="flex -space-x-2">
                    <div class="w-8 h-8 rounded-full bg-brand-500 border-2 border-surface-950 flex items-center justify-center text-xs font-bold text-white">JD</div>
                    <div class="w-8 h-8 rounded-full bg-purple-500 border-2 border-surface-950 flex items-center justify-center text-xs font-bold text-white">AK</div>
                    <div class="w-8 h-8 rounded-full bg-teal-500 border-2 border-surface-950 flex items-center justify-center text-xs font-bold text-white">MR</div>
                    <div class="w-8 h-8 rounded-full bg-amber-500 border-2 border-surface-950 flex items-center justify-center text-xs font-bold text-white">+</div>
                </div>
                <span>Join <strong class="text-white">200+</strong> happy clients</span>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-surface-400 text-xs animate-bounce">
        <span>Scroll</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

{{-- ============================================ --}}
{{-- COMPANY INTRODUCTION                     --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            {{-- Left: Image --}}
            <div class="fade-in relative">
                <div class="relative rounded-2xl overflow-hidden shadow-xl">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80"
                         alt="Our team collaborating"
                         class="w-full h-[400px] object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-900/30 to-transparent"></div>
                </div>
                {{-- Floating stats card --}}
                <div class="absolute -bottom-6 -right-6 bg-white rounded-xl shadow-xl p-5 hidden lg:block">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-brand-100 flex items-center justify-center">
                            <i class="fas fa-calendar-check text-brand-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-surface-900">8+</p>
                            <p class="text-xs text-surface-500">Years in Business</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Content --}}
            <div class="fade-in">
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">About Us</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-surface-900 mt-3 mb-6">
                    We're More Than Just a Tech Company
                </h2>
                <p class="text-surface-600 leading-relaxed mb-6">
                    Founded in 2018, NexusTech Solutions started as a small team of three engineers
                    with a shared vision — to make enterprise-grade technology accessible to businesses
                    of all sizes. Today, we are a 50+ person team of developers, designers, and strategists
                    serving clients across North America, Europe, and Asia-Pacific.
                </p>
                <p class="text-surface-600 leading-relaxed mb-8">
                    We believe great software is built at the intersection of technical excellence and
                    human empathy. Every project we ship is backed by clean architecture, rigorous testing,
                    and a genuine commitment to our clients' success.
                </p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-lg bg-surface-50">
                        <p class="text-2xl font-bold text-brand-600">200+</p>
                        <p class="text-sm text-surface-500">Projects Delivered</p>
                    </div>
                    <div class="p-4 rounded-lg bg-surface-50">
                        <p class="text-2xl font-bold text-brand-600">50+</p>
                        <p class="text-sm text-surface-500">Team Members</p>
                    </div>
                    <div class="p-4 rounded-lg bg-surface-50">
                        <p class="text-2xl font-bold text-brand-600">98%</p>
                        <p class="text-sm text-surface-500">Client Satisfaction</p>
                    </div>
                    <div class="p-4 rounded-lg bg-surface-50">
                        <p class="text-2xl font-bold text-brand-600">12</p>
                        <p class="text-sm text-surface-500">Countries Served</p>
                    </div>
                </div>
                <a href="{{ route('about') }}"
                   class="inline-flex items-center gap-2 mt-8 text-brand-600 font-semibold hover:text-brand-700 transition-colors">
                    Learn more about our story
                    <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FEATURED SERVICES                        --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-surface-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section header --}}
        <div class="text-center max-w-2xl mx-auto mb-16 fade-in">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">What We Do</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-surface-900 mt-3 mb-4">
                Services That Make a Difference
            </h2>
            <p class="text-surface-600 leading-relaxed">
                From concept to launch, we provide end-to-end digital solutions that help
                businesses innovate, scale, and stay ahead of the curve.
            </p>
        </div>

        {{-- Service cards grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            {{-- Card 1: Web Development --}}
            <div class="service-card bg-white rounded-xl p-6 lg:p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center mb-5">
                    <i class="fas fa-code text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-surface-900 mb-3">Web Development</h3>
                <p class="text-surface-600 text-sm leading-relaxed">
                    Custom web applications built with modern frameworks. Responsive, fast, and scalable — from landing pages to complex SaaS platforms.
                </p>
            </div>

            {{-- Card 2: Mobile Development --}}
            <div class="service-card bg-white rounded-xl p-6 lg:p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center mb-5">
                    <i class="fas fa-mobile-alt text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-surface-900 mb-3">Mobile Development</h3>
                <p class="text-surface-600 text-sm leading-relaxed">
                    Native and cross-platform mobile apps for iOS and Android. We turn your ideas into polished, user-friendly mobile experiences.
                </p>
            </div>

            {{-- Card 3: UI/UX Design --}}
            <div class="service-card bg-white rounded-xl p-6 lg:p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center mb-5">
                    <i class="fas fa-paint-brush text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-surface-900 mb-3">UI/UX Design</h3>
                <p class="text-surface-600 text-sm leading-relaxed">
                    Human-centered design that drives engagement. Wireframes, prototypes, user research, and beautiful interfaces that users love.
                </p>
            </div>

            {{-- Card 4: Cloud Solutions --}}
            <div class="service-card bg-white rounded-xl p-6 lg:p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-cyan-100 flex items-center justify-center mb-5">
                    <i class="fas fa-cloud text-cyan-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-surface-900 mb-3">Cloud Solutions</h3>
                <p class="text-surface-600 text-sm leading-relaxed">
                    AWS, Azure, and GCP infrastructure. Migration, architecture, DevOps pipelines, and managed services for reliable cloud operations.
                </p>
            </div>

            {{-- Card 5: Cybersecurity --}}
            <div class="service-card bg-white rounded-xl p-6 lg:p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-red-100 flex items-center justify-center mb-5">
                    <i class="fas fa-shield-alt text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-surface-900 mb-3">Cybersecurity</h3>
                <p class="text-surface-600 text-sm leading-relaxed">
                    Security audits, penetration testing, compliance readiness, and real-time threat monitoring to keep your data safe.
                </p>
            </div>

            {{-- Card 6: IT Consulting --}}
            <div class="service-card bg-white rounded-xl p-6 lg:p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-amber-100 flex items-center justify-center mb-5">
                    <i class="fas fa-chart-line text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-surface-900 mb-3">IT Consulting</h3>
                <p class="text-surface-600 text-sm leading-relaxed">
                    Strategic technology advisory. Architecture reviews, digital transformation roadmaps, tech stack selection, and team augmentation.
                </p>
            </div>
        </div>

        <div class="text-center mt-10 fade-in">
            <a href="{{ route('services') }}"
               class="inline-flex items-center gap-2 text-brand-600 font-semibold hover:text-brand-700 transition-colors">
                View all services
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- CALL TO ACTION                          --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-surface-900 relative overflow-hidden">
    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.5) 1px, transparent 0); background-size: 30px 30px;"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="fade-in">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                Ready to Build Something Great?
            </h2>
            <p class="text-surface-400 text-lg max-w-2xl mx-auto mb-10">
                Let's talk about your project. No obligation, no pressure — just a conversation
                about how we can help you achieve your goals.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}"
                   class="px-8 py-4 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-brand-600/25">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Get in Touch
                </a>
                <a href="tel:+15551234567"
                   class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl transition-all duration-200 border border-white/20 backdrop-blur-sm">
                    <i class="fas fa-phone mr-2"></i>
                    +1 (555) 123-4567
                </a>
            </div>
        </div>
    </div>
</section>

@endsection