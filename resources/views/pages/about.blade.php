@extends('layouts.app')

@section('title', 'About Us – NexusTech Solutions')

@section('content')

{{-- ============================================ --}}
{{-- PAGE HEADER                             --}}
{{-- ============================================ --}}
<section class="relative pt-28 pb-16 lg:pt-36 lg:pb-20 bg-surface-950 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920&q=80"
             alt="About us"
             class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 hero-overlay"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-brand-400 font-semibold text-sm uppercase tracking-wider">About Us</span>
        <h1 class="text-4xl lg:text-5xl font-bold text-white mt-3 mb-4">Our Story</h1>
        <p class="text-surface-300 text-lg max-w-2xl mx-auto">
            How a small team of engineers grew into a trusted technology partner for businesses worldwide.
        </p>
    </div>
</section>

{{-- ============================================ --}}
{{-- COMPANY HISTORY                         --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="fade-in">
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our History</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-surface-900 mt-3 mb-6">
                    From a Garage to Global Impact
                </h2>
                <div class="space-y-4 text-surface-600 leading-relaxed">
                    <p>
                        NexusTech Solutions was founded in 2018 by three software engineers who met at a hackathon
                        in San Francisco. Frustrated by the lack of accessible, high-quality development services
                        for small and mid-sized businesses, they decided to build their own company.
                    </p>
                    <p>
                        What started as a small operation in a shared workspace quickly grew. By 2020, we had
                        delivered 30+ projects and expanded to a team of 15. The pandemic accelerated our growth
                        as businesses rushed to digitize — and we were there to help.
                    </p>
                    <p>
                        Today, we are a 50+ person team with offices in San Francisco, New York, and Manila,
                        serving clients ranging from funded startups to Fortune 500 companies. Despite our growth,
                        we remain committed to the same principles: technical excellence, transparent communication,
                        and genuine partnership.
                    </p>
                </div>

                {{-- Timeline --}}
                <div class="mt-8 space-y-4">
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-brand-600"></div>
                            <div class="w-0.5 h-12 bg-surface-200"></div>
                        </div>
                        <div>
                            <p class="font-semibold text-surface-900">2018</p>
                            <p class="text-sm text-surface-500">Founded in San Francisco with 3 engineers</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-brand-600"></div>
                            <div class="w-0.5 h-12 bg-surface-200"></div>
                        </div>
                        <div>
                            <p class="font-semibold text-surface-900">2020</p>
                            <p class="text-sm text-surface-500">Grew to 15 team members, opened NYC office</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-brand-600"></div>
                            <div class="w-0.5 h-12 bg-surface-200"></div>
                        </div>
                        <div>
                            <p class="font-semibold text-surface-900">2023</p>
                            <p class="text-sm text-surface-500">50+ team members, 150+ projects delivered</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-brand-600"></div>
                            <div></div>
                        </div>
                        <div>
                            <p class="font-semibold text-surface-900">2025</p>
                            <p class="text-sm text-surface-500">Expanded to Asia-Pacific, 200+ projects milestone</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="fade-in relative">
                <div class="rounded-2xl overflow-hidden shadow-xl">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&q=80"
                         alt="Our team at work"
                         class="w-full h-[500px] object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- MISSION, VISION, VALUES                  --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-surface-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Mission --}}
            <div class="fade-in bg-white rounded-xl p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-brand-100 flex items-center justify-center mb-5">
                    <i class="fas fa-bullseye text-brand-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-surface-900 mb-3">Our Mission</h3>
                <p class="text-surface-600 leading-relaxed">
                    To democratize access to high-quality software development by providing
                    enterprise-grade technology solutions at prices that make sense for growing businesses.
                </p>
            </div>

            {{-- Vision --}}
            <div class="fade-in bg-white rounded-xl p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center mb-5">
                    <i class="fas fa-eye text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-surface-900 mb-3">Our Vision</h3>
                <p class="text-surface-600 leading-relaxed">
                    A world where every business — regardless of size or budget — has access to
                the technology, talent, and tools needed to compete in the digital age.
                </p>
            </div>

            {{-- Core Values --}}
            <div class="fade-in bg-white rounded-xl p-8 border border-surface-200">
                <div class="w-14 h-14 rounded-xl bg-amber-100 flex items-center justify-center mb-5">
                    <i class="fas fa-star text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-surface-900 mb-3">Core Values</h3>
                <ul class="space-y-2 text-surface-600">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-brand-600 mt-1 text-sm"></i>
                        <span><strong>Excellence</strong> — We ship code we're proud of.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-brand-600 mt-1 text-sm"></i>
                        <span><strong>Transparency</strong> — No black boxes, no surprises.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-brand-600 mt-1 text-sm"></i>
                        <span><strong>Empathy</strong> — We build for real humans.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-brand-600 mt-1 text-sm"></i>
                        <span><strong>Growth</strong> — We're lifelong learners.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-brand-600 mt-1 text-sm"></i>
                        <span><strong>Impact</strong> — Code that makes a difference.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- TEAM SECTION                            --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 fade-in">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Team</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-surface-900 mt-3 mb-4">
                Meet the People Behind the Code
            </h2>
            <p class="text-surface-600 leading-relaxed">
                A diverse team of engineers, designers, and strategists united by a passion for building great products.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Team Member 1 --}}
            <div class="team-card group text-center">
                <div class="rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80"
                         alt="Alex Chen"
                         class="w-full h-64 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                </div>
                <h3 class="text-lg font-bold text-surface-900">Alex Chen</h3>
                <p class="text-brand-600 text-sm font-medium">CEO & Co-Founder</p>
                <p class="text-surface-500 text-xs mt-1">Former Google, Stanford CS</p>
            </div>

            {{-- Team Member 2 --}}
            <div class="team-card group text-center">
                <div class="rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&q=80"
                         alt="Sarah Kim"
                         class="w-full h-64 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                </div>
                <h3 class="text-lg font-bold text-surface-900">Sarah Kim</h3>
                <p class="text-brand-600 text-sm font-medium">CTO & Co-Founder</p>
                <p class="text-surface-500 text-xs mt-1">Ex-Amazon, MIT CS</p>
            </div>

            {{-- Team Member 3 --}}
            <div class="team-card group text-center">
                <div class="rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&q=80"
                         alt="Marcus Rivera"
                         class="w-full h-64 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                </div>
                <h3 class="text-lg font-bold text-surface-900">Marcus Rivera</h3>
                <p class="text-brand-600 text-sm font-medium">VP of Engineering</p>
                <p class="text-surface-500 text-xs mt-1">Ex-Meta, UC Berkeley</p>
            </div>

            {{-- Team Member 4 --}}
            <div class="team-card group text-center">
                <div class="rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80"
                         alt="Emily Nakamura"
                         class="w-full h-64 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                </div>
                <h3 class="text-lg font-bold text-surface-900">Emily Nakamura</h3>
                <p class="text-brand-600 text-sm font-medium">Head of Design</p>
                <p class="text-surface-500 text-xs mt-1">Ex-Apple, RISD</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- CTA SECTION                             --}}
{{-- ============================================ --}}
<section class="py-16 bg-brand-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl lg:text-3xl font-bold text-white mb-4">
            Want to Be Part of Our Story?
        </h2>
        <p class="text-brand-100 text-lg mb-8">
            We're always looking for talented people who love building great software.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}"
               class="px-8 py-3.5 bg-white text-brand-600 font-semibold rounded-xl hover:bg-brand-50 transition-all duration-200">
                <i class="fas fa-briefcase mr-2"></i>
                View Open Positions
            </a>
            <a href="{{ route('contact') }}"
               class="px-8 py-3.5 bg-brand-700 text-white font-semibold rounded-xl hover:bg-brand-800 transition-all duration-200">
                <i class="fas fa-handshake mr-2"></i>
                Partner With Us
            </a>
        </div>
    </div>
</section>

@endsection