<div>
    <!--[if BLOCK]><![endif]--><?php if(session('status')): ?>
        <?php echo e(session('status')); ?>

    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <div class="pt-2 bg-mute">

        max score is 50% percent for both class score and exams score
    </div>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-zinc-500 dark:text-zinc-400">
            <thead class="text-xs text-zinc-700 uppercase bg-zinc-50 dark:bg-zinc-700 dark:text-zinc-400">
            <tr>
                <th scope="col" class="px-6 py-3 pe-20">Student Name</th>
                <th scope="col" class="px-6 py-3">Class Score</th>
                <th scope="col" class="px-6 py-3">Exams Score</th>
                <th scope="col" class="px-3 py-3">Status</th>
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php
                $maleStudents = $students->filter(fn($s) => strtolower($s->gender) === 'male');
                $femaleStudents = $students->filter(fn($s) => strtolower($s->gender) === 'female');
            ?>

            
            <tr>
                <td colspan="5" class="px-6 py-3 font-bold bg-blue-500/20 text-zinc-900 dark:text-white  sticky-top dark:bg-zinc-800">
                    Male Students
                </td>
            </tr>

            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $maleStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="bg-white border-b dark:bg-zinc-800 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-600"
                    x-data="{ updated: false }"
                    x-on:score-updated.window="
                            if ($event.detail.id === <?php echo e($value->id); ?>) {
                                updated = true;
                                setTimeout(() => updated = false, 2000);
                            }
                        ">
                    <td class="px-6 py-4 font-semibold text-zinc-900 dark:text-white capitalize">
                        <?php echo e($value->last_name . ' ' . $value->first_name . ' ' . $value->other_name); ?>

                    </td>

                    
                    <td class="px-6 py-4">
                        <div class="relative flex items-center max-w-[8rem]">
                            <input type="number" max="50"
                                   id="class-<?php echo e($value->id); ?>"
                                   value="<?php echo e($value->class_score); ?>"
                                   wire:change="updateScore(<?php echo e($value->id); ?>, 'class_score', $event.target.value)"
                                   class="bg-zinc-50 border border-zinc-300 h-8 text-center w-full text-sm dark:bg-zinc-700 dark:border-zinc-600" />
                        </div>
                    </td>

                    
                    <td class="px-6 py-4">
                        <div class="relative flex items-center max-w-[8rem]">
                            <input type="number" max="50"
                                   id="exam-<?php echo e($value->id); ?>"
                                   value="<?php echo e($value->exams_score); ?>"
                                   wire:change="updateScore(<?php echo e($value->id); ?>, 'exams_score', $event.target.value)"
                                   class="bg-zinc-50 border border-zinc-300 h-8 text-center w-full text-sm dark:bg-zinc-700 dark:border-zinc-600" />
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                             :class="updated ? 'bg-green-500' : 'bg-amber-500'"></div>
                    </td>

                    <td class="px-6 py-4">
                        <button wire:click="$refresh"
                                class="font-medium text-red-600 dark:text-red-500 hover:underline">
                            Update
                        </button>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

            
            <tr>
                <td colspan="5" class="px-6 py-3 font-bold text-zinc-900 dark:text-white bg-rose-500/20 dark:bg-zinc-800">
                    Female Students
                </td>
            </tr>

            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $femaleStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="bg-white border-b dark:bg-zinc-800 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-600"
                    x-data="{ updated: false }"
                    x-on:score-updated.window="
                            if ($event.detail.id === <?php echo e($value->id); ?>) {
                                updated = true;
                                setTimeout(() => updated = false, 2000);
                            }
                        ">
                    <td class="px-6 py-4 font-semibold text-zinc-900 dark:text-white capitalize">
                        <?php echo e($value->last_name . ' ' . $value->first_name . ' ' . $value->other_name); ?>

                    </td>

                    
                    <td class="px-6 py-4">
                        <div class="relative flex items-center max-w-[8rem]">
                            <input type="number" max="50"
                                   id="class-<?php echo e($value->id); ?>"
                                   value="<?php echo e($value->class_score); ?>"
                                   wire:change="updateScore(<?php echo e($value->id); ?>, 'class_score', $event.target.value)"
                                   class="bg-zinc-50 border border-zinc-300 h-8 text-center w-full text-sm dark:bg-zinc-700 dark:border-zinc-600" />
                        </div>
                    </td>

                    
                    <td class="px-6 py-4">
                        <div class="relative flex items-center max-w-[8rem]">
                            <input type="number" max="50"
                                   id="exam-<?php echo e($value->id); ?>"
                                   value="<?php echo e($value->exams_score); ?>"
                                   wire:change="updateScore(<?php echo e($value->id); ?>, 'exams_score', $event.target.value)"
                                   class="bg-zinc-50 border border-zinc-300 h-8 text-center w-full text-sm dark:bg-zinc-700 dark:border-zinc-600" />
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                             :class="updated ? 'bg-green-500' : 'bg-amber-500'"></div>
                    </td>

                    <td class="px-6 py-4">
                        <button wire:click="$refresh"
                                class="font-medium text-red-600 dark:text-red-500 hover:underline">
                            Update
                        </button>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </tbody>
        </table>

        
        <div class="mt-4 hidden">
            <?php echo e($students->links()); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/scores/paginate-scores.blade.php ENDPATH**/ ?>