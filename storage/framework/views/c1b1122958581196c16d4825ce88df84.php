 <?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => __('MasterClass')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('MasterClass'))]); ?>




































    <div>
        <form method="post"  action="<?php echo e(route('generatePdfF')); ?>">

            <?php echo csrf_field(); ?>
            <input  type="number" hidden     name="schooolclasses"

                   value="<?php echo e($schoolclasses->id); ?>">

            <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['type' => 'submit','variant' => 'primary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'primary']); ?>
                Generate pdf
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580)): ?>
<?php $attributes = $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580; ?>
<?php unset($__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc04b147acd0e65cc1a77f86fb0e81580)): ?>
<?php $component = $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580; ?>
<?php unset($__componentOriginalc04b147acd0e65cc1a77f86fb0e81580); ?>
<?php endif; ?>

            <div wire:loading wire:target="generatePdfF">
                Generating PDF...
            </div>

        </form>
    </div>




























    

















































<?php echo '<div style="page-break-after: always;"></div>'; ?>





<div class=" bg-white min-h-screen font-sans antialiased mx-auto  box-content content-center ">
    <?php if(isset($students)): ?>
        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        
            <div class="bg-white border-2 max-h-[70.125rem]   p-8 mb-8 max-w-4xl mx-auto rounded-lg  items-center">
                <!-- Header Section -->
                <div class="flex items-center mb-8">
                    <div class="flex-shrink-0 mr-6">
                        <img src="<?php echo e(asset('storage/' . $schoolclasses->schools->logo)); ?>" alt="School Logo" class="h-32 w-auto object-contain">
                    </div>
                    <div class="flex-1 text-center sm:text-left">
                        <h1 class="text-4xl  font-extrabold text-blue-800 tracking-wider uppercase">
                            <?php echo e($schoolclasses->schools->name); ?>

                        </h1>
                        <p class="text-lg text-zinc-600 mt-2  uppercase text-center   font-extrabold  ">
                            End of term report card
                        </p>
                    </div>
                </div>

                <!-- Student Information Table -->
                <div class="border border-zinc-300 rounded-lg overflow-hidden mb-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2">
                        <div class="flex items-center p-4 border-b border-zinc-300 sm:border-r">
                            <span class="font-bold text-sm text-blue-700 w-24">NAME:</span>
                            <span class="text-sm font-semibold text-zinc-900 capitalize"><?php echo e($student['first_name']); ?> <?php echo e($student['last_name']); ?></span>
                        </div>
                        <div class="flex items-center p-4 border-b border-zinc-300">
                            <span class="font-bold text-sm text-blue-700 w-24">SCHOOL YEAR:</span>
                            <span class="text-sm text-zinc-900">2023-2024</span>
                        </div>
                        <div class="flex items-center p-4 border-b border-zinc-300 sm:border-r">
                            <span class="font-bold text-sm text-blue-700 w-24">POSITION:</span>
                            <span class="text-sm text-zinc-900">
                            <?php echo e(ordinal($student['position'])); ?>


                            </span>
                        </div>
                        <div class="flex items-center p-4 border-b border-zinc-300">
                            <span class="font-bold text-sm text-blue-700 w-24">TERM:</span>
                            <span class="text-sm text-zinc-900">  1 <span class=" align-super-">st</span> Term  </span>
                        </div>
                        <div class="flex items-center p-4 border-b border-zinc-300 sm:border-b-0 sm:border-r">
                            <span class="font-bold text-sm text-blue-700 w-24"> NO. ON ROLL:</span>
                            <span class="text-sm text-zinc-900"> </span>
                        </div>
                        <div class="flex items-center p-4 border-b border-zinc-300 sm:border-b-0">
                            <span class="font-bold text-sm text-blue-700 w-24">DATE OF  VACATION :</span>
                            <span class="text-sm text-zinc-900"><?php echo e(now()->format('F j, Y')); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Subject Scores Table -->
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg mb-6">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 font-black border-4 border-black/10  ">
                        <thead class="text-xs  uppercase text-black border-2 border-b-black ">
                            <tr>
                                <th scope="col" class="px-6 py-3 border-e-3 bg-gray-50 border-black-100  ">
                                    Subject
                                </th>
                                <th scope="col" class="px-6 py-3 border-e-3 ">
                                    Exams Score (50%)
                                </th>
                                <th scope="col" class="px-6 py-3 border-e-3 bg-gray-50 ">
                                    Class Score (50%)
                                </th>
                                <th scope="col" class="px-6 py-3 border-e-3 bg-gray-50 ">
                                    Total
                                </th>
                                <th scope="col" class="px-6 py-3 border-e-3 bg-gray-50 ">
                                    Grade
                                </th>
                                <th scope="col" class="px-6 py-3 border-e-3 bg-gray-50 ">
                                    REMARKS
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $student['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <tr class="border-b  border-gray-400">
                                    <th scope="row" class="px-6 py-4  whitespace-nowrap bg-gray-50  uppercase text-black   font-semibold  border-e-2 border-gray-400 ">
                                        <?php echo e($subject['name']); ?>

                                    </th>
                                    <td class="px-6 py-4 text-center  border-e-1 border-black-100">
                                        <?php echo e($subject['exams_score'] ?? '-'); ?>

                                    </td>
                                    <td class="px-6 py-4   text-center  border-e-1 border-black-100">
                                        <?php echo e($subject['class_score'] ?? '-'); ?>

                                    </td>
                                    <td class="px-6 py-4  uppercase  border-e-1 border-black-100 ">
                                        <?php echo e($subject['class_score'] +  $subject['exams_score'] ?? '-'); ?>

                                    </td>
                                    <td class="px-6 py-4   text-center  border-e-1 border-black-100">

                                      <?php
                                          $key='';
                                          $total = $subject['class_score'] +  $subject['exams_score'] ;
                                          foreach ($gradeMarks ['scores_marks'] as $key => $value) {
                                         if ($total>$value) {

                                          $grade = $key;
                                          echo $grade;
                                            break;


                                         }
                                          }

                                      ?>
                                    </td>
                                    <td class="px-6 py-4 bg-gray-50  text-center  border-e-1 border-gray-400  uppercase">
                                        <?php echo e($gradeMarks['remarks'][ $key]); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Additional Information Section -->
                <div class="grid grid-cols-1 sm:grid-cols-2 border border-zinc-300 rounded-lg overflow-hidden capitalize">
                    <div class="p-4 border-b border-zinc-300 sm:border-r">
                        <span class="font-bold text-sm text-blue-700 w-24"> Total ATTENDANCE:</span>
                        <span class="text-lg text-black 0 ms-1 "> <?php echo e($student['attendance']?? ''); ?></span>
                    </div>
                    <div class="p-4 border-b border-zinc-300 sm:border-b-0">
                        <span class="font-bold text-sm text-blue-700 w-24 uppercase">interest:</span>
                        <span class="text-lg text-black 0 ms-1 "> <?php echo e($student['interest']?? ''); ?></span>
                    </div>
                    <div class="p-4 border-b border-zinc-300 sm:border-b-1">
                        <span class="font-bold text-sm text-blue-700 w-24 uppercase">attitude :</span>
                        <span class="text-lg text-black 0 ms-1 "> <?php echo e($student['attitude']?? ''); ?></span>
                    </div>
                    <div class="p-4 border-b border-zinc-300 sm:border-b-0">
                        <span class="font-bold text-sm text-blue-700 w-24 uppercase">conduct:</span>
                        <span class="text-lg text-black 0 ms-1 "> <?php echo e($student['conduct']?? ''); ?></span>
                    </div>
                </div>

                <!-- Footer Section -->
                <div class="flex flex-col sm:flex-row justify-between items-center mt-2 text-sm text-zinc-600">
                    
                    
                </div>
            </div>
            <?php echo '<div style="page-break-after: always;"></div>'; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>








  <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/scores/masterscore.blade.php ENDPATH**/ ?>