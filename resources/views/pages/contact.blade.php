@extends('layouts.app')

@section('title', 'Contact Us – NexusTech Solutions')

@section('content')

{{-- ============================================ --}}
{{-- PAGE HEADER                             --}}
{{-- ============================================ --}}
<section class="relative pt-28 pb-16 lg:pt-36 lg:pb-20 bg-surface-950 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1920&q=80"
             alt="Contact us"
             class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 hero-overlay"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-brand-400 font-semibold text-sm uppercase tracking-wider">Get in Touch</span>
        <h1 class="text-4xl lg:text-5xl font-bold text-white mt-3 mb-4">Contact Us</h1>
        <p class="text-surface-300 text-lg max-w-2xl mx-auto">
            Have a project in mind? We'd love to hear from you. Send us a message and we'll
            get back to you within 24 hours.
        </p>
    </div>
</section>

{{-- ============================================ --}}
{{-- CONTACT FORM + INFO                     --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12 lg:gap-16">

            {{-- Contact Form (Left) --}}
            <div class="lg:col-span-3 fade-in">
                <h2 class="text-2xl font-bold text-surface-900 mb-2">Send Us a Message</h2>
                <p class="text-surface-500 mb-8">Fill out the form below and our team will get back to you shortly.</p>

                <form action="#" method="POST" class="space-y-6">
                    @csrf

                    {{-- Name + Email row --}}
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-surface-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 rounded-lg border border-surface-300 bg-white text-surface-900 placeholder-surface-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all duration-200 outline-none"
                                   placeholder="John Doe">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-surface-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 rounded-lg border border-surface-300 bg-white text-surface-900 placeholder-surface-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all duration-200 outline-none"
                                   placeholder="john@example.com">
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label for="subject" class="block text-sm font-medium text-surface-700 mb-2">Subject <span class="text-red-500">*</span></label>
                        <select id="subject" name="subject" required
                                class="w-full px-4 py-3 rounded-lg border border-surface-300 bg-white text-surface-900 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all duration-200 outline-none">
                            <option value="" disabled selected>Select a subject</option>
                            <option value="web-development">Web Development</option>
                            <option value="mobile-development">Mobile Development</option>
                            <option value="ui-ux-design">UI/UX Design</option>
                            <option value="cloud-solutions">Cloud Solutions</option>
                            <option value="cybersecurity">Cybersecurity</option>
                            <option value="it-consulting">IT Consulting</option>
                            <option value="general">General Inquiry</option>
                        </select>
                    </div>

                    {{-- Budget --}}
                    <div>
                        <label for="budget" class="block text-sm font-medium text-surface-700 mb-2">Budget Range</label>
                        <select id="budget" name="budget"
                                class="w-full px-4 py-3 rounded-lg border border-surface-300 bg-white text-surface-900 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all duration-200 outline-none">
                            <option value="" disabled selected>Select a budget range</option>
                            <option value="under-5k">Under $5,000</option>
                            <option value="5k-15k">$5,000 – $15,000</option>
                            <option value="15k-50k">$15,000 – $50,000</option>
                            <option value="50k-plus">$50,000+</option>
                            <option value="not-sure">Not sure yet</option>
                        </select>
                    </div>

                    {{-- Message --}}
                    <div>
                        <label for="message" class="block text-sm font-medium text-surface-700 mb-2">Message <span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="6" required
                                  class="w-full px-4 py-3 rounded-lg border border-surface-300 bg-white text-surface-900 placeholder-surface-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all duration-200 outline-none resize-vertical"
                                  placeholder="Tell us about your project, goals, timeline, and any specific requirements..."></textarea>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-brand-600/25 hover:shadow-xl">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Message
                    </button>
                </form>
            </div>

            {{-- Contact Info (Right) --}}
            <div class="lg:col-span-2 fade-in">
                <h2 class="text-2xl font-bold text-surface-900 mb-2">Contact Information</h2>
                <p class="text-surface-500 mb-8">Here are the ways you can reach us directly.</p>

                <div class="space-y-6">
                    {{-- Address --}}
                    <div class="flex gap-4 p-5 rounded-xl bg-surface-50 border border-surface-200">
                        <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-map-marker-alt text-brand-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-surface-900 mb-1">Our Office</h3>
                            <p class="text-surface-600 text-sm leading-relaxed">
                                123 Innovation Drive, Suite 400<br>
                                San Francisco, CA 94105<br>
                                United States
                            </p>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex gap-4 p-5 rounded-xl bg-surface-50 border border-surface-200">
                        <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-envelope text-brand-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-surface-900 mb-1">Email</h3>
                            <p class="text-surface-600 text-sm">
                                <a href="mailto:hello@nexustech.com" class="hover:text-brand-600 transition-colors">hello@nexustech.com</a><br>
                                <a href="mailto:support@nexustech.com" class="hover:text-brand-600 transition-colors">support@nexustech.com</a>
                            </p>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="flex gap-4 p-5 rounded-xl bg-surface-50 border border-surface-200">
                        <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-phone text-brand-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-surface-900 mb-1">Phone</h3>
                            <p class="text-surface-600 text-sm">
                                <a href="tel:+15551234567" class="hover:text-brand-600 transition-colors">+1 (555) 123-4567</a><br>
                                <span class="text-surface-400">Mon–Fri, 9:00 AM – 6:00 PM PST</span>
                            </p>
                        </div>
                    </div>

                    {{-- Social Media --}}
                    <div class="flex gap-4 p-5 rounded-xl bg-surface-50 border border-surface-200">
                        <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-share-alt text-brand-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-surface-900 mb-3">Follow Us</h3>
                            <div class="flex gap-3">
                                <a href="#" class="w-10 h-10 rounded-full bg-surface-200 flex items-center justify-center text-surface-600 hover:bg-brand-600 hover:text-white transition-all duration-200">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-surface-200 flex items-center justify-center text-surface-600 hover:bg-brand-600 hover:text-white transition-all duration-200">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-surface-200 flex items-center justify-center text-surface-600 hover:bg-brand-600 hover:text-white transition-all duration-200">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-surface-200 flex items-center justify-center text-surface-600 hover:bg-brand-600 hover:text-white transition-all duration-200">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-surface-200 flex items-center justify-center text-surface-600 hover:bg-brand-600 hover:text-white transition-all duration-200">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- MAP SECTION (Embedded Google Map)        --}}
{{-- ============================================ --}}
<section class="bg-surface-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="fade-in text-center mb-8">
            <h2 class="text-2xl font-bold text-surface-900 mb-2">Find Us Here</h2>
            <p class="text-surface-500">We're located in the heart of San Francisco's Innovation District.</p>
        </div>
        <div class="fade-in rounded-xl overflow-hidden shadow-lg border border-surface-200">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.019796254582!2d-122.39841718468145!3d37.79097917975609!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085805c7c3e7f5b%3A0x6b4b7c0f5c5e5f5!2s123%20Innovation%20Dr%2C%20San%20Francisco%2C%20CA%2094105!5e0!3m2!1sen!2sus!4v1"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FAQ SECTION                              --}}
{{-- ============================================ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 fade-in">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">FAQ</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-surface-900 mt-3 mb-4">
                Frequently Asked Questions
            </h2>
        </div>

        <div class="space-y-4 fade-in">
            {{-- Q1 --}}
            <details class="group bg-surface-50 rounded-xl border border-surface-200 open:border-brand-200 open:bg-brand-50/30 transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none">
                    <span class="font-semibold text-surface-900">What happens after I submit a contact form?</span>
                    <i class="fas fa-chevron-down text-surface-400 group-open:rotate-180 transition-transform duration-200"></i>
                </summary>
                <div class="px-5 pb-5 text-surface-600 text-sm leading-relaxed">
                    We review your message within 24 hours and assign a project manager to reach out.
                    We'll schedule a no-obligation discovery call to learn more about your project
                    and discuss how we can help.
                </div>
            </details>

            {{-- Q2 --}}
            <details class="group bg-surface-50 rounded-xl border border-surface-200 open:border-brand-200 open:bg-brand-50/30 transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none">
                    <span class="font-semibold text-surface-900">How much does a typical project cost?</span>
                    <i class="fas fa-chevron-down text-surface-400 group-open:rotate-180 transition-transform duration-200"></i>
                </summary>
                <div class="px-5 pb-5 text-surface-600 text-sm leading-relaxed">
                    Every project is unique. After our discovery call, we provide a detailed proposal
                    with a fixed price or estimated range. Our projects typically start at $5,000 and
                    scale based on complexity and scope.
                </div>
            </details>

            {{-- Q3 --}}
            <details class="group bg-surface-50 rounded-xl border border-surface-200 open:border-brand-200 open:bg-brand-50/30 transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none">
                    <span class="font-semibold text-surface-900">How long does it take to build a website?</span>
                    <i class="fas fa-chevron-down text-surface-400 group-open:rotate-180 transition-transform duration-200"></i>
                </summary>
                <div class="px-5 pb-5 text-surface-600 text-sm leading-relaxed">
                    A standard company profile website takes 2–4 weeks. More complex web applications
                    can take 2–6 months depending on features. We'll give you a realistic timeline
                    during the proposal phase.
                </div>
            </details>

            {{-- Q4 --}}
            <details class="group bg-surface-50 rounded-xl border border-surface-200 open:border-brand-200 open:bg-brand-50/30 transition-all duration-200">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none">
                    <span class="font-semibold text-surface-900">Do you offer post-launch support?</span>
                    <i class="fas fa-chevron-down text-surface-400 group-open:rotate-180 transition-transform duration-200"></i>
                </summary>
                <div class="px-5 pb-5 text-surface-600 text-sm leading-relaxed">
                    Absolutely. We offer maintenance and support packages tailored to your needs —
                    from bug fixes and security updates to content changes and feature additions.
                </div>
            </details>
        </div>
    </div>
</section>

@endsection