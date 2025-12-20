<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpenSys — Nabua National High School</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2e0e9f5e0.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        
        .text-balance {
            text-wrap: balance;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
        }
        
        /* Odd/Even Section Styling */
        .section-odd {
            background-color: #ffffff;
            background-image: url("https://www.transparenttextures.com/patterns/batthern.png");
        }
        
        .section-even {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
        }
        
        .section-even h1, .section-even h2, .section-even h3, .section-even h4, .section-even h5, .section-even h6 {
            color: white !important;
        }
        
        .section-even p, .section-even span, .section-even div {
            color: #e2e8f0 !important;
        }
        
        .section-even .text-gray-700, .section-even .text-gray-600, .section-even .text-black {
            color: #e2e8f0 !important;
        }
        
        .section-even .text-blue-600, .section-even .text-blue-700 {
            color: #60a5fa !important;
        }
        
        .section-even .bg-white {
            background-color: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
        }
        
        .section-even .bg-gradient-to-br {
            background: rgba(255, 255, 255, 0.1) !important;
        }
        
        #carouselImage {
            object-fit: contain;
        }
        
        #carouselImage[src*="deped.png"], #carouselImage[src*="nnhslogo.png"] {
            object-fit: contain;
            padding: 2rem;
        }
        
        .scroll-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease-out;
        }
        
        .scroll-animate.animate {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- Loading Screen -->
    <div id="loadingScreen" class="fixed inset-0 bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center z-50">
        <div class="text-center">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-24 h-24 mx-auto mb-6 animate-pulse">
            <h1 class="text-3xl font-bold text-white mb-2">Nabua NHS</h1>
            <p class="text-blue-200 mb-6">SpenSys Enrollment System</p>
            <div class="w-16 h-1 bg-white/30 rounded-full mx-auto overflow-hidden">
                <div class="h-full bg-white rounded-full animate-pulse"></div>
            </div>
        </div>
    </div>
    
    <style>
        #loadingScreen {
            transition: opacity 0.5s ease-out;
        }
    </style>
        </div>
    </div>

    <!-- Header -->
    <header class="fixed w-full top-0 left-0 z-50 bg-white/95 backdrop-blur-xl shadow-lg border-b border-gray-200" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo Section -->
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-10 h-10 rounded-xl object-cover shadow-md">
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900 tracking-tight">Nabua NHS</h1>
                        <p class="text-xs text-gray-600 font-medium">Senior High School</p>
                    </div>
                </div>

                <!-- Navigation + Login -->
                <div class="flex items-center gap-3">
                    <!-- Mobile Menu Button -->
                    <button 
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden p-2 text-gray-700 hover:text-blue-600 transition-colors"
                    >
                        <i class="bi bi-list text-xl" x-show="!mobileMenuOpen"></i>
                        <i class="bi bi-x text-xl" x-show="mobileMenuOpen"></i>
                    </button>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex items-center gap-1 bg-gray-100 rounded-full p-1">
                        <a href="#home" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-white rounded-full transition-all duration-200">
                            Home
                        </a>
                        <a href="#about" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-white rounded-full transition-all duration-200">
                            About
                        </a>
                        <a href="#mission" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-white rounded-full transition-all duration-200">
                            Mission
                        </a>
                        <a href="#tracks" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-white rounded-full transition-all duration-200">
                            Tracks
                        </a>
                        <a href="#contact" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-white rounded-full transition-all duration-200">
                            Contact
                        </a>
                    </nav>

                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 sm:px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-blue-700 transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="bi bi-person-circle mr-1 sm:mr-2"></i><span class="hidden sm:inline">Login</span><span class="sm:hidden">Log</span>
                    </a>
                </div>
            </div>
            
            <!-- Mobile Navigation Menu -->
            <div 
                x-show="mobileMenuOpen" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-2"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-2"
                class="md:hidden mt-4 pb-4 border-t border-gray-200"
            >
                <nav class="flex flex-col space-y-2 pt-4">
                    <a href="#home" @click="mobileMenuOpen = false" class="px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium">
                        <i class="bi bi-house mr-3"></i>Home
                    </a>
                    <a href="#about" @click="mobileMenuOpen = false" class="px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium">
                        <i class="bi bi-info-circle mr-3"></i>About
                    </a>
                    <a href="#mission" @click="mobileMenuOpen = false" class="px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium">
                        <i class="bi bi-flag mr-3"></i>Mission
                    </a>
                    <a href="#tracks" @click="mobileMenuOpen = false" class="px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium">
                        <i class="bi bi-mortarboard mr-3"></i>Tracks
                    </a>
                    <a href="#contact" @click="mobileMenuOpen = false" class="px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium">
                        <i class="bi bi-telephone mr-3"></i>Contact
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="section-odd pt-24 sm:pt-32 pb-16 sm:pb-32 px-4 sm:px-6 min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto w-full">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-center">
                <!-- Left Content -->
                <div class="text-left">
                    <div class="inline-block mb-6 px-6 py-3 bg-blue-100 rounded-full border border-blue-200">
                        <span class="text-blue-700 font-semibold">SY 2025-2026 Enrollment</span>
                    </div>
                    
                    <h1 class="font-display text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-black mb-6 sm:mb-8 leading-tight text-balance">
                        Welcome to<br>
                        <span class="gradient-text">Nabua National High School</span>
                    </h1>
                    
                    <p class="text-lg sm:text-xl md:text-2xl text-gray-600 mb-6 sm:mb-8 leading-relaxed">
                        Enroll seamlessly with SpenSys. Start your journey towards academic excellence and holistic development in the Philippines' premier public secondary institution.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-3 sm:gap-6 mb-8 sm:mb-10">
                        <div class="p-3 sm:p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-black text-sm sm:text-lg mb-1">Online Enrollment</h3>
                            <p class="text-gray-600 text-xs sm:text-sm">Quick & Easy Process</p>
                        </div>
                        <div class="p-3 sm:p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-black text-sm sm:text-lg mb-1">Quality Education</h3>
                            <p class="text-gray-600 text-xs sm:text-sm">Since 1956</p>
                        </div>
                        <div class="p-3 sm:p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-black text-sm sm:text-lg mb-1">2,500+ Students</h3>
                            <p class="text-gray-600 text-xs sm:text-sm">Thriving Community</p>
                        </div>
                        <div class="p-3 sm:p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-black text-sm sm:text-lg mb-1">95% Success Rate</h3>
                            <p class="text-gray-600 text-xs sm:text-sm">Proven Excellence</p>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 items-stretch sm:items-start">
                        <a href="{{ route('login') }}" class="bg-blue-500 text-white px-6 sm:px-10 py-4 sm:py-5 rounded-full text-base sm:text-lg font-medium hover:bg-blue-600 transition shadow-xl hover:shadow-2xl transform hover:scale-105 text-center">
                            <i class="bi bi-person-plus mr-2"></i>Start Enrollment
                        </a>
                        <a href="#about" class="text-black px-6 sm:px-10 py-4 sm:py-5 rounded-full text-base sm:text-lg font-medium hover:bg-gray-100 transition border-2 border-black text-center">
                            <i class="bi bi-info-circle mr-2"></i>Learn More
                        </a>
                    </div>
                </div>
                
                <!-- Image Carousel -->
                <div class="relative bg-white rounded-3xl shadow-2xl overflow-hidden border border-blue-200 mt-8 lg:mt-0">
                    <div id="imageCarousel" class="w-full h-64 sm:h-80 lg:h-96">
                        <img id="carouselImage" src="{{ asset('image/nnhs.webp') }}" alt="NNHS Campus" class="w-full h-full object-cover transition-opacity duration-500">
                    </div>
                    <div class="absolute bottom-2 sm:bottom-4 left-2 sm:left-4 bg-black/70 text-white px-2 sm:px-4 py-1 sm:py-2 rounded-lg">
                        <h3 id="carouselTitle" class="font-bold text-sm sm:text-base">NNHS Campus</h3>
                    </div>
                </div>
                
                <script>
                const images = [
                    { src: '{{ asset("image/nnhs.webp") }}', title: 'NNHS Campus' },
                    { src: '{{ asset("image/deped.png") }}', title: '' },
                    { src: '{{ asset("image/sh.webp") }}', title: 'Senior High School' },
                    { src: '{{ asset("image/nnhslogo.png") }}', title: '' }
                ];
                let currentIndex = 0;
                
                function changeImage() {
                    const img = document.getElementById('carouselImage');
                    const title = document.getElementById('carouselTitle');
                    
                    img.style.opacity = '0';
                    setTimeout(() => {
                        currentIndex = (currentIndex + 1) % images.length;
                        img.src = images[currentIndex].src;
                        title.textContent = images[currentIndex].title;
                        img.style.opacity = '1';
                    }, 250);
                }
                
                setInterval(changeImage, 3000);
                </script>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section-even py-12 sm:py-16 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-8 sm:mb-12 scroll-animate">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-4">Excellence in Numbers</h2>
                <p class="text-gray-300 text-base sm:text-lg">Discover what makes Nabua NHS a leader in education</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-8 scroll-animate">
                <div class="text-center p-6 bg-white/10 rounded-2xl backdrop-blur-sm">
                    <div class="text-4xl font-bold text-white mb-2">2,500+</div>
                    <div class="text-blue-400 font-semibold">Students Enrolled</div>
                </div>
                <div class="text-center p-6 bg-white/10 rounded-2xl backdrop-blur-sm">
                    <div class="text-4xl font-bold text-white mb-2">150+</div>
                    <div class="text-blue-400 font-semibold">Qualified Teachers</div>
                </div>
                <div class="text-center p-6 bg-white/10 rounded-2xl backdrop-blur-sm">
                    <div class="text-4xl font-bold text-white mb-2">95%</div>
                    <div class="text-blue-400 font-semibold">Success Rate</div>
                </div>
                <div class="text-center p-6 bg-white/10 rounded-2xl backdrop-blur-sm">
                    <div class="text-4xl font-bold text-white mb-2">69</div>
                    <div class="text-blue-400 font-semibold">Years of Excellence</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="relative py-8">
        <div class="h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent mx-6 rounded-full shadow-lg"></div>
        <div class="absolute inset-0 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent mx-6 rounded-full blur-sm opacity-50 top-8"></div>
    </div>

    <!-- About Section -->
   <section id="about" class="section-odd py-16 sm:py-24 lg:py-32 px-4 sm:px-6 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-20 left-10 w-40 h-40 border border-blue-300 rounded-full"></div>
            <div class="absolute bottom-20 right-10 w-32 h-32 border border-blue-300 rounded-full"></div>
        </div>
        
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-12 sm:gap-16 lg:gap-20 items-center relative">
            <div class="space-y-6 sm:space-y-8 scroll-animate">
                <div class="inline-flex items-center gap-3 px-6 py-3 bg-blue-100 rounded-full border border-blue-200">
                    <i class="bi bi-info-circle-fill text-blue-600"></i>
                    <span class="text-blue-700 font-semibold">About Us</span>
                </div>
                
                <h2 class="font-display text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-black mb-6 sm:mb-8 leading-tight text-balance">
                    Building Future <span class="text-blue-600">Leaders</span>
                </h2>
                
                <div class="space-y-4 sm:space-y-6">
                    <p class="text-lg sm:text-xl text-gray-700 leading-relaxed">
                        Nabua National High School has been a <strong class="text-blue-600">beacon of academic excellence</strong> and holistic development for over six decades, shaping the minds of tomorrow's leaders.
                    </p>
                    
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-blue-100">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-laptop text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-black mb-2">SpenSys Enrollment System</h3>
                                <p class="text-gray-700 leading-relaxed">
                                    Our innovative digital platform brings <strong class="text-blue-600">convenience and efficiency</strong> to the enrollment process, making it seamless for students and parents.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div class="p-3 sm:p-4 bg-blue-50 rounded-xl">
                            <h4 class="font-bold text-black text-sm sm:text-lg">Excellence</h4>
                            <p class="text-gray-600 text-xs sm:text-sm">Since 1956</p>
                        </div>
                        <div class="p-3 sm:p-4 bg-blue-50 rounded-xl">
                            <h4 class="font-bold text-black text-sm sm:text-lg">Community</h4>
                            <p class="text-gray-600 text-xs sm:text-sm">2,500+ Students</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="relative scroll-animate mt-8 lg:mt-0">
                <div class="grid grid-cols-2 gap-3 sm:gap-6">
                    <div class="space-y-3 sm:space-y-6">
                        <div class="relative group overflow-hidden rounded-2xl sm:rounded-3xl shadow-2xl">
                            <img src="{{ asset('image/nnhs.webp') }}" alt="NNHS Campus" class="w-full h-32 sm:h-48 lg:h-56 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute bottom-2 sm:bottom-4 left-2 sm:left-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <h3 class="font-bold text-sm sm:text-base">NNHS Campus</h3>
                                <p class="text-xs sm:text-sm">Main Building</p>
                            </div>
                        </div>
                        <div class="relative group overflow-hidden rounded-2xl sm:rounded-3xl shadow-2xl">
                            <img src="{{ asset('image/deped.png') }}" alt="DepEd Logo" class="w-full h-24 sm:h-32 lg:h-40 object-contain bg-white p-2 sm:p-4 transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute bottom-2 sm:bottom-4 left-2 sm:left-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <h3 class="font-bold text-sm sm:text-base">DepEd</h3>
                                <p class="text-xs sm:text-sm">Department of Education</p>
                            </div>
                        </div>
                    </div>
                    <div class="pt-6 sm:pt-12">
                        <div class="relative group overflow-hidden rounded-2xl sm:rounded-3xl shadow-2xl">
                            <img src="{{ asset('image/sh.webp') }}" alt="Senior High School" class="w-full h-48 sm:h-64 lg:h-80 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute bottom-2 sm:bottom-4 left-2 sm:left-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <h3 class="font-bold text-sm sm:text-base">Senior High School</h3>
                                <p class="text-xs sm:text-sm">Modern Education</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Elements -->
                <div class="absolute -top-4 -right-4 w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center shadow-lg">
                    <i class="bi bi-mortarboard-fill text-blue-600 text-2xl"></i>
                </div>
                <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg border border-blue-200">
                    <i class="bi bi-book-fill text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="relative py-8">
        <div class="h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent mx-6 rounded-full shadow-lg"></div>
        <div class="absolute inset-0 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent mx-6 rounded-full blur-sm opacity-50 top-8"></div>
    </div>

    <!-- Mission & Vision Section -->
    <section id="mission" class="section-even py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <div class="inline-block mb-4 px-4 py-1.5 bg-blue-100 rounded-full">
                    <span class="text-blue-700 text-sm font-medium">Our Purpose</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold mb-4 text-balance">
                    Mission & Vision
                </h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6 sm:gap-8">
                <!-- Mission -->
                <div class="bg-black p-6 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl shadow-xl text-white border-2 border-blue-400 relative">
                    <div class="absolute top-4 sm:top-6 left-4 sm:left-6 text-4xl sm:text-6xl text-blue-400 opacity-20">&ldquo;</div>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold mb-3 sm:mb-4">Our Mission</h3>
                    <div class="h-px bg-blue-400 w-24 sm:w-32 mb-4 sm:mb-6"></div>
                    <p class="text-gray-200 text-sm sm:text-base lg:text-lg leading-relaxed relative z-10">
                        To provide quality, equitable, culture-based, and complete basic education that empowers learners to become productive and responsible citizens committed to national development and global competitiveness.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-white p-6 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl shadow-xl text-black border-2 border-black relative">
                    <div class="absolute top-4 sm:top-6 left-4 sm:left-6 text-4xl sm:text-6xl text-blue-600 opacity-20">&ldquo;</div>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold mb-3 sm:mb-4">Our Vision</h3>
                    <div class="h-px bg-blue-600 w-24 sm:w-32 mb-4 sm:mb-6"></div>
                    <p class="text-gray-700 text-sm sm:text-base lg:text-lg leading-relaxed relative z-10">
                        We dream of Filipinos who passionately love their country and whose values and competencies enable them to realize their full potential and contribute meaningfully to building the nation.
                    </p>
                </div>
            </div>

            <!-- Core Values -->
            <div class="mt-8 sm:mt-12 bg-gradient-to-br from-blue-50 to-white p-6 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl border-2 border-blue-200 relative overflow-hidden">
                <div class="absolute top-4 right-4 opacity-30">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/99/Flag_of_the_Philippines.svg" alt="Philippine Flag" class="w-16 sm:w-24 h-10 sm:h-16 object-contain">
                </div>
                <div class="text-center mb-6 sm:mb-8">
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-black mb-2">Filipino Core Values</h3>
                    <div class="h-px bg-blue-600 w-24 sm:w-32 mx-auto mb-4"></div>
                    <p class="text-gray-600 text-sm sm:text-base">Guiding principles that shape our students</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    <div class="text-center bg-white p-4 sm:p-6 rounded-xl sm:rounded-2xl shadow-lg">
                        <h4 class="font-bold text-black mb-2 text-sm sm:text-base lg:text-lg">Maka-Diyos</h4>
                        <p class="text-gray-600 text-xs sm:text-sm">God-loving</p>
                    </div>
                    <div class="text-center bg-white p-4 sm:p-6 rounded-xl sm:rounded-2xl shadow-lg">
                        <h4 class="font-bold text-black mb-2 text-sm sm:text-base lg:text-lg">Maka-Tao</h4>
                        <p class="text-gray-600 text-xs sm:text-sm">Humane</p>
                    </div>
                    <div class="text-center bg-white p-4 sm:p-6 rounded-xl sm:rounded-2xl shadow-lg">
                        <h4 class="font-bold text-black mb-2 text-sm sm:text-base lg:text-lg">Maka-Kalikasan</h4>
                        <p class="text-gray-600 text-xs sm:text-sm">Nature-loving</p>
                    </div>
                    <div class="text-center bg-white p-4 sm:p-6 rounded-xl sm:rounded-2xl shadow-lg">
                        <h4 class="font-bold text-black mb-2 text-sm sm:text-base lg:text-lg">Maka-Bansa</h4>
                        <p class="text-gray-600 text-xs sm:text-sm">Patriotic</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="relative py-8">
        <div class="h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent mx-6 rounded-full shadow-lg"></div>
        <div class="absolute inset-0 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent mx-6 rounded-full blur-sm opacity-50 top-8"></div>
    </div>

    <!-- Tracks Section -->
    <section id="tracks" class="section-odd py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <div class="inline-block mb-4 px-4 sm:px-6 py-2 bg-blue-100 rounded-full border border-blue-200">
                    <span class="text-blue-700 font-semibold text-sm sm:text-base">Academic Programs</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold text-black mb-4 sm:mb-6 text-balance">
                    Choose Your <span class="text-blue-600">Track</span>
                </h2>
                <p class="text-gray-700 text-base sm:text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed">
                    Select from our specialized tracks designed to prepare you for your future career path.
                </p>
            </div>

            <!-- Academic Track -->
            <div class="mb-12 sm:mb-16">
                <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-blue-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-4 sm:p-6 lg:p-8">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="w-12 sm:w-16 h-12 sm:h-16 bg-white rounded-xl sm:rounded-2xl flex items-center justify-center">
                                <i class="bi bi-mortarboard-fill text-xl sm:text-2xl lg:text-3xl text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold">Academic Track</h3>
                                <p class="text-blue-100 text-sm sm:text-base">College Preparatory Programs</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6 lg:p-8">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-blue-50 rounded-xl sm:rounded-2xl border border-blue-100 hover:shadow-lg transition-all duration-300">
                                <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-cpu-fill text-lg sm:text-xl text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-base sm:text-lg text-black">STEM</h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">Science, Technology, Engineering, Mathematics</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-blue-50 rounded-xl sm:rounded-2xl border border-blue-100 hover:shadow-lg transition-all duration-300">
                                <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-graph-up text-lg sm:text-xl text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-base sm:text-lg text-black">ABM</h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">Accountancy, Business, Management</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-blue-50 rounded-xl sm:rounded-2xl border border-blue-100 hover:shadow-lg transition-all duration-300">
                                <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-people text-lg sm:text-xl text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-base sm:text-lg text-black">HUMSS</h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">Humanities and Social Sciences</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-blue-50 rounded-xl sm:rounded-2xl border border-blue-100 hover:shadow-lg transition-all duration-300">
                                <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-book text-lg sm:text-xl text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-base sm:text-lg text-black">GAS</h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">General Academic Strand</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TVL Track -->
            <div class="bg-black rounded-2xl sm:rounded-3xl shadow-2xl border-2 border-blue-400 overflow-hidden">
                <div class="bg-gradient-to-r from-gray-800 to-black text-white p-4 sm:p-6 lg:p-8">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-12 sm:w-16 h-12 sm:h-16 bg-blue-400 rounded-xl sm:rounded-2xl flex items-center justify-center">
                            <i class="bi bi-tools text-xl sm:text-2xl lg:text-3xl text-black"></i>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white">TVL Track</h3>
                            <p class="text-blue-400 text-sm sm:text-base">Technical-Vocational-Livelihood</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-6 lg:p-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-white rounded-xl sm:rounded-2xl border border-gray-200 hover:shadow-lg transition-all duration-300">
                            <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-laptop text-lg sm:text-xl text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-base sm:text-lg text-black">ICT</h4>
                                <p class="text-gray-600 text-xs sm:text-sm">Information and Communications Technology</p>
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-white rounded-xl sm:rounded-2xl border border-gray-200 hover:shadow-lg transition-all duration-300">
                            <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-cup-hot-fill text-lg sm:text-xl text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-base sm:text-lg text-black">Home Economics</h4>
                                <p class="text-gray-600 text-xs sm:text-sm">Food & Beverage Services</p>
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-6 bg-white rounded-xl sm:rounded-2xl border border-gray-200 hover:shadow-lg transition-all duration-300">
                            <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-hammer text-lg sm:text-xl text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-base sm:text-lg text-black">Industrial Arts</h4>
                                <p class="text-gray-600 text-xs sm:text-sm">Technical Skills & Craftsmanship</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="relative py-8">
        <div class="h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent mx-6 rounded-full shadow-lg"></div>
        <div class="absolute inset-0 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent mx-6 rounded-full blur-sm opacity-50 top-8"></div>
    </div>

    <!-- FAQ Section -->
    <section class="section-even py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <div class="inline-flex items-center gap-2 mb-6 px-4 sm:px-6 py-3 bg-blue-100 rounded-full border border-blue-200">
                    <i class="bi bi-question-circle-fill text-blue-600"></i>
                    <span class="text-blue-700 font-semibold text-sm sm:text-base">Frequently Asked Questions</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6 text-balance">
                    Got <span class="text-blue-400">Questions?</span>
                </h2>
                <p class="text-base sm:text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed">
                    Find answers to the most common questions about enrollment and our programs.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                <details class="bg-white border border-blue-200 rounded-xl sm:rounded-2xl p-4 sm:p-6 lg:p-8 group shadow-xl hover:shadow-2xl transition-all duration-300">
                    <summary class="font-bold text-base sm:text-lg lg:text-xl text-black cursor-pointer list-none flex justify-between items-center group-hover:text-blue-600 transition-colors">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-calendar-event text-blue-600 text-lg sm:text-xl"></i>
                            </div>
                            <span>When does enrollment open?</span>
                        </div>
                        <span class="text-blue-600 group-open:rotate-180 transition-transform">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </summary>
                    <div class="mt-4 sm:mt-6 pl-12 sm:pl-16">
                        <p class="text-gray-700 text-sm sm:text-base lg:text-lg leading-relaxed">
                            Enrollment for SY 2025-2026 opens on <strong class="text-blue-600">June 1, 2025</strong> and runs until <strong class="text-blue-600">September 15, 2025</strong>. Classes begin on October 20, 2025.
                        </p>
                    </div>
                </details>

                <details class="bg-white border border-blue-200 rounded-2xl p-8 group shadow-xl hover:shadow-2xl transition-all duration-300">
                    <summary class="font-bold text-xl text-black cursor-pointer list-none flex justify-between items-center group-hover:text-blue-600 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-file-earmark-text text-blue-600 text-xl"></i>
                            </div>
                            <span>What documents are needed?</span>
                        </div>
                        <span class="text-blue-600 group-open:rotate-180 transition-transform">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </summary>
                    <div class="mt-6 pl-16">
                        <p class="text-gray-700 text-lg leading-relaxed mb-4">
                            Required documents for enrollment:
                        </p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-blue-600"></i> Learner Reference Number (LRN)</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-blue-600"></i> PSA Birth Certificate</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-blue-600"></i> Report Card (Form 138)</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-blue-600"></i> Certificate of Good Moral Character</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-blue-600"></i> Two (2) 1x1 ID photos</li>
                        </ul>
                    </div>
                </details>

                <details class="bg-white border border-blue-200 rounded-2xl p-8 group shadow-xl hover:shadow-2xl transition-all duration-300">
                    <summary class="font-bold text-xl text-black cursor-pointer list-none flex justify-between items-center group-hover:text-blue-600 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-laptop text-blue-600 text-xl"></i>
                            </div>
                            <span>Can I enroll online?</span>
                        </div>
                        <span class="text-blue-600 group-open:rotate-180 transition-transform">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </summary>
                    <div class="mt-6 pl-16">
                        <p class="text-gray-700 text-lg leading-relaxed">
                            <strong class="text-blue-600">Yes!</strong> SpenSys supports full online enrollment and verification through the student dashboard. Simply visit our enrollment portal with your LRN and required documents.
                        </p>
                    </div>
                </details>

                <details class="bg-white border border-blue-200 rounded-2xl p-8 group shadow-xl hover:shadow-2xl transition-all duration-300">
                    <summary class="font-bold text-xl text-black cursor-pointer list-none flex justify-between items-center group-hover:text-blue-600 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-headset text-blue-600 text-xl"></i>
                            </div>
                            <span>Need help with enrollment?</span>
                        </div>
                        <span class="text-blue-600 group-open:rotate-180 transition-transform">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </summary>
                    <div class="mt-6 pl-16">
                        <p class="text-gray-700 text-lg leading-relaxed mb-4">
                            Get assistance through multiple channels:
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <i class="bi bi-envelope-fill text-blue-600"></i>
                                <span class="text-gray-700">nnhsenrollment@nnhs.edu.ph</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="bi bi-telephone-fill text-blue-600"></i>
                                <span class="text-gray-700">(054) 288-1234</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="bi bi-chat-dots-fill text-blue-600"></i>
                                <span class="text-gray-700">SpenSys support chat (bottom right)</span>
                            </div>
                        </div>
                    </div>
                </details>
            </div>

            <div class="text-center mt-8 sm:mt-12">
                <div class="bg-white p-6 sm:p-8 rounded-xl sm:rounded-2xl shadow-lg border border-blue-200">
                    <h3 class="text-xl sm:text-2xl font-bold text-black mb-4">Still have questions?</h3>
                    <p class="text-gray-700 mb-6 text-sm sm:text-base">Our enrollment team is here to help you every step of the way.</p>
                    <a href="#contact" class="bg-blue-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-full font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl text-sm sm:text-base">
                        <i class="bi bi-chat-left-text mr-2"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="relative py-8">
        <div class="h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent mx-6 rounded-full shadow-lg"></div>
        <div class="absolute inset-0 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent mx-6 rounded-full blur-sm opacity-50 top-8"></div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="section-odd py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <div class="inline-flex items-center gap-2 mb-6 px-4 sm:px-6 py-3 bg-blue-100 rounded-full border border-blue-200">
                    <i class="bi bi-telephone-fill text-blue-600"></i>
                    <span class="text-blue-700 font-semibold text-sm sm:text-base">Contact Us</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold mb-4 sm:mb-6 text-black text-balance">
                    Get In <span class="text-blue-600">Touch</span>
                </h2>
                <p class="text-gray-700 text-base sm:text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed">
                    Have questions about enrollment or need technical assistance? We're here to help!
                </p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 mb-8 sm:mb-12">
                <!-- Contact Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-blue-200 p-6 sm:p-8">
                        <h3 class="text-xl sm:text-2xl font-bold text-black mb-4 sm:mb-6">Contact Information</h3>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <div class="flex items-start gap-3 sm:gap-4">
                                <div class="w-10 sm:w-12 h-10 sm:h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-envelope-fill text-blue-600 text-lg sm:text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-black mb-1 text-sm sm:text-base">Email</h4>
                                    <a href="mailto:nnhsenrollment@nnhs.edu.ph" class="text-blue-600 hover:text-blue-700 transition text-sm sm:text-base break-all">nnhsenrollment@nnhs.edu.ph</a>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-telephone-fill text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-black mb-1">Phone</h4>
                                    <p class="text-gray-700">(054) 288-1234</p>
                                    <p class="text-gray-700">(054) 288-3758</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-geo-alt-fill text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-black mb-1">Address</h4>
                                    <p class="text-gray-700">San Miguel, Nabua</p>
                                    <p class="text-gray-700">Camarines Sur, Philippines</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-clock-fill text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-black mb-1">Office Hours</h4>
                                    <p class="text-gray-700">Monday - Friday</p>
                                    <p class="text-gray-700">8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 sm:mt-8 pt-4 sm:pt-6 border-t border-gray-200">
                            <h4 class="font-semibold text-black mb-3 sm:mb-4 text-sm sm:text-base">Follow Us</h4>
                            <div class="flex gap-3">
                                <a href="https://www.facebook.com/NabuaNHS" class="w-9 sm:w-10 h-9 sm:h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition">
                                    <i class="bi bi-facebook text-sm sm:text-base"></i>
                                </a>
                                <a href="#" class="w-9 sm:w-10 h-9 sm:h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition">
                                    <i class="bi bi-twitter text-sm sm:text-base"></i>
                                </a>
                                <a href="#" class="w-9 sm:w-10 h-9 sm:h-10 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition">
                                    <i class="bi bi-instagram text-sm sm:text-base"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-blue-200 p-6 sm:p-8">
                        <h3 class="text-xl sm:text-2xl font-bold text-black mb-4 sm:mb-6">Send us a Message</h3>
                        
                        <form class="space-y-4 sm:space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                    <input type="text" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="Your full name">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                                    <input type="email" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="your.email@example.com">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="(09XX) XXX-XXXX">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                                    <select class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                                        <option>Enrollment Inquiry</option>
                                        <option>Technical Support</option>
                                        <option>General Information</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                                <textarea rows="4" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="How can we help you?"></textarea>
                            </div>
                            
                            <button type="submit" class="w-full bg-blue-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg sm:rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl text-sm sm:text-base">
                                <i class="bi bi-send mr-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Map Section -->
            <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-blue-200 overflow-hidden">
                <div class="p-4 sm:p-6 bg-gradient-to-r from-blue-600 to-blue-700">
                    <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-white mb-2">Visit Our Campus</h3>
                    <p class="text-blue-100 text-sm sm:text-base">Find us at San Miguel, Nabua, Camarines Sur</p>
                </div>
                <div class="h-64 sm:h-80 lg:h-96">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3873.8234567890123!2d123.3743712!3d13.4041507!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a199007c2ffd5d%3A0x7d89c41add46359e!2sNNHS%20Senior%20High%20School%20Building!5e0!3m2!1sen!2sph!4v1234567890123!5m2!1sen!2sph" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <div class="relative py-8">
        <div class="h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent mx-6 rounded-full shadow-lg"></div>
        <div class="absolute inset-0 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent mx-6 rounded-full blur-sm opacity-50 top-8"></div>
    </div>

    @include('partials.footer')

    <!-- 🌿 AI CHAT -->
    @include('components.ai-chat')
    @include('components.messenger-chat')
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.getElementById('loadingScreen').style.opacity = '0';
                setTimeout(() => {
                    document.getElementById('loadingScreen').style.display = 'none';
                }, 500);
            }, 2000);
            
            // Scroll animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate');
                    }
                });
            }, { threshold: 0.1 });
            
            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
    </body>
</html>
