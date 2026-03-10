<section class="min-h-screen bg-[#0f172a] text-slate-200 font-sans p-6 lg:p-10">
    <header class="max-w-7xl mx-auto flex justify-between items-center mb-10">
        <h1 class="text-2xl font-bold text-white tracking-tight">School Report System: Teacher & Class Overview</h1>
        <div class="flex items-center space-x-5">
            <button class="relative p-2 text-slate-400 hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-[#0f172a]"></span>
            </button>
            <div class="flex items-center space-x-3 ">
                <img src="https://ui-avatars.com/api/?name=Head+Master&background=3b82f6&color=fff" alt="Profile" class="w-10 h-10 rounded-full border-2 border-slate-700">
            </div>
        </div>

         <div class="" >

         </div>
    </header>

    <div class="max-w-7xl mx-auto n ">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-[#1e293b] p-6 rounded-2xl border border-slate-800 flex items-center space-x-4 shadow-lg">
                <div class="p-3 bg-blue-500/10 rounded-xl text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width=1"24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Teachers:</p>
                    <p class="text-2xl font-bold text-white"><?php echo e($totalteachers->count()); ?></p>
                </div>
            </div>

            <div class="bg-[#1e293b] p-6 rounded-2xl border border-slate-800 flex items-center space-x-4 shadow-lg">
                <div class="p-3 bg-orange-500/10 rounded-xl text-orange-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Students:</p>
                    <p class="text-2xl font-bold text-white"><?php echo e($totalStudent); ?></p>
                </div>
            </div>

            <div class="bg-[#1e293b] p-6 rounded-2xl border border-slate-800 flex items-center space-x-4 shadow-lg">
                <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-plus"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Avg Class Size:</p>
                    <p class="text-2xl font-bold text-white">45</p>
                </div>
            </div>

            <div class="bg-[#1e293b] p-6 rounded-2xl border border-slate-800 flex items-center space-x-4 shadow-lg">
                <div class="p-3 bg-purple-500/10 rounded-xl text-purple-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-grid"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Classes:</p>
                    <p class="text-2xl font-bold text-white"><?php echo e(count($classInfo)); ?></p>
                </div>
            </div>
        </div>

        
        <div class="mb-8 bg-[#1e293b] rounded-2xl border border-slate-800 overflow-hidden shadow-lg">
            <button class="flex items-center justify-between w-full p-6 text-left hover:bg-slate-800/50 transition-all" onclick="document.getElementById('teacher-list-content').classList.toggle('hidden')">
                <h3 class="text-lg font-semibold text-white">List of Teachers (Quick Access)</h3>
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div id="teacher-list-content" class="hidden p-6 pt-0 border-t border-slate-800">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $totalteachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center space-x-2 p-2 bg-[#0f172a] rounded-lg border border-slate-700/50">
                            <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                            <span class="text-sm font-medium text-slate-300"><?php echo e($teacher->user->first_name); ?> <?php echo e($teacher->user->last_name); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
        </div>

        <div class="bg-[#1e293b] rounded-2xl border border-slate-800 overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h2 class="text-lg font-semibold text-white">Teacher & Class Assignment Details</h2>
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input type="text" placeholder="Search..." class="bg-[#0f172a] border border-slate-700 rounded-lg py-2 pl-10 pr-4 text-sm text-slate-200 focus:ring-2 focus:ring-blue-500 w-64 outline-none">
                    </div>
                    <button class="bg-[#0f172a] border border-slate-700 rounded-lg py-2 px-4 text-sm flex items-center hover:bg-slate-800 transition-colors">Filters</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#0f172a]/50 text-slate-500 text-xs uppercase tracking-widest border-b border-slate-800">
                        <tr>
                            <th class="px-8 py-5 font-bold">Teacher Name</th>
                            <th class="px-8 py-5 font-bold">Assigned Class</th>
                            <th class="px-8 py-5 font-bold text-center">Population</th>
                            <th class="px-8 py-5 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $classInfo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-8 py-5 text-sm font-semibold text-slate-200">
                                <?php echo e($info['teacher'] == 'No Teacher Assigned' ? 'Unassigned' : $info['teacher']); ?>

                            </td>
                            <td class="px-8 py-5 text-sm text-slate-400">
                                <?php echo e($info['schoolclasses_name']); ?>

                            </td>
                            <td class="px-8 py-5 text-sm text-slate-400 text-center">
                                <span class="bg-slate-900 px-3 py-1 rounded-md ">
                                    <?php echo e($info['studentTotal']); ?>

                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <!--[if BLOCK]><![endif]--><?php if($info['teacher'] == 'No Teacher Assigned'): ?>
                                    <span class="inline-flex items-center px-3 py-1  text-[11px] font-bold bg-red-500/10 text-red-500  border-red-500/20 uppercase">
                                        <span class="w-1.5 h-1.5  bg-red-500 mr-2"></span>
                                        Unassigned
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-3 py-1  text-[11px] font-bold bg-emerald-500/10 text-emerald-500  border-emerald-500/20 uppercase">
                                        <span class="w-1.5 h-1.5  bg-emerald-500 mr-2"></span>
                                        Assigned
                                    </span>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/dashboard/headmaster.blade.php ENDPATH**/ ?>