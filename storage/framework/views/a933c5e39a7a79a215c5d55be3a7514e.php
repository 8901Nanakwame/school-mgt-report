<div>
    <form wire:submit.prevent="indexForm" class="space-y-8">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $gradeMarks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gradeMark): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="grade-scale mb-8"
                 wire:key="scale-<?php echo e($gradeMark->id); ?>"
                 x-data="{ max: <?php echo e($gradeMark->max); ?> }"
                 data-max="<?php echo e($gradeMark->max); ?>"
                 x-init="initScale($el)">

                 

                <h3 class="font-bold text-lg text-gray-800 dark:text-gray-100 mb-3">
                    
                    
                </h3>
                 
                <h3 class="font-bold text-lg text-gray-800 dark:text-gray-100 mb-3">
                    Scale ID: <?php echo e($gradeMark->id); ?> (Max: <?php echo e($gradeMark->max); ?>)
                </h3>

                <table class="min-w-full table-auto border-collapse border border-gray-300 dark:border-zinc-600">
                    <thead class="bg-gray-100 dark:bg-zinc-800">
                        <tr>
                            <th class="border px-4 py-2">Grade</th>
                            <th class="border px-4 py-2">Min Mark</th>
                            <th class="border px-4 py-2">Range</th>
                            <th class="border px-4 py-2">Remark</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-zinc-700">
                        <?php
                            $sorted = collect($gradeMark->scores_marks)->sortDesc();
                        ?>

                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $sorted; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter => $min): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $bind = "grades.{$gradeMark->id}.{$letter}";
                            ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800 transition">
                                <td class="border px-4 py-2 text-center font-semibold">
                                    <?php echo e($letter); ?>

                                </td>

                                <td class="border px-4 py-2 text-center">
                                    <input
                                        type="number"
                                        wire:model.live="<?php echo e($bind); ?>"
                                        min="0"
                                        max="<?php echo e($gradeMark->max); ?>"
                                        step="1"
                                        class="w-20 text-center min-mark border-gray-300 dark:border-zinc-600 bg-gray-50 dark:bg-zinc-800 text-gray-900 dark:text-gray-100 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-1
                                               <?php $__errorArgs = [$bind];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    >
                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = [$bind];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                </td>

                                <td class="border px-4 py-2 text-center range-cell text-gray-700 dark:text-gray-300"></td>

                                <td class="border px-4 py-2">
                                    <?php echo e($gradeMark->remarks[$letter] ?? '—'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </tbody>
                </table>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

        <div class="pt-6 border-t border-gray-300 dark:border-zinc-600">
            <button type="submit"
                    wire:loading.attr="disabled"
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition disabled:opacity-50">
                <span wire:loading.remove>Save Changes</span>
                <span wire:loading>Saving…</span>
            </button>
        </div>

        <!--[if BLOCK]><![endif]--><?php if(session('message')): ?>
            <div class="mt-4 p-3 bg-green-100 text-green-800 rounded">
                <?php echo e(session('message')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </form>

    
    <script>
    function initScale(el) {
        // Get max safely (from Alpine or dataset)
        const alpineData = el.__x?.$data || {};
        const max = parseInt(alpineData.max ?? el.dataset.max ?? 100);
        const rows = Array.from(el.querySelectorAll('tbody tr'));

        const update = () => {
            const markData = rows.map(row => {
                const input = row.querySelector('.min-mark');
                const grade = row.querySelector('td:first-child').textContent.trim();
                const minMark = parseInt(input.value) || 0;
                return { row, grade, minMark, input };
            });

            // Sort descending (A highest first)
            const sorted = [...markData].sort((a, b) => b.minMark - a.minMark);
            let conflict = false;
            const usedRanges = [];

            // Reset all
            markData.forEach(item => {
                item.input.classList.remove('!border-red-500');
                const rangeCell = item.row.querySelector('.range-cell');
                rangeCell.classList.remove('text-red-600', 'font-bold');
                rangeCell.textContent = '';
            });

            // Loop and build ranges
            sorted.forEach((item, i) => {
                const lower = item.minMark;
                const upper = i === 0 ? max : sorted[i - 1].minMark - 1;
                const rangeCell = item.row.querySelector('.range-cell');

                // Detect overlap
                let hasOverlap = false;
                for (const prev of usedRanges) {
                    if (
                        (lower <= prev.upper && lower >= prev.lower) ||
                        (upper <= prev.upper && upper >= prev.lower) ||
                        (lower < prev.lower && upper > prev.upper)
                    ) {
                        hasOverlap = true;
                        break;
                    }
                }

                if (hasOverlap || lower > upper) {
                    conflict = true;
                    item.input.classList.add('!border-red-500');
                    rangeCell.textContent = '⚠ Conflict';
                    rangeCell.classList.add('text-red-600', 'font-bold');
                } else {
                    // ✅ Correct range
                    rangeCell.textContent = `${lower} - ${upper}`;
                    usedRanges.push({ lower, upper });
                }
            });

            // Only alert when conflict found
            // if (conflict) {
            //     alert('⚠ Invalid range detected! Please fix overlapping or reversed values.');
            // }
        };

        // Initial display
        update();

        // Update dynamically when values change
        el.addEventListener('input', update);

        // Re-run after Livewire re-renders
        Livewire.hook('morph.updated', update);
    }
    </script>
</div>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/grade/index-grade-marks.blade.php ENDPATH**/ ?>