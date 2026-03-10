<div>

    



    <p class=" text-md  uppercase">
        select the subject you teaches
    </p>



    <!-- Modal toggle -->

    <?php
        $grade_types = \DB::table('grade_types')->get()->select('id', 'name');
        $teacherSubject = Auth::user()->teachers->pluck('id');
    ?>



    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $grade_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if (isset($component)) { $__componentOriginal1db8c57e729d67f7d4103875cf3230cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1db8c57e729d67f7d4103875cf3230cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::modal.trigger','data' => ['name' => 'edit-profile-'.$grade_type['id']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::modal.trigger'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('edit-profile-'.$grade_type['id'])]); ?>



            <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['class' => 'block text-white cursor-pointer p-24 m-4  min-h-44   bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-zine-700 dark:focus:ring-blue-800','type' => 'button']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'block text-white cursor-pointer p-24 m-4  min-h-44   bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-zine-700 dark:focus:ring-blue-800','type' => 'button']); ?>


                <p class="uppercase font-bold ml-1 mr-1 min-w-38 ">
                    <?php echo e(str_replace('_', ' ', $grade_type['name'])); ?>

                </p>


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



         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1db8c57e729d67f7d4103875cf3230cb)): ?>
<?php $attributes = $__attributesOriginal1db8c57e729d67f7d4103875cf3230cb; ?>
<?php unset($__attributesOriginal1db8c57e729d67f7d4103875cf3230cb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1db8c57e729d67f7d4103875cf3230cb)): ?>
<?php $component = $__componentOriginal1db8c57e729d67f7d4103875cf3230cb; ?>
<?php unset($__componentOriginal1db8c57e729d67f7d4103875cf3230cb); ?>
<?php endif; ?>




        <?php if (isset($component)) { $__componentOriginal8cc9d3143946b992b324617832699c5f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8cc9d3143946b992b324617832699c5f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::modal.index','data' => ['name' => 'edit-profile-'.$grade_type['id']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('edit-profile-'.$grade_type['id'])]); ?>

            <div class="space-y-6">


                <div class="relative p-4 w-full max-w-2xl max-h-full">
                    <!-- Modal content -->
                    <div class="relative bg-white rounded-lg shadow-sm dark:bg-zinc-800">
                        <!-- Modal header -->
                        <div
                            class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                            <h3 class="text-xl uppercase font-semibold text-gray-900 dark:text-white">

                                <?php echo e($grade_type['name']); ?> Duty form
                            </h3>
                       
                        </div>
                        <!-- Modal body -->
                        <div class="p-4 md:p-5 space-y-4">

                            <!--[if BLOCK]><![endif]--><?php if($allSubjects->isEmpty()): ?>
                                

                                
                                <div class=" text-xl font-semibold text-red-600">
                                    No subjects or class available. Please contact the administrator.
                                </div>
                            <?php else: ?>
                                <form action="teacherDutyPost" method="POST">
                                    <!-- Subjects -->

                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>

                                    <p class=" font-medium text-md  my-5 capitalize  "> select the subject you teach</p>

                                    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $allSubjects->where('grade_type_id', $grade_type['id']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            
                                            <!--[if BLOCK]><![endif]--><?php if(is_null($subject->teachers_id)): ?>
                                                <div x-data="{ myValue: '' }"
                                                    class="flex items-center p-3 rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition">
                                                    <input type="checkbox" name="subjects[]"
                                                        :checked="myValue === <?php echo e($subject->id); ?>"
                                                        @change="myValue = $event.target.checked ? <?php echo e($subject->id); ?> : ''"
                                                        :value="myValue" id="subject-<?php echo e($subject->id); ?>"
                                                        class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                                    <label for="subject-<?php echo e($subject->id); ?>"
                                                        class="ml-3 text-gray-700 font-medium">

                                                        <span class=" text-black dark:text-white">

                                                            <?php echo e($subject->name); ?>

                                                        </span>
                                                    </label>
                                                </div>

                                                
                                            <?php elseif(Auth::user()->teachers->pluck('id')->contains($subject->teachers_id)): ?>
                                                <div x-data="{ myValue: <?php echo e($subject->id); ?> }"
                                                    class="flex items-center p-3 rounded-lg border border-green-200 bg-green-50 shadow-sm hover:shadow-md transition">
                                                    <input type="checkbox" name="subjects[]"
                                                        :checked="myValue === <?php echo e($subject->id); ?>"
                                                        @change="myValue = $event.target.checked ? <?php echo e($subject->id); ?> : 67c"
                                                        :value="myValue" id="subject-<?php echo e($subject->id); ?>"
                                                        class="w-5 h-5 text-green-600 rounded border-gray-300 focus:ring-green-500">
                                                    <label for="subject-<?php echo e($subject->id); ?>"
                                                        class="ml-3 text-green-700 font-semibold">
                                                        <?php echo e($subject->name); ?> <span
                                                            class="text-xs text-green-500">(Yours)</span>
                                                    </label>
                                                </div>

                                                
                                            <?php else: ?>
                                                <div
                                                    class="flex items-center p-3 rounded-lg border border-red-200 bg-red-50 shadow-sm">
                                                    <input type="checkbox" disabled id="subject-<?php echo e($subject->id); ?>"
                                                        class="w-5 h-5 text-gray-400 bg-gray-200 rounded border-gray-300 cursor-not-allowed">
                                                    <label for="subject-<?php echo e($subject->id); ?>"
                                                        class="ml-3 text-gray-500">
                                                        <?php echo e($subject->name); ?>

                                                        <span class="text-xs text-red-500">


                                                            (Taken by
                                                            <?php echo e(Str::limit(\App\Models\Teachers::find($subject->teachers_id)->user->first_name, 10, '...')); ?>)
                                                        </span>
                                                    </label>
                                                </div>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </section>


                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['subjects'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

                                    <input type="checkbox" name="subject_teacher_type" hidden
                                        value="<?php echo e($grade_type['name']); ?>" checked id="">


                                    <!-- School class selection -->
                                    <p class="mt-12 text-md capitalize">
                                        If you are a <strong>class teacher</strong>, select the class you handle
                                    </p>

                                    <section class="columns-2 md:columns-2 lg:columns-3">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $schoolClasses->WHERE('grade_type_id', $grade_type['id']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schoolClass): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            
                                            <!--[if BLOCK]><![endif]--><?php if(is_null($schoolClass->teachers_id)): ?>
                                                <div
                                                    class="flex items-center ps-4 border border-gray-200 rounded-sm dark:border-gray-700">
                                                    <input id="class-<?php echo e($schoolClass->id); ?>" type="radio"
                                                        value="<?php echo e($schoolClass->id); ?>" name="schoolClass"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300
                                   focus:ring-blue-500 dark:focus:ring-blue-600
                                   dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                    <label for="class-<?php echo e($schoolClass->id); ?>"
                                                        class="w-full py-4 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                        <?php echo e($schoolClass->name); ?>

                                                    </label>
                                                </div>

                                                
                                            <?php elseif(Auth::user()->teachers->pluck('id')->contains($subject->teachers_id)): ?>
                                                <divk
                                                    class="flex items-center ps-4 border bg-gray-900/35 border-gray-200 rounded-sm dark:border-gray-700">
                                                    <input id="class-<?php echo e($schoolClass->id); ?>" type="radio"
                                                        value="<?php echo e($schoolClass->id); ?>" name="schoolClass" disabled
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300">
                                                    <label for="class-<?php echo e($schoolClass->id); ?>"
                                                        class="w-full py-4 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                        <?php echo e($schoolClass->name); ?>

                                                        <?php echo e(\App\Models\Teachers::find($schoolClass->teachers_id)->user->first_name); ?>

                                                    </label>
                                                </divk>
                                            <?php else: ?>
                                                <div
                                                    class="flex items-center ps-4 border bg-gray-900/35 border-gray-200 rounded-sm dark:border-gray-700">
                                                    <input id="class-<?php echo e($schoolClass->id); ?>" type="radio"
                                                        value="<?php echo e($schoolClass->id); ?>" name="schoolClass"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300">
                                                    <label for="class-<?php echo e($schoolClass->id); ?>"
                                                        class="w-full py-4 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                        <?php echo e($schoolClass->name); ?>

                                                        <?php echo e(\App\Models\Teachers::find($schoolClass->teachers_id)->user->first_name); ?>

                                                    </label>
                                                </div>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </section>

                                    <div
                                        class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                                               </div>
                                    <div class="flex">
                                        <?php if (isset($component)) { $__componentOriginal4a4f7aa062a095c651c2f80bb685a42a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a4f7aa062a095c651c2f80bb685a42a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::spacer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::spacer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4a4f7aa062a095c651c2f80bb685a42a)): ?>
<?php $attributes = $__attributesOriginal4a4f7aa062a095c651c2f80bb685a42a; ?>
<?php unset($__attributesOriginal4a4f7aa062a095c651c2f80bb685a42a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4a4f7aa062a095c651c2f80bb685a42a)): ?>
<?php $component = $__componentOriginal4a4f7aa062a095c651c2f80bb685a42a; ?>
<?php unset($__componentOriginal4a4f7aa062a095c651c2f80bb685a42a); ?>
<?php endif; ?>

                                        <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['type' => 'submit','variant' => 'primary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'primary']); ?>Save changes <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580)): ?>
<?php $attributes = $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580; ?>
<?php unset($__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc04b147acd0e65cc1a77f86fb0e81580)): ?>
<?php $component = $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580; ?>
<?php unset($__componentOriginalc04b147acd0e65cc1a77f86fb0e81580); ?>
<?php endif; ?>
                                    </div>
                                </form>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        </div>
                        <!-- Modal footer -->
                    </div>
                </div>



            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8cc9d3143946b992b324617832699c5f)): ?>
<?php $attributes = $__attributesOriginal8cc9d3143946b992b324617832699c5f; ?>
<?php unset($__attributesOriginal8cc9d3143946b992b324617832699c5f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8cc9d3143946b992b324617832699c5f)): ?>
<?php $component = $__componentOriginal8cc9d3143946b992b324617832699c5f; ?>
<?php unset($__componentOriginal8cc9d3143946b992b324617832699c5f); ?>
<?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->







</div>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/teacher/teacher-duty.blade.php ENDPATH**/ ?>