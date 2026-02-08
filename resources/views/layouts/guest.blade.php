<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|poppins:400,500,600,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }

        100% {
            background-position: 1000px 0;
        }
    }

    .float-animation {
        animation: float 6s ease-in-out infinite;
    }

    .shimmer-text {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 1000px 100%;
        animation: shimmer 3s infinite linear;
    }

    .gradient-border {
        position: relative;
        border: double 3px transparent;
        background-image: linear-gradient(white, white),
            linear-gradient(90deg, #6366f1, #3b82f6, #06b6d4);
        background-origin: border-box;
        background-clip: padding-box, border-box;
    }

    .dark .gradient-border {
        background-image: linear-gradient(#1f2937, #1f2937),
            linear-gradient(90deg, #6366f1, #3b82f6, #06b6d4);
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dark .glass-effect {
        background: rgba(30, 41, 59, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .neon-glow {
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3),
            0 0 40px rgba(59, 130, 246, 0.1),
            0 0 60px rgba(59, 130, 246, 0.05);
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(45deg, #6366f1, #3b82f6);
        opacity: 0.3;
    }
    </style>
</head>

<body class="font-sans antialiased text-gray-900 dark:text-white">
    <!-- Particle Background -->
    <div id="particles"></div>

    {{-- Main Container --}}
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-8 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse">
            </div>
            <div
                class="absolute -bottom-40 -left-40 w-80 h-80 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse delay-1000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse delay-500">
            </div>
        </div>

        {{-- Floating Elements --}}
        <div
            class="absolute top-10 left-10 w-20 h-20 bg-gradient-to-br from-blue-400 to-cyan-300 rounded-full opacity-10 float-animation">
        </div>
        <div class="absolute bottom-10 right-10 w-32 h-32 bg-gradient-to-tr from-indigo-400 to-purple-300 rounded-full opacity-10 float-animation"
            style="animation-delay: 2s;"></div>

        {{-- Card utama --}}
        <div class="relative w-full max-w-6xl">
            <!-- Glow Effect -->
            <div
                class="absolute -inset-4 bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-600 rounded-3xl blur-2xl opacity-20">
            </div>

            <div
                class="relative bg-white/95 dark:bg-gray-900/95 rounded-2xl shadow-2xl overflow-hidden border border-white/20 dark:border-gray-700/30 backdrop-blur-sm">
                <div class="grid grid-cols-1 lg:grid-cols-2">

                    {{-- LEFT: HERO SECTION --}}
                    <div class="relative hidden lg:block overflow-hidden">
                        <!-- Gradient Overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-indigo-900/70 to-cyan-900/60 z-10">
                        </div>

                        <!-- Animated Background Pattern -->
                        <div class="absolute inset-0 z-0 opacity-10"
                            style="background-image: url('data:image/svg+xml,%3Csvg width=\" 60\" height=\"60\"
                            viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\"
                            fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36
                            34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6
                            34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6
                            4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
                        </div>

                        <!-- Campus Image with Parallax Effect -->
                        <div class="relative h-full min-h-[620px]">
                            <img src="{{ asset('images/jka.jpeg') }}" alt="Kampus"
                                class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-700" />
                        </div>

                        {{-- Floating Badge --}}
                        <div class="absolute top-6 left-6 z-20">
                            <div class="glass-effect rounded-full px-4 py-2 inline-flex items-center gap-2">
                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-white text-xs font-semibold tracking-widest">LIVE SYSTEM</span>
                            </div>
                        </div>

                        {{-- Hero Content --}}
                        <div class="absolute bottom-0 left-0 right-0 p-8 z-20">
                            <!-- Animated Welcome Text -->
                            <div class="mb-6">
                                <div class="inline-flex items-center gap-3 mb-3">
                                    <div class="w-12 h-0.5 bg-gradient-to-r from-lime-300 to-cyan-300"></div>
                                    <span class="text-lime-300 font-bold tracking-widest text-sm animate-pulse">
                                        WELCOME TO FUTURE LEARNING
                                    </span>
                                    <div class="w-12 h-0.5 bg-gradient-to-r from-cyan-300 to-lime-300"></div>
                                </div>

                                <h1 class="text-white text-4xl font-bold leading-tight mb-3">
                                    Next-Generation<br>
                                    <span
                                        class="text-transparent bg-clip-text bg-gradient-to-r from-lime-300 via-cyan-300 to-blue-300">
                                        Academic Intelligence
                                    </span>
                                </h1>

                                <div class="flex items-center gap-4">
                                    <p class="text-white/90 text-lg font-semibold tracking-wide">
                                        PATITECH ACADEMY
                                    </p>
                                    <div class="flex items-center gap-1">
                                        <i class='bx bxs-star text-yellow-400'></i>
                                        <i class='bx bxs-star text-yellow-400'></i>
                                        <i class='bx bxs-star text-yellow-400'></i>
                                        <i class='bx bxs-star text-yellow-400'></i>
                                        <i class='bx bxs-star-half text-yellow-400'></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Features List -->
                            <div class="grid grid-cols-2 gap-3 mt-6">
                                <div class="flex items-center gap-2">
                                    <i class='bx bx-check-circle text-lime-300 text-lg'></i>
                                    <span class="text-white/80 text-sm">Real-time Analytics</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class='bx bx-check-circle text-lime-300 text-lg'></i>
                                    <span class="text-white/80 text-sm">AI-Powered Tools</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class='bx bx-check-circle text-lime-300 text-lg'></i>
                                    <span class="text-white/80 text-sm">Secure Cloud</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class='bx bx-check-circle text-lime-300 text-lg'></i>
                                    <span class="text-white/80 text-sm">24/7 Support</span>
                                </div>
                            </div>
                        </div>

                        <!-- Scan Line Animation -->
                        <div
                            class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-lime-300 to-transparent animate-pulse">
                        </div>
                    </div>

                    {{-- RIGHT: LOGIN SECTION --}}
                    <div class="relative">
                        <!-- Decorative Corner Elements -->
                        <div class="absolute top-0 right-0 w-32 h-32">
                            <div
                                class="absolute top-0 right-0 w-16 h-16 border-t-2 border-r-2 border-blue-500/30 rounded-tr-2xl">
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 w-32 h-32">
                            <div
                                class="absolute bottom-0 left-0 w-16 h-16 border-b-2 border-l-2 border-cyan-500/30 rounded-bl-2xl">
                            </div>
                        </div>

                        <div class="flex items-center justify-center p-8 sm:p-10 lg:p-12">
                            <div class="w-full max-w-md">
                                {{-- Logo Area --}}
                                <div class="text-center mb-8">
                                    <!-- Animated Logo Container -->
                                    <div class="relative inline-block mb-4">
                                        <div
                                            class="absolute -inset-4 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full blur-xl opacity-20">
                                        </div>
                                        <div
                                            class="relative gradient-border rounded-2xl p-4 bg-white/50 dark:bg-gray-800/50">
                                            <img src="{{ asset('images/patitechlogo1.png') }}" alt="PATITECH Logo"
                                                class="w-48 h-auto mx-auto transform hover:scale-105 transition-transform duration-300" />
                                        </div>
                                    </div>

                                    <h2
                                        class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-600 bg-clip-text text-transparent mb-2">
                                        Secure Authentication
                                    </h2>

                                    <!-- Animated Tagline -->
                                    <div
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 rounded-full mb-4">
                                        <i class='bx bx-shield-quarter text-blue-500 animate-pulse'></i>
                                        <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">
                                            One Account • All Services • Total Control
                                        </p>
                                    </div>

                                    <!-- Stats Badge -->
                                    <div
                                        class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-green-500/10 to-emerald-500/10 rounded-full border border-green-500/20">
                                        <span class="text-xs text-green-600 dark:text-green-400">
                                            <i class='bx bx-trending-up'></i> 99.9% Uptime
                                        </span>
                                        <span class="w-1 h-1 bg-green-500 rounded-full"></span>
                                        <span class="text-xs text-green-600 dark:text-green-400">
                                            <i class='bx bx-user-check'></i> 5,000+ Active Users
                                        </span>
                                    </div>
                                </div>

                                {{-- SLOT FORM --}}
                                <div class="relative">
                                    <!-- Form Glow Effect -->
                                    <div
                                        class="absolute -inset-1 bg-gradient-to-r from-blue-500/10 via-indigo-500/10 to-cyan-500/10 rounded-2xl blur">
                                    </div>

                                    <div
                                        class="relative bg-white/80 dark:bg-gray-800/80 rounded-xl p-6 sm:p-8 shadow-lg border border-gray-200/50 dark:border-gray-700/50">
                                        {{ $slot }}
                                    </div>
                                </div>

                                {{-- Security Badge --}}
                                <div class="mt-8 text-center">
                                    <div
                                        class="inline-flex items-center justify-center gap-3 px-4 py-3 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900 rounded-xl border border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center gap-2">
                                            <i class='bx bx-lock-alt text-green-500 text-xl'></i>
                                            <div class="text-left">
                                                <p class="text-xs text-gray-600 dark:text-gray-400">Enterprise-Grade
                                                    Security</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-500">256-bit SSL
                                                    Encryption</p>
                                            </div>
                                        </div>
                                        <div class="h-8 w-px bg-gray-300 dark:bg-gray-600"></div>
                                        <div class="flex items-center gap-2">
                                            <i class='bx bx-cloud text-blue-500 text-xl'></i>
                                            <div class="text-left">
                                                <p class="text-xs text-gray-600 dark:text-gray-400">Cloud Powered</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-500">Global CDN</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Powered By --}}
                                <div class="mt-6 text-center">
                                    <div
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-500/5 to-purple-500/5 rounded-full">
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            Powered By
                                        </span>
                                        <span
                                            class="text-sm font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                            PATITECH ACADEMY
                                        </span>
                                        <i class='bx bxs-bolt text-yellow-500'></i>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                        © 2024 All rights reserved • v3.1.0
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Scan Animation -->
                        <div
                            class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-blue-500/50 to-transparent">
                            <div
                                class="h-full w-32 bg-gradient-to-r from-cyan-500 to-blue-500 animate-pulse ml-auto mr-auto rounded-full">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
    // Particle Background
    document.addEventListener('DOMContentLoaded', function() {
        const particlesContainer = document.getElementById('particles');
        const particleCount = 30;

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');

            const size = Math.random() * 60 + 20;
            const x = Math.random() * 100;
            const y = Math.random() * 100;
            const duration = Math.random() * 20 + 10;
            const delay = Math.random() * 5;

            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${x}%`;
            particle.style.top = `${y}%`;
            particle.style.animation = `float ${duration}s ease-in-out ${delay}s infinite`;
            particle.style.opacity = Math.random() * 0.2 + 0.1;

            particlesContainer.appendChild(particle);
        }

        // Add hover effect to form inputs
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500/30');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500/30');
            });
        });
    });

    // Add typing effect for demonstration
    setTimeout(() => {
        const taglines = [
            "Smart Learning Platform",
            "AI-Enhanced Education",
            "Future-Ready Academics",
            "Digital Transformation"
        ];

        let currentIndex = 0;
        const taglineElement = document.querySelector('.welcome-tagline');

        if (taglineElement) {
            setInterval(() => {
                taglineElement.style.opacity = '0';
                setTimeout(() => {
                    taglineElement.textContent = taglines[currentIndex];
                    taglineElement.style.opacity = '1';
                    currentIndex = (currentIndex + 1) % taglines.length;
                }, 500);
            }, 3000);
        }
    }, 1000);
    </script>
</body>

</html>