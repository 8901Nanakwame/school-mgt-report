<section class="max-w-5xl mx-auto p-6 bg-[#0f172a] text-slate-200 rounded-2xl border border-slate-800 shadow-2xl">
    
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xs font-black uppercase tracking-[0.2em] text-sky-500 mb-1">Teacher Portal</h2>
            <h1 class="text-2xl font-bold text-white">
                Welcome back, <span class="text-sky-400"><?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?></span>
            </h1>
        </div>
        <div class="flex items-center space-x-2 text-slate-500 text-sm italic">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>Academic Session 2025/2026</span>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-[#1e293b] border border-slate-800 p-6 rounded-2xl hover:border-sky-500/40 transition-all group shadow-lg">
            <div class="flex items-center space-x-4 mb-4">
                <div class="p-3 bg-sky-500/10 rounded-xl text-sky-500 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Class Teacher Responsibilities</h3>
            </div>

            <div class="space-y-2">
                <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between p-3 bg-[#0f172a] rounded-xl border border-slate-700/50">
                        <span class="text-white font-semibold capitalize"><?php echo e($sub->name); ?></span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 font-bold uppercase">Active</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-slate-500 text-sm italic">No class teacher role assigned.</p>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>

        <div class="bg-[#1e293b] border border-slate-800 p-6 rounded-2xl hover:border-purple-500/40 transition-all group shadow-lg">
            <div class="flex items-center space-x-4 mb-4">
                <div class="p-3 bg-purple-500/10 rounded-xl text-purple-500 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Assigned Teaching Subjects</h3>
            </div>

            <div class="flex flex-wrap gap-2">
                <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <span class="px-4 py-2 bg-[#0f172a] text-slate-200 text-sm font-medium rounded-lg border border-slate-700 hover:border-purple-500 transition-colors capitalize">
                        <?php echo e($sub->name); ?>

                    </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-slate-500 text-sm italic">No subjects currently assigned.</p>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>

    </div>
</section><?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/dashboard/teacher.blade.php ENDPATH**/ ?>