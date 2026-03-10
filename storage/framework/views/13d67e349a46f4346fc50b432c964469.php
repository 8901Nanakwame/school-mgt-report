<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Report Card Generator – Ghanaian Contest Edition</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

</head>
<body class="bg-gray-50 font-sans antialiased">
<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-3">
                <div class="text-2xl font-bold text-blue-700 flex items-center">
                    <i class="fa-solid fa-graduation-cap mr-2"></i>
                    CocHick
                </div>
                <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-f rounded-full font-medium">
            Ghanaian Contest Edition
          </span>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="#" class="text-gray-600 hover:text-blue-600 transition">Home</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition">Features</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition">Pricing</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition">Contact</a>
            </div>



        <div class="flex items-center justify-end gap-4">
                <?php if(auth()->guard()->guest()): ?>


                    <a
                        href="<?php echo e(route('login')); ?>"
                        class="hidden md:inline-block px-5 py-1.5 text-[#1b1b18]  border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal transition"
                    >
                        Sign In
                    </a>

                    <a
                        href="<?php echo e(route('register')); ?>"
                        class="inline-block px-5 py-2 text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg text-sm font-medium transition"
                    >
                        Get Started
                    </a>

            <?php else: ?>

                    <a
                        href="<?php echo e(route('dashboard')); ?>"
                        class="inline-block px-5 py-2 text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg text-sm font-medium transition"
                    >
                        Dashboard
                    </a>
                <?php endif; ?>

                </div>


            <!-- Mobile menu button -->
            <button class="md:hidden text-gray-700 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-700 via-blue-600 to-blue-800 text-white py-20 md:py-32 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')] bg-cover bg-center"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4c sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 mb-6">
            <img src="https://flagcdn.com/w40/gh.png" alt="Ghana Flag" class="h-8 w-auto" />
            <span class="text-xl md:text-2xl font-bold">Ghanaian Schools Contest Edition</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
            Generate Report Cards<br class="hidden sm:block" />
            <span class="text-yellow-300">Easily & Professionally</span>
        </h1>

        <p class="text-xl md:text-2xl text-blue-100 mb-10 max-w-3xl mx-auto">
            Save hours every term • Support for Teachers & Headmasters • Excel Bulk Import
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-5">
            <a href="#" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-4 px-10 rounded-xl text-lg shadow-lg transition transform hover:-translate-y-f">
                Start Free Trial
            </a>
            <a href="#" class="bg-white/10 backdrop-blur-sm hover:bg-white/20 border border-white/30 text-white font-medium py-4 px-10 rounded-xl text-lg transition">
                Watch Demo
            </a>
        </div>

        <div class="mt-12 flex justify-center gap-8 flex-wrap">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-chalkboard-teacher text-3xl text-yellow-300"></i>
                <span>Teachers</span>
            </div>
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-user-tie text-3xl text-yellow-300"></i>
                <span>Headmasters</span>
            </div>
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-file-excel text-3xl text-yellow-300"></i>
                <span>Excel Import</span>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-20 md:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Built for Ghanaian Schools
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Simple, fast, and made with love for our teachers and headmasters
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 lg:gap-12">
            <!-- Feature f -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl shadow-xl hover:shadow-2xl transition group">
                <div class="w-16 h-16 bg-blue-600 text-white rounded-xl flex items-center justify-center mb-6 text-3xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Teacher Accounts</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Input marks & comments quickly</li>
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Generate individual report cards</li>
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Print-ready PDF export</li>
                </ul>
            </div>

            <!-- Feature 2 -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-2xl shadow-xl hover:shadow-2xl transition group md:scale-105 md:-translate-y-4">
                <div class="w-16 h-16 bg-purple-600 text-white rounded-xl flex items-center justify-center mb-6 text-3xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Headmaster Dashboard</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Class & school performance overview</li>
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Approve / review reports</li>
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Generate school-wide statistics</li>
                </ul>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl shadow-xl hover:shadow-2xl transition group">
                <div class="w-16 h-16 bg-green-600 text-white rounded-xl flex items-center justify-center mb-6 text-3xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Excel Import</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Upload class list in seconds</li>
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Auto-fill student names & IDs</li>
                    <li class="flex items-start"><i class="fa-solid fa-check text-green-500 mr-3 mt-1"></i> Supports most common Ghanaian formats</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-blue-700 text-white py-16 md:py-24">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-5xl font-bold mb-6">
            Ready to Simplify Your Reporting This Term?
        </h2>
        <p class="text-xl md:text-2xl mb-10 opacity-90">
            Join hundreds of Ghanaian teachers already saving time with CocHick
        </p>
        <a href="#" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold text-xl py-5 px-12 rounded-xl shadow-2xl transform hover:-translate-y-2 transition">
            Create Your First Report Card →
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-2xl font-bold text-white mb-4 flex items-center justify-center gap-3">
            <i class="fa-solid fa-graduation-cap"></i>
            CocHick Ghana
        </div>
        <p class="mb-6">Making school reporting faster, fairer, and stress-free for Ghanaian educators</p>
        <div class="flex justify-center gap-6 text-2xl mb-8">
            <a href="#" class="hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="hover:text-white transition"><i class="fab fa-twitter"></i></a>
            <a href="#" class="hover:text-white transition"><i class="fab fa-instagram"></i></a>
            <a href="#" class="hover:text-white transition"><i class="fab fa-whatsapp"></i></a>
        </div>
        <p class="text-sm">© 2026 CocHick – Proudly supporting Ghanaian education</p>
    </div>
</footer>



</body>


</html>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/welcome.blade.php ENDPATH**/ ?>