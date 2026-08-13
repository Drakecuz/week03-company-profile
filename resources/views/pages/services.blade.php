@extends('layouts.app')

@section('title', 'Services – NexusTech Solutions')

@section('content')

{{-- ============================================ --}}
{{-- PAGE HEADER                             --}}
{{-- ============================================ --}}
<section class="relative pt-28 pb-16 lg:pt-36 lg:pb-20 bg-surface-950 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=1920&q=80"
             alt="Our services"
             class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 hero-overlay"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-brand-400 font-semibold text-sm uppercase tracking-wider">What We Do</span>
        <h1 class="text-4xl lg:text-5xl font-bold text-white mt-3 mb-4">Our Services</h1>
        <p class="text-surface-300 text-lg max-w-2xl mx-auto">
            End-to-end digital solutions tailored to your business needs. From strategy to execution,
            we deliver results that matter.
        </p>
    </div>
</section>

{{-- ============================================ --}}
{{-- SERVICES GRID                           --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-10">

            {{-- SERVICE 1: Web Development --}}
            <div class="fade-in group bg-white rounded-xl border border-surface-200 overflow-hidden hover:border-brand-200 transition-all duration-300">
                <div class="p-8 lg:p-10">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-code text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-surface-900 mb-2">Web Development</h3>
                            <p class="text-surface-600 leading-relaxed mb-4">
                                Full-stack web applications built with modern frameworks like Laravel, React, Next.js, and Vue.js.
                                We build responsive, performant, and accessible web experiences that scales with your business.
                            </p>
                            <ul class="space-y-2 text-sm text-surface-600">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-blue-600"></i>
                                    Custom web applications & SaaS platforms
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-blue-600"></i>
                                    E-commerce & marketplace solutions
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-blue-600"></i>
                                    API development & third-party integrations
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-blue-600"></i>
                                    Performance optimization & SEO
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SERVICE 2: Mobile Development --}}
            <div class="fade-in group bg-white rounded-xl border border-surface-200 overflow-hidden hover:border-green-200 transition-all duration-300">
                <div class="p-8 lg:p-10">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-mobile-alt text-green-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-surface-900 mb-2">Mobile Development</h3>
                            <p class="text-surface-600 leading-relaxed mb-4">
                                Native iOS and Android apps, plus cross-platform solutions using React Native and Flutter.
                                We build apps that users love to use.
                            </p>
                            <ul class="space-y-2 text-sm text-surface-600">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                    Native iOS (Swift) & Android (Kotlin)
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                    Cross-platform (React Native, Flutter)
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                    App Store & Play Store deployment
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                    Push notifications & real-time features
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SERVICE 3: UI/UX Design --}}
            <div class="fade-in group bg-white rounded-xl border border-surface-200 overflow-hidden hover:border-purple-200 transition-all duration-300">
                <div class="p-8 lg:p-10">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-paint-brush text-purple-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-surface-900 mb-2">UI/UX Design</h3>
                            <p class="text-surface-600 leading-relaxed mb-4">
                                Human-centered design that turns complex problems into intuitive, beautiful interfaces.
                                We validate every design decision with real user research.
                            </p>
                            <ul class="space-y-2 text-sm text-surface-600">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-purple-600"></i>
                                    User research & usability testing
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-purple-600"></i>
                                    Wireframes, prototypes & design systems
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-purple-600"></i>
                                    Responsive web & mobile designs
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-purple-600"></i>
                                    Brand identity & visual design
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SERVICE 4: Cloud Solutions --}}
            <div class="fade-in group bg-white rounded-xl border border-surface-200 overflow-hidden hover:border-cyan-200 transition-all duration-300">
                <div class="p-8 lg:p-10">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-cyan-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-cloud text-cyan-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-surface-900 mb-2">Cloud Solutions</h3>
                            <p class="text-surface-600 leading-relaxed mb-4">
                                Scalable cloud infrastructure on AWS, Azure, and GCP. We handle migration,
                                architecture, DevOps, and ongoing managed services.
                            </p>
                            <ul class="space-y-2 text-sm text-surface-600">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-cyan-600"></i>
                                    Cloud migration strategy & execution
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-cyan-600"></i>
                                    Kubernetes & container orchestration
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-cyan-600"></i>
                                    CI/CD pipelines & DevOps automation
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-cyan-600"></i>
                                    Cost optimization & monitoring
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SERVICE 5: Cybersecurity --}}
            <div class="fade-in group bg-white rounded-xl border border-surface-200 overflow-hidden hover:border-red-200 transition-all duration-300">
                <div class="p-8 lg:p-10">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-shield-alt text-red-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-surface-900 mb-2">Cybersecurity</h3>
                            <p class="text-surface-600 leading-relaxed mb-4">
                                Protect your digital assets with comprehensive security assessments,
                                real-time monitoring, and incident response planning.
                            </p>
                            <ul class="space-y-2 text-sm text-surface-600">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-red-600"></i>
                                    Penetration testing & vulnerability assessments
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-red-600"></i>
                                    SOC 2, HIPAA, GDPR compliance readiness
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-red-600"></i>
                                    Security architecture review
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-red-600"></i>
                                    Employee security training & awareness
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SERVICE 6: IT Consulting --}}
            <div class="fade-in group bg-white rounded-xl border border-surface-200 overflow-hidden hover:border-amber-200 transition-all duration-300">
                <div class="p-8 lg:p-10">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-amber-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-amber-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-surface-900 mb-2">IT Consulting</h3>
                            <p class="text-surface-600 leading-relaxed mb-4">
                                Strategic technology advice from experienced architects and engineers.
                                We help you make the right technology decisions for your business.
                            </p>
                            <ul class="space-y-2 text-sm text-surface-600">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-amber-600"></i>
                                    Technology stack selection & architecture review
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-amber-600"></i>
                                    Digital transformation roadmap
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-amber-600"></i>
                                    Team augmentation & staff augmentation
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-amber-600"></i>
                                    Technical due diligence for investors
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- PROCESS / HOW WE WORK                    --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-surface-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 fade-in">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Process</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-surface-900 mt-3 mb-4">
                How We Deliver Results
            </h2>
            <p class="text-surface-600 leading-relaxed">
                A proven methodology that ensures every project is delivered on time, on budget, and exceeds expectations.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Step 1 --}}
            <div class="fade-in text-center">
                <div class="w-16 h-16 rounded-full bg-brand-600 text-white flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                <h3 class="text-lg font-bold text-surface-900 mb-2">Discovery</h3>
                <p class="text-surface-600 text-sm">We learn about your business, goals, and challenges. No assumptions, just listening.</p>
            </div>
            {{-- Step 2 --}}
            <div class="fade-in text-center">
                <div class="w-16 h-16 rounded-full bg-brand-600 text-white flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                <h3 class="text-lg font-bold text-surface-900 mb-2">Design</h3>
                <p class="text-surface-600 text-sm">We create wireframes, prototypes, and architecture plans. You review and approve every step.</p>
            </div>
            {{-- Step 3 --}}
            <div class="fade-in text-center">
                <div class="w-16 h-16 rounded-full bg-brand-600 text-white flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                <h3 class="text-lg font-bold text-surface-900 mb-2">Build</h3>
                <p class="text-surface-600 text-sm">We develop in iterative sprints. You see progress weekly, not just at the end.</p>
            </div>
            {{-- Step 4 --}}
            <div class="fade-in text-center">
                <div class="w-16 h-16 rounded-full bg-brand-600 text-white flex items-center justify-center mx-auto mb-4 text-2xl font-bold">4</div>
                <h3 class="text-lg font-bold text-surface-900 mb-2">Launch & Support</h3>
                <p class="text-surface-600 text-sm">We deploy, monitor, and provide ongoing support. Your success is our long-term commitment.</p>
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
            Not Sure Which Service You Need?
        </h2>
        <p class="text-brand-100 text-lg mb-8">
            That's okay. Tell us about your project and we'll recommend the best approach.
        </p>
        <a href="{{ route('contact') }}"
           class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-brand-600 font-semibold rounded-xl hover:bg-brand-50 transition-all duration-200">
            <i class="fas fa-comments"></i>
            Let's Talk About Your Project
        </a>
    </div>
</section>

@endsection