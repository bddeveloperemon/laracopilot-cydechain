@extends('layouts.app')

@section('title', ($hero ? $hero->name . ' - ' . $hero->job_title : 'Portfolio'))

@section('content')

<!-- Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 overflow-hidden">
    <!-- Background Animation -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-black/40"></div>
        <!-- Animated Particles -->
        <div class="absolute inset-0">
            <div class="particle absolute w-2 h-2 bg-purple-400 rounded-full opacity-70 animate-pulse" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
            <div class="particle absolute w-1 h-1 bg-pink-400 rounded-full opacity-60 animate-pulse" style="top: 40%; left: 80%; animation-delay: 1s;"></div>
            <div class="particle absolute w-3 h-3 bg-blue-400 rounded-full opacity-50 animate-pulse" style="top: 60%; left: 20%; animation-delay: 2s;"></div>
            <div class="particle absolute w-2 h-2 bg-purple-300 rounded-full opacity-80 animate-pulse" style="top: 80%; left: 70%; animation-delay: 3s;"></div>
        </div>
    </div>

    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <!-- Professional Photo -->
        <div class="mb-8">
            <div class="w-40 h-40 mx-auto bg-gradient-to-r from-purple-500 to-pink-600 rounded-full p-2 shadow-2xl">
                <div class="w-full h-full bg-slate-200 rounded-full flex items-center justify-center overflow-hidden">
                    <svg class="w-24 h-24 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Name and Title -->
        @if($hero)
        <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-purple-200 to-pink-200">
            {{ $hero->name }}
        </h1>
        <h2 class="text-2xl md:text-3xl font-semibold mb-4 text-purple-200">
            {{ $hero->job_title }}
        </h2>
        <p class="text-xl md:text-2xl mb-8 text-purple-100 max-w-3xl mx-auto leading-relaxed">
            {{ $hero->description }}
        </p>
        @else
        <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-purple-200 to-pink-200">
            Welcome to My Portfolio
        </h1>
        <h2 class="text-2xl md:text-3xl font-semibold mb-4 text-purple-200">
            Developer & Designer
        </h2>
        <p class="text-xl md:text-2xl mb-8 text-purple-100 max-w-3xl mx-auto leading-relaxed">
            Crafting innovative digital experiences with modern technologies.
        </p>
        @endif

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
            @if($hero && $hero->primary_button_text)
            <a href="{{ $hero->primary_button_url ?: '#projects' }}" class="bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                {{ $hero->primary_button_text }}
            </a>
            @endif
            @if($hero && $hero->secondary_button_text)
            <a href="{{ $hero->secondary_button_url ?: '#contact' }}" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                {{ $hero->secondary_button_text }}
            </a>
            @endif
        </div>

        <!-- Quick Contact Info -->
        @if($contact)
        <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-8 text-purple-200">
            @if($contact->email)
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>{{ $contact->email }}</span>
            </div>
            @endif
            @if($contact->address)
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                <span>{{ $contact->address }}</span>
            </div>
            @endif
            @if($contact->phone)
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>{{ $contact->phone }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">About Me</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                A passionate developer with 8+ years of experience creating digital solutions that drive business growth and user engagement.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Content -->
            <div class="space-y-6">
                <div class="space-y-4">
                    <h3 class="text-2xl font-bold text-slate-800">Professional Experience</h3>
                    <p class="text-slate-600 leading-relaxed">
                        With over 8 years in the industry, I've had the privilege of working with startups, agencies, and Fortune 500 companies. 
                        My journey began with front-end development, but I've evolved into a full-stack developer who understands the entire product lifecycle.
                    </p>
                    <p class="text-slate-600 leading-relaxed">
                        I specialize in building scalable web applications, mobile-responsive designs, and user-centric interfaces that not only look great but perform exceptionally well.
                    </p>
                </div>

                <div class="space-y-4">
                    <h3 class="text-2xl font-bold text-slate-800">Preferred Projects & Industries</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-purple-50 rounded-lg p-4">
                            <h4 class="font-semibold text-purple-800 mb-2">SaaS Applications</h4>
                            <p class="text-purple-600 text-sm">Complex dashboards and user management systems</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-4">
                            <h4 class="font-semibold text-pink-800 mb-2">E-commerce</h4>
                            <p class="text-pink-600 text-sm">Custom shopping experiences and payment integrations</p>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h4 class="font-semibold text-blue-800 mb-2">Fintech</h4>
                            <p class="text-blue-600 text-sm">Secure financial applications and data visualization</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4">
                            <h4 class="font-semibold text-green-800 mb-2">Healthcare</h4>
                            <p class="text-green-600 text-sm">Patient management and telemedicine platforms</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-6 pt-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-purple-600 mb-2">150+</div>
                        <div class="text-slate-600 text-sm">Projects Completed</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-pink-600 mb-2">8+</div>
                        <div class="text-slate-600 text-sm">Years Experience</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">50+</div>
                        <div class="text-slate-600 text-sm">Happy Clients</div>
                    </div>
                </div>
            </div>

            <!-- Visual Elements -->
            <div class="space-y-6">
                <!-- Tech Stack Visualization -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8">
                    <h4 class="text-xl font-bold text-slate-800 mb-6">Core Technologies</h4>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-700">JavaScript/TypeScript</span>
                            <div class="w-32 bg-slate-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-700">React/Next.js</span>
                            <div class="w-32 bg-slate-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-700">Node.js/Laravel</span>
                            <div class="w-32 bg-slate-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-green-500 to-blue-500 h-2 rounded-full" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-700">UI/UX Design</span>
                            <div class="w-32 bg-slate-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-pink-500 to-red-500 h-2 rounded-full" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certifications/Awards -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-slate-100">
                    <h4 class="text-xl font-bold text-slate-800 mb-6">Recent Achievements</h4>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="font-semibold text-slate-800">AWS Certified Developer</h5>
                                <p class="text-slate-600 text-sm">Professional level certification - 2023</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="font-semibold text-slate-800">Top Rated Freelancer</h5>
                                <p class="text-slate-600 text-sm">Upwork & Fiverr Pro status</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">Featured Projects</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                A showcase of recent work that demonstrates my expertise across different technologies and industries.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Project 1 -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-purple-400 to-pink-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-300"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h2a2 2 0 002-2z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-3">E-Commerce Dashboard</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        A comprehensive admin dashboard for managing products, orders, and analytics. Built with React and Node.js with real-time updates.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">React</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">Node.js</span>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">MongoDB</span>
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-medium">Socket.io</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-medium text-sm flex items-center space-x-1">
                            <span>Live Demo</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-600 hover:text-slate-700 font-medium text-sm flex items-center space-x-1">
                            <span>GitHub</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-300"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-3">FinTech Mobile App</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        A secure mobile banking application with biometric authentication, real-time transactions, and advanced analytics dashboard.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">React Native</span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">Laravel</span>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium">Redis</span>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">AWS</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-medium text-sm flex items-center space-x-1">
                            <span>Case Study</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-600 hover:text-slate-700 font-medium text-sm">Private Repo</a>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-green-400 to-blue-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-300"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-3">SaaS Analytics Platform</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        A comprehensive analytics platform for SaaS companies with custom dashboards, automated reporting, and team collaboration features.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Vue.js</span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">Django</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">PostgreSQL</span>
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-medium">Docker</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-medium text-sm flex items-center space-x-1">
                            <span>Live Demo</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-600 hover:text-slate-700 font-medium text-sm flex items-center space-x-1">
                            <span>GitHub</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-pink-400 to-red-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-300"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Healthcare Portal</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        A patient management system with appointment scheduling, telemedicine integration, and secure health record management.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-xs font-medium">Angular</span>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">.NET Core</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">SQL Server</span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">Azure</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-medium text-sm">HIPAA Compliant</a>
                        <a href="#" class="text-slate-600 hover:text-slate-700 font-medium text-sm">Private Demo</a>
                    </div>
                </div>
            </div>

            <!-- Project 5 -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-yellow-400 to-orange-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-300"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Real Estate Platform</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        A comprehensive real estate platform with property listings, virtual tours, mortgage calculators, and agent management.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Next.js</span>
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-medium">Laravel</span>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">MySQL</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">Stripe</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-medium text-sm flex items-center space-x-1">
                            <span>Live Site</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-600 hover:text-slate-700 font-medium text-sm flex items-center space-x-1">
                            <span>GitHub</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 6 -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden group">
                <div class="h-48 bg-gradient-to-br from-indigo-400 to-purple-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-300"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-3">EdTech Learning Platform</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">
                        An interactive learning management system with video streaming, progress tracking, and collaborative learning features.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-medium">React</span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">Express.js</span>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">MongoDB</span>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium">WebRTC</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-purple-600 hover:text-purple-700 font-medium text-sm flex items-center space-x-1">
                            <span>Demo Access</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-600 hover:text-slate-700 font-medium text-sm flex items-center space-x-1">
                            <span>GitHub</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- View More Projects Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <span>View All Projects</span>
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">Skills & Technologies</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                A comprehensive toolkit of modern technologies and frameworks that I use to build exceptional digital experiences.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Frontend Skills -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-4">Frontend</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">React/Next.js</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Vue.js/Nuxt</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Angular</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">TypeScript</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Tailwind CSS</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Backend Skills -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-4">Backend</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Node.js/Express</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Laravel/PHP</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Python/Django</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">.NET Core</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">GraphQL</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Database Skills -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-4">Databases</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">PostgreSQL</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">MySQL</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">MongoDB</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Redis</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Elasticsearch</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DevOps & Tools -->
            <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-4">DevOps & Tools</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">AWS/Azure</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Docker</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Git/GitHub</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">CI/CD</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 font-medium">Kubernetes</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                            <div class="w-2 h-2 bg-slate-300 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Skills Grid -->
        <div class="mt-16 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <div class="bg-slate-50 rounded-lg p-4 text-center hover:bg-purple-50 transition-colors duration-300">
                <div class="text-2xl mb-2">📱</div>
                <span class="text-slate-700 font-medium text-sm">Mobile Development</span>
            </div>
            <div class="bg-slate-50 rounded-lg p-4 text-center hover:bg-purple-50 transition-colors duration-300">
                <div class="text-2xl mb-2">🎨</div>
                <span class="text-slate-700 font-medium text-sm">UI/UX Design</span>
            </div>
            <div class="bg-slate-50 rounded-lg p-4 text-center hover:bg-purple-50 transition-colors duration-300">
                <div class="text-2xl mb-2">🔒</div>
                <span class="text-slate-700 font-medium text-sm">Security</span>
            </div>
            <div class="bg-slate-50 rounded-lg p-4 text-center hover:bg-purple-50 transition-colors duration-300">
                <div class="text-2xl mb-2">⚡</div>
                <span class="text-slate-700 font-medium text-sm">Performance</span>
            </div>
            <div class="bg-slate-50 rounded-lg p-4 text-center hover:bg-purple-50 transition-colors duration-300">
                <div class="text-2xl mb-2">🧪</div>
                <span class="text-slate-700 font-medium text-sm">Testing</span>
            </div>
            <div class="bg-slate-50 rounded-lg p-4 text-center hover:bg-purple-50 transition-colors duration-300">
                <div class="text-2xl mb-2">📊</div>
                <span class="text-slate-700 font-medium text-sm">Analytics</span>
            </div>
        </div>
    </div>
</section>

<!-- Experience & Education Section -->
<section id="experience" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">Experience & Education</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                A journey of continuous learning and professional growth in the ever-evolving world of technology.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Work Experience -->
            <div>
                <h3 class="text-2xl font-bold text-slate-800 mb-8 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6m8 0H8"/>
                    </svg>
                    Work Experience
                </h3>

                <div class="space-y-8">
                    <!-- Current Position -->
                    <div class="relative">
                        <div class="absolute left-0 top-0 w-4 h-4 bg-purple-600 rounded-full"></div>
                        <div class="absolute left-2 top-4 w-0.5 h-full bg-purple-200"></div>
                        <div class="ml-8">
                            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-bold text-slate-800">Senior Full Stack Developer</h4>
                                        <p class="text-purple-600 font-semibold">TechCorp Solutions</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Current</span>
                                </div>
                                <p class="text-slate-600 text-sm mb-3">Jan 2022 - Present</p>
                                <p class="text-slate-700 leading-relaxed mb-4">
                                    Leading a team of 6 developers in building scalable web applications for Fortune 500 clients. 
                                    Responsible for architecture decisions, code reviews, and mentoring junior developers.
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Team Leadership</span>
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">System Architecture</span>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Mentoring</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Previous Position 1 -->
                    <div class="relative">
                        <div class="absolute left-0 top-0 w-4 h-4 bg-blue-500 rounded-full"></div>
                        <div class="absolute left-2 top-4 w-0.5 h-full bg-blue-200"></div>
                        <div class="ml-8">
                            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-bold text-slate-800">Full Stack Developer</h4>
                                        <p class="text-blue-600 font-semibold">Digital Innovations Inc.</p>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm mb-3">Mar 2019 - Dec 2021</p>
                                <p class="text-slate-700 leading-relaxed mb-4">
                                    Developed and maintained multiple client projects including e-commerce platforms, 
                                    SaaS applications, and custom CMS solutions. Improved application performance by 40%.
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">React</span>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Node.js</span>
                                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Laravel</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Previous Position 2 -->
                    <div class="relative">
                        <div class="absolute left-0 top-0 w-4 h-4 bg-green-500 rounded-full"></div>
                        <div class="absolute left-2 top-4 w-0.5 h-full bg-green-200"></div>
                        <div class="ml-8">
                            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-bold text-slate-800">Frontend Developer</h4>
                                        <p class="text-green-600 font-semibold">StartupHub</p>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm mb-3">Jun 2017 - Feb 2019</p>
                                <p class="text-slate-700 leading-relaxed mb-4">
                                    Built responsive web applications and mobile-first designs for various startup clients. 
                                    Collaborated closely with designers to implement pixel-perfect interfaces.
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">JavaScript</span>
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Vue.js</span>
                                    <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded text-xs">SCSS</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- First Position -->
                    <div class="relative">
                        <div class="absolute left-0 top-0 w-4 h-4 bg-orange-500 rounded-full"></div>
                        <div class="ml-8">
                            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-bold text-slate-800">Junior Web Developer</h4>
                                        <p class="text-orange-600 font-semibold">WebCraft Agency</p>
                                    </div>
                                </div>
                                <p class="text-slate-600 text-sm mb-3">Aug 2015 - May 2017</p>
                                <p class="text-slate-700 leading-relaxed mb-4">
                                    Started my professional journey building websites for small businesses. 
                                    Gained experience in HTML, CSS, JavaScript, and basic backend development.
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs">HTML/CSS</span>
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">JavaScript</span>
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">PHP</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Education & Certifications -->
            <div>
                <h3 class="text-2xl font-bold text-slate-800 mb-8 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Education & Certifications
                </h3>

                <div class="space-y-8">
                    <!-- Education -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-lg font-bold text-slate-800 mb-1">Bachelor of Science in Computer Science</h4>
                                <p class="text-purple-600 font-semibold mb-2">University of California, Berkeley</p>
                                <p class="text-slate-600 text-sm mb-3">2011 - 2015 | GPA: 3.8/4.0</p>
                                <p class="text-slate-700 text-sm leading-relaxed">
                                    Specialized in software engineering and web technologies. 
                                    Completed senior project on distributed systems and cloud computing.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Certifications -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-slate-800">Recent Certifications</h4>
                        
                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="font-semibold text-slate-800">AWS Certified Developer - Associate</h5>
                                        <p class="text-slate-600 text-sm">Amazon Web Services</p>
                                    </div>
                                </div>
                                <span class="text-slate-500 text-sm">2023</span>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="font-semibold text-slate-800">Google Cloud Professional Developer</h5>
                                        <p class="text-slate-600 text-sm">Google Cloud Platform</p>
                                    </div>
                                </div>
                                <span class="text-slate-500 text-sm">2022</span>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="font-semibold text-slate-800">Certified Kubernetes Administrator</h5>
                                        <p class="text-slate-600 text-sm">Cloud Native Computing Foundation</p>
                                    </div>
                                </div>
                                <span class="text-slate-500 text-sm">2022</span>
                            </div>
                        </div>
                    </div>

                    <!-- Skills Development -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6">
                        <h4 class="text-lg font-semibold text-slate-800 mb-4">Continuous Learning</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-700">Currently studying: Advanced Machine Learning</span>
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">In Progress</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-700">Next: Blockchain Development Fundamentals</span>
                                <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs">Planned</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">Client Testimonials</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                What clients and colleagues say about working with me and the results we've achieved together.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 border border-purple-100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">SM</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Sarah Mitchell</h4>
                        <p class="text-slate-600 text-sm">CEO, TechStart Inc.</p>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-700 leading-relaxed mb-4">
                    "John delivered an exceptional SaaS platform that exceeded our expectations. His attention to detail, 
                    technical expertise, and ability to understand our business needs made the entire project seamless. 
                    Our user engagement increased by 300% after launch!"
                </p>
                <div class="text-sm text-slate-600">
                    <span class="font-medium">Project:</span> SaaS Analytics Platform
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 border border-blue-100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">MJ</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Michael Johnson</h4>
                        <p class="text-slate-600 text-sm">CTO, FinanceFlow</p>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-700 leading-relaxed mb-4">
                    "Working with John on our fintech mobile app was a game-changer. His understanding of security requirements, 
                    clean code architecture, and ability to deliver on tight deadlines is impressive. The app now handles 
                    millions in transactions daily without any issues."
                </p>
                <div class="text-sm text-slate-600">
                    <span class="font-medium">Project:</span> FinTech Mobile Banking App
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 border border-green-100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">ER</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Emily Rodriguez</h4>
                        <p class="text-slate-600 text-sm">Founder, HealthTech Solutions</p>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-700 leading-relaxed mb-4">
                    "John built our healthcare management platform with incredible attention to HIPAA compliance and user experience. 
                    His ability to balance complex regulatory requirements with intuitive design is remarkable. 
                    Our patient satisfaction scores improved by 40%!"
                </p>
                <div class="text-sm text-slate-600">
                    <span class="font-medium">Project:</span> Healthcare Management Portal
                </div>
            </div>

            <!-- Testimonial 4 -->
            <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 border border-yellow-100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">DL</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">David Lee</h4>
                        <p class="text-slate-600 text-sm">VP of Engineering, PropTech</p>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-700 leading-relaxed mb-4">
                    "The real estate platform John developed for us revolutionized how we handle property listings and client interactions. 
                    His integration of virtual tours and mortgage calculators created a seamless user experience. 
                    Lead conversion increased by 250%!"
                </p>
                <div class="text-sm text-slate-600">
                    <span class="font-medium">Project:</span> Real Estate Management Platform
                </div>
            </div>

            <!-- Testimonial 5 -->
            <div class="bg-gradient-to-br from-pink-50 to-red-50 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 border border-pink-100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-red-600 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">AC</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Amanda Chen</h4>
                        <p class="text-slate-600 text-sm">Director, E-Learning Corp</p>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-700 leading-relaxed mb-4">
                    "John's work on our e-learning platform was outstanding. He implemented complex video streaming, 
                    progress tracking, and collaborative features that our students love. The platform now serves 
                    over 50,000 active learners with 99.9% uptime."
                </p>
                <div class="text-sm text-slate-600">
                    <span class="font-medium">Project:</span> EdTech Learning Management System
                </div>
            </div>

            <!-- Testimonial 6 -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-8 hover:shadow-lg transition-all duration-300 border border-indigo-100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">RT</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Robert Thompson</h4>
                        <p class="text-slate-600 text-sm">Lead Developer, TechCorp</p>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-700 leading-relaxed mb-4">
                    "As a colleague, John's leadership and technical mentorship have been invaluable to our team. 
                    His code reviews are thorough, his architecture decisions are solid, and he always makes time to help others grow. 
                    A true team player and exceptional developer."
                </p>
                <div class="text-sm text-slate-600">
                    <span class="font-medium">Relationship:</span> Team Colleague & Mentor
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="text-center mt-16">
            <p class="text-lg text-slate-600 mb-6">Ready to work together and create something amazing?</p>
            <a href="#contact" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <span>Start Your Project</span>
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">Development Services</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Comprehensive development solutions tailored to your business needs, from concept to deployment and beyond.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Web Development -->
            <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Web Development</h3>
                <p class="text-slate-600 mb-6 leading-relaxed">
                    Custom web applications built with modern frameworks like React, Vue.js, and Laravel. 
                    Responsive, fast, and SEO-optimized solutions.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Single Page Applications (SPA)
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        E-commerce Platforms
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Content Management Systems
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Progressive Web Apps (PWA)
                    </li>
                </ul>
                <div class="text-purple-600 font-semibold">Starting at $5,000</div>
            </div>

            <!-- Mobile Development -->
            <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Mobile App Development</h3>
                <p class="text-slate-600 mb-6 leading-relaxed">
                    Cross-platform mobile applications using React Native and Flutter. 
                    Native performance with code reusability across iOS and Android.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        iOS & Android Apps
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Cross-platform Solutions
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        App Store Deployment
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Push Notifications & Analytics
                    </li>
                </ul>
                <div class="text-blue-600 font-semibold">Starting at $8,000</div>
            </div>

            <!-- UI/UX Design -->
            <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">UI/UX Design</h3>
                <p class="text-slate-600 mb-6 leading-relaxed">
                    User-centered design that combines beautiful aesthetics with intuitive functionality. 
                    From wireframes to pixel-perfect implementations.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        User Research & Testing
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Wireframing & Prototyping
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Design Systems
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Responsive Design
                    </li>
                </ul>
                <div class="text-green-600 font-semibold">Starting at $3,000</div>
            </div>

            <!-- API Development -->
            <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">API Development</h3>
                <p class="text-slate-600 mb-6 leading-relaxed">
                    Robust and scalable APIs that power your applications. 
                    RESTful and GraphQL APIs with comprehensive documentation.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        RESTful API Design
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        GraphQL Implementation
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Third-party Integrations
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        API Documentation
                    </li>
                </ul>
                <div class="text-orange-600 font-semibold">Starting at $4,000</div>
            </div>

            <!-- Cloud Solutions -->
            <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Cloud Solutions</h3>
                <p class="text-slate-600 mb-6 leading-relaxed">
                    Scalable cloud infrastructure and deployment solutions. 
                    AWS, Google Cloud, and Azure implementation and optimization.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Cloud Migration
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Auto-scaling Setup
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        DevOps & CI/CD
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Monitoring & Analytics
                    </li>
                </ul>
                <div class="text-yellow-600 font-semibold">Starting at $6,000</div>
            </div>

            <!-- Consulting -->
            <div class="bg-white rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group hover:-translate-y-1">
                <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Technical Consulting</h3>
                <p class="text-slate-600 mb-6 leading-relaxed">
                    Strategic technology guidance and code reviews. 
                    Architecture planning, performance optimization, and team mentoring.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Architecture Review
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Code Audits
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Performance Optimization
                    </li>
                    <li class="flex items-center text-slate-700">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Team Training
                    </li>
                </ul>
                <div class="text-pink-600 font-semibold">$150/hour</div>
            </div>
        </div>

        <!-- Process Section -->
        <div class="mt-20">
            <h3 class="text-3xl font-bold text-slate-800 text-center mb-12">My Development Process</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-purple-600">1</span>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Discovery</h4>
                    <p class="text-slate-600 text-sm">Understanding your business needs, goals, and target audience through detailed consultation.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-blue-600">2</span>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Planning</h4>
                    <p class="text-slate-600 text-sm">Creating detailed project roadmaps, wireframes, and technical specifications.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-green-600">3</span>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Development</h4>
                    <p class="text-slate-600 text-sm">Agile development with regular updates, testing, and client feedback integration.</p>
                </div>
                
                <!-- Step 4 -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-orange-600">4</span>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Launch</h4>
                    <p class="text-slate-600 text-sm">Deployment, testing, optimization, and ongoing support to ensure success.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800 mb-6 gradient-text">Let's Work Together</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Ready to bring your ideas to life? Let's discuss your project and create something amazing together.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Send Me a Message</h3>
                <form class="space-y-6" id="contact-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">First Name</label>
                            <input type="text" name="first_name" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" 
                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Project Type</label>
                        <select name="project_type" required 
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                            <option value="">Select a service</option>
                            <option value="web-development">Web Development</option>
                            <option value="mobile-development">Mobile App Development</option>
                            <option value="ui-ux-design">UI/UX Design</option>
                            <option value="api-development">API Development</option>
                            <option value="cloud-solutions">Cloud Solutions</option>
                            <option value="consulting">Technical Consulting</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Project Budget</label>
                        <select name="budget" required 
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                            <option value="">Select budget range</option>
                            <option value="under-5k">Under $5,000</option>
                            <option value="5k-10k">$5,000 - $10,000</option>
                            <option value="10k-25k">$10,000 - $25,000</option>
                            <option value="25k-50k">$25,000 - $50,000</option>
                            <option value="over-50k">Over $50,000</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Project Details</label>
                        <textarea name="message" rows="4" required 
                                  class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300"
                                  placeholder="Tell me about your project, goals, and any specific requirements..."></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="space-y-8">
                <!-- Contact Details -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-slate-100">
                    <h3 class="text-2xl font-bold text-slate-800 mb-6">Get In Touch</h3>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800">Email</h4>
                                <p class="text-slate-600">john@developer.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800">Phone</h4>
                                <p class="text-slate-600">+1 (555) 123-4567</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800">Location</h4>
                                <p class="text-slate-600">San Francisco, CA</p>
                                <p class="text-slate-500 text-sm">Available worldwide</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800">Response Time</h4>
                                <p class="text-slate-600">Within 24 hours</p>
                                <p class="text-slate-500 text-sm">Usually same day</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media Links -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-slate-100">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Connect With Me</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="#" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-purple-50 rounded-lg transition-colors duration-300 group">
                            <div class="w-10 h-10 bg-blue-100 group-hover:bg-blue-500 rounded-lg flex items-center justify-center transition-colors duration-300">
                                <svg class="w-5 h-5 text-blue-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-slate-700">LinkedIn</span>
                        </a>
                        
                        <a href="#" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-purple-50 rounded-lg transition-colors duration-300 group">
                            <div class="w-10 h-10 bg-slate-100 group-hover:bg-slate-800 rounded-lg flex items-center justify-center transition-colors duration-300">
                                <svg class="w-5 h-5 text-slate-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-slate-700">GitHub</span>
                        </a>
                        
                        <a href="#" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-purple-50 rounded-lg transition-colors duration-300 group">
                            <div class="w-10 h-10 bg-blue-100 group-hover:bg-blue-400 rounded-lg flex items-center justify-center transition-colors duration-300">
                                <svg class="w-5 h-5 text-blue-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-slate-700">Twitter</span>
                        </a>
                        
                        <a href="#" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-purple-50 rounded-lg transition-colors duration-300 group">
                            <div class="w-10 h-10 bg-pink-100 group-hover:bg-pink-500 rounded-lg flex items-center justify-center transition-colors duration-300">
                                <svg class="w-5 h-5 text-pink-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-slate-700">Dribbble</span>
                        </a>
                    </div>
                </div>

                <!-- Availability Status -->
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-8 border border-green-200">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <h3 class="text-xl font-bold text-green-800">Available for New Projects</h3>
                    </div>
                    <p class="text-green-700 mb-4">
                        I'm currently accepting new projects and would love to help bring your ideas to life. 
                        Let's schedule a free consultation to discuss your needs.
                    </p>
                    <a href="#" class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                        <span>Schedule a Call</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript -->
<script>
$(document).ready(function() {
    // Contact form submission
    $('#contact-form').on('submit', function(e) {
        e.preventDefault();
        
        // Show success message (in real app, this would send to server)
        alert('Thank you for your message! I\'ll get back to you within 24 hours.');
        
        // Reset form
        this.reset();
    });
    
    // Add animation classes
    const animateElements = () => {
        const elements = document.querySelectorAll('.animate-on-scroll');
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('opacity-100', 'translate-y-0');
                element.classList.remove('opacity-0', 'translate-y-8');
            }
        });
    };
    
    // Initialize animations
    window.addEventListener('scroll', animateElements);
    animateElements();
});
</script>

@endsection