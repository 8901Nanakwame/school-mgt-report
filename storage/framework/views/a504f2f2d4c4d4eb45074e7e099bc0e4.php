<div>












    <div class="relative overflow-x-auto shadow-md sm:rounded-lg  max-w-7xl">
        <table class="w-full text-sm text-left text-zinc-500 dark:text-zinc-400 capitalize relative">
            <thead class="text-xs uppercase bg-zinc-50 dark:bg-zinc-700 dark:text-zinc-300 ">
                <tr class="">
                    <th scope="col" class="px-6 py-3">Last Name</th>
                    <th scope="col" class="px-6 py-3">First Name</th>
                    <th scope="col" class="px-6 py-3">Other Name</th>
                    <th scope="col" class="px-6 py-3">Gender</th>
                    <th scope="col" class="px-6 py-3 text-center">Edit</th>
                    <th scope="col" class="px-6 py-3 text-center">Delete</th>
                </tr>
            </thead>

            <tbody>
                
                <?php
                    $maleStudents = $students->filter(fn($s) => strtolower($s['gender']) === 'male');
                    $femaleStudents = $students->filter(fn($s) => strtolower($s['gender']) === 'female');
                ?>

                
                <tr class="bg-blue-100 dark:bg-zinc-600">
                    <td colspan="6" class="px-6 py-2 font-semibold text-blue-700 dark:text-white">
                        MALE STUDENTS
                    </td>
                </tr>

                <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $maleStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr
                        class="bg-white border-b dark:bg-zinc-800 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition">
                        <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white">
                            <?php echo e($student['last_name']); ?>

                        </td>
                        <td class="px-6 py-4">
                            <?php echo e($student['first_name']); ?>

                        </td>
                        <td class="px-6 py-4">
                            <?php echo e($student['other_name']); ?>

                        </td>
                        <td class="px-6 py-4">



                            <!-- Modal toggle -->
                            <button data-modal-target="details-modal-<?php echo e($student['id']); ?>"
                                data-modal-toggle="details-modal-<?php echo e($student['id']); ?>"
                                class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                                type="button">
                                details
                            </button>

                            <style>
                                .detailsStuden input,
                                textarea:focus {
                                    color: black;
                                    font-size: large;
                                }
                            </style>
                            <!-- Main modal -->
                            <div id="details-modal-<?php echo e($student['id']); ?>" tabindex="-1" aria-hidden="true"
                                class="hidden detailsStuden  overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <!-- Modal content -->
                                    <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">

                                        <!-- Modal body -->
                                        <form id="detailsStudent" wire:submit="detailsStudent(<?php echo e($student['id']); ?>)"
                                            >

                                            <!-- Modal Overlay -->
                                            <div class=" bg-black/40 flex justify-center items-center p-4 z-50">

                                                <!-- Modal Box -->
                                                <div
                                                    class="bg-white dark:bg-zinc-800 rounded-xl shadow-xl w-full max-w-xl p-6 relative">

                                                    <h2
                                                        class="text-xl font-semibold mb-5 text-zinc-900 dark:text-white">
                                                        Student Conduct Form
                                                    </h2>
                                                    <p class=" text-lg  mb-2 ">
                                                        <?php echo e($student['first_name']); ?> <?php echo e($student['last_name']); ?>

                                                    </p>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                                  
                                                        <!-- Attendance -->
                                                        <div>
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Attendance</label>

                                                            <?php if (isset($component)) { $__componentOriginal26c546557cdc09040c8dd00b2090afd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal26c546557cdc09040c8dd00b2090afd0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::input.index','data' => ['wire:model' => 'attendance','value' => ''.e(old('attendance',$student['attendance'])).'','class' => 'w-full border rounded-lg p-2 text-lg text-black focus:ring-2 focus:text-black focus:ring-blue-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'attendance','value' => ''.e(old('attendance',$student['attendance'])).'','class' => 'w-full border rounded-lg p-2 text-lg text-black focus:ring-2 focus:text-black focus:ring-blue-400']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal26c546557cdc09040c8dd00b2090afd0)): ?>
<?php $attributes = $__attributesOriginal26c546557cdc09040c8dd00b2090afd0; ?>
<?php unset($__attributesOriginal26c546557cdc09040c8dd00b2090afd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal26c546557cdc09040c8dd00b2090afd0)): ?>
<?php $component = $__componentOriginal26c546557cdc09040c8dd00b2090afd0; ?>
<?php unset($__componentOriginal26c546557cdc09040c8dd00b2090afd0); ?>
<?php endif; ?>
                                                        </div>
                                                        
                                                        <div class="">


                                                            <!-- INTEREST -->
                                                            <div>
                                                                <label
                                                                    class="block mb-1 text-sm font-medium text-left">Interest</label>

                                                                <select id="interest-<?php echo e($student['id']); ?>" wire:model="interest"
                                                                    class="interest-data w-full rounded-lg border border-zinc-300 dark:border-zinc-700 dark:bg-zinc-700">
                                                                    <optgroup label="Learner Interests">
                                                                        <option value="Playing games">Playing games
                                                                        </option>
                                                                        <option value="Drawing and coloring">Drawing and
                                                                            coloring</option>
                                                                        <option value="Reading storybooks">Reading
                                                                            storybooks</option>
                                                                        <option value="Watching cartoons">Watching
                                                                            cartoons</option>
                                                                        <option value="Sports">Sports</option>
                                                                        <option value="Music and dancing">Music and
                                                                            dancing</option>
                                                                        <option value="Science experiments">Science
                                                                            experiments</option>
                                                                        <option value="Group activities">Group
                                                                            activities</option>
                                                                        <option value="Building things">Building things
                                                                        </option>
                                                                        <option value="Nature and animals">Nature and
                                                                            animals</option>
                                                                        <option value="Role play">Role play</option>
                                                                        <option value="Competitions">Competitions
                                                                        </option>
                                                                    </optgroup>
                                                                </select>
                                                            </div>

                                                            <!-- CONDUCT -->
                                                            <div class="md:col-span-2">
                                                                <label
                                                                    class="block mb-2 text-sm font-medium text-left">Conduct</label>

                                                                <select id="interest-<?php echo e($student['id']); ?>"  wire:model="conduct" 
                                                                    class="interest-data w-full rounded-lg border border-zinc-300 dark:border-zinc-700 dark:bg-zinc-700">
                                                                    <optgroup label="Positive Conduct">
                                                                        <option value="Active participation">Active
                                                                            participation</option>
                                                                        <option value="Punctuality">Punctuality</option>
                                                                        <option value="Preparedness">Preparedness
                                                                        </option>
                                                                        <option value="Respectfulness">Respectfulness
                                                                        </option>
                                                                        <option value="Collaboration">Collaboration
                                                                        </option>
                                                                        <option value="Attentiveness">Attentiveness
                                                                        </option>
                                                                        <option value="Self-discipline">Self-discipline
                                                                        </option>
                                                                        <option value="Curiosity">Curiosity</option>
                                                                    </optgroup>
                                                                    <optgroup label="Negative Conduct">
                                                                        <option value="Disruptiveness">Destructiveness
                                                                        </option>
                                                                        <option value="Lateness">Lateness</option>
                                                                        <option value="Unpreparedness">Unpreparedness
                                                                        </option>
                                                                        <option value="Disrespect">Disrespect</option>
                                                                        <option value="Cheating">Cheating</option>
                                                                        <option value="Passive learning">Passive
                                                                            learning</option>
                                                                        <option value="Absenteeism">Absenteeism</option>
                                                                    </optgroup>
                                                                </select>
                                                            </div>


                                                            

                                                        </div>

                                                        <!-- Attitude -->
                                                        <div>
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Attitude</label>
                                                            <input type="text" wire:model="attitude"
                                                                class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-400">
                                                        </div>

                                                        <!-- Promoted -->
                                                        <div>
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Promoted</label>
                                                            <select wire:model="promoted"
                                                                class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-400">
                                                                <option value="">Select...</option>
                                                                <option value="Yes">Yes</option>
                                                                <option value="No">No</option>
                                                            </select>
                                                        </div>

                                                        <!-- Teacher Remarks -->
                                                        <div class="md:col-span-2">
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Teacher
                                                                Remarks</label>
                                                            <textarea wire:model="teacher_remarks" rows="4"
                                                                class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-400"></textarea>
                                                        </div>

                                                    </div>

                                                    <!-- Buttons -->
                                                    <div class="flex justify-end space-x-3 mt-6">
                                                        <button type="button"
                                                            data-modal-hide="details-modal-<?php echo e($student['id']); ?>"
                                                            class="text-zinc-700 bg-white border border-zinc-300 hover:bg-zinc-100 focus:ring-2 focus:ring-zinc-200 rounded-lg text-sm font-medium px-4 py-2 mr-2 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-700">
                                                            Cancel
                                                        </button>

                                                        <button type="submit"
                                                            class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700">
                                                            Save Details
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>

                                        </form>
                                        <script>
                                            // $(document).ready(function() {
                                            //     $('#conduct-<?php echo e($student['id']); ?>').select2({
                                            //         placeholder: "Select interests",
                                            //         allowClear: true,
                                            //         width: '100%'
                                            //     });
                                            // });
                                        </script>
                                        <style>
                                            /* Match the height and look of other inputs */
                                            .select2-container .select2-selection--multiple {
                                                min-height: 45px !important;
                                                border-radius: 0.5rem !important;
                                                border: 1px solid #d4d4d8 !important;
                                                padding: 6px !important;
                                                background: white !important;
                                            }

                                            .select2-selection__choice {
                                                background: #2563eb !important;
                                                color: white !important;
                                                border-radius: 0.375rem !important;
                                                margin-top: 6px !important;
                                                padding: 2px 8px !important;
                                            }

                                            .select2-selection__choice__remove {
                                                color: white !important;
                                                margin-right: 6px !important;
                                                font-weight: bold;
                                            }

                                            .select2-dropdown {
                                                border-radius: 0.5rem !important;
                                                background-color: gray;
                                            }
                                        </style>
                                        <!-- Modal footer -->
                                    </div>
                                </div>
                            </div>


                        </td>

                        
                        <td class="px-6 py-4 text-center">
                            <a href="<?php echo e(route('editstudent', $student['id'])); ?>"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-sky-600 rounded-lg hover:bg-sky-700 focus:ring-2 focus:ring-sky-400">
                                Edit
                            </a>
                        </td>

                        
                        <td class="px-6 py-4 text-center">
                            <button type="button" data-modal-target="delete-modal-<?php echo e($student['id']); ?>"
                                data-modal-toggle="delete-modal-<?php echo e($student['id']); ?>"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-400">
                                Delete
                            </button>

                            
                            <div id="delete-modal-<?php echo e($student['id']); ?>" tabindex="-1"
                                class="hidden fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex justify-center items-center w-full h-full bg-black/40 backdrop-blur-sm">
                                <div class="relative p-6 w-full max-w-md bg-white rounded-lg shadow dark:bg-zinc-800">
                                    <button type="button"
                                        class="absolute top-3 right-3 text-zinc-400 hover:text-zinc-900 dark:hover:text-white"
                                        data-modal-hide="delete-modal-<?php echo e($student['id']); ?>">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10
                                                8.586l4.293-4.293a1 1 0
                                                111.414 1.414L11.414 10l4.293
                                                4.293a1 1 0
                                                01-1.414 1.414L10 11.414l-4.293
                                                4.293a1 1 0
                                                01-1.414-1.414L8.586 10 4.293
                                                5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <div class="p-4 text-center">
                                        <h3 class="mb-5 text-lg font-semibold text-zinc-900 dark:text-white">
                                            Delete <span class="font-bold text-red-600">
                                                <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>

                                            </span>?
                                        </h3>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">
                                            This action cannot be undone.
                                        </p>

                                        <form wire:submit="deleteStudent(<?php echo e($student['id']); ?>)"
                                            wire:key="<?php echo e($student['id']); ?>">
                                            <button type="button"
                                                data-modal-hide="delete-modal-<?php echo e($student['id']); ?>"
                                                class="text-zinc-700 bg-white border border-zinc-300 hover:bg-zinc-100 focus:ring-2 focus:ring-zinc-200 rounded-lg text-sm font-medium px-4 py-2 mr-2 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-700">
                                                Cancel
                                            </button>

                                            <button type="submit"
                                                class="text-white bg-red-600 hover:bg-red-700 focus:ring-2 focus:ring-red-400 rounded-lg text-sm font-medium px-4 py-2">
                                                Delete Student
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-center text-zinc-500">
                            No male students found.
                        </td>
                    </tr>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                
                <tr class="bg-pink-100 dark:bg-zinc-600">
                    <td colspan="6" class="px-6 py-2 font-semibold text-pink-700 dark:text-white">
                        FEMALE STUDENTS
                    </td>
                </tr>

                <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $femaleStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr
                        class="bg-white border-b dark:bg-zinc-800 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition">
                        <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white">
                            <?php echo e($student['last_name']); ?>

                        </td>
                        <td class="px-6 py-4">
                            <?php echo e($student['first_name']); ?>

                        </td>
                        <td class="px-6 py-4">
                            <?php echo e($student['other_name']); ?>

                        </td>
                        <td class="px-6 py-4">



                            <!-- Modal toggle -->
                            <button data-modal-target="details-modal-<?php echo e($student['id']); ?>"
                                data-modal-toggle="details-modal-<?php echo e($student['id']); ?>"
                                class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                                type="button">
                                details
                            </button>

                            <style>
                                .detailsStuden input,
                                textarea:focus {
                                    color: black;
                                    font-size: large;
                                }
                            </style>
                            <!-- Main modal -->
                            <div id="details-modal-<?php echo e($student['id']); ?>" tabindex="-1" aria-hidden="true"
                                class="hidden detailsStuden  overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <!-- Modal content -->
                                    <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">

                                        <!-- Modal body -->
                                        <form id="detailsStudent" wire:submit="detailsStudent(<?php echo e($student['id']); ?>)"
                                            >

                                            <!-- Modal Overlay -->
                                            <div class=" bg-black/40 flex justify-center items-center p-4 z-50">

                                                <!-- Modal Box -->
                                                <div
                                                    class="bg-white dark:bg-zinc-800 rounded-xl shadow-xl w-full max-w-xl p-6 relative">

                                                    <h2
                                                        class="text-xl font-semibold mb-5 text-zinc-900 dark:text-white">
                                                        Student Conduct Form
                                                    </h2>
                                                    <p class=" text-lg  mb-2 ">
                                                        <?php echo e($student['first_name']); ?> <?php echo e($student['last_name']); ?>

                                                    </p>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                                  
                                                        <!-- Attendance -->
                                                        <div>
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Attendance</label>

                                                            <?php if (isset($component)) { $__componentOriginal26c546557cdc09040c8dd00b2090afd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal26c546557cdc09040c8dd00b2090afd0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::input.index','data' => ['wire:model' => 'attendance','required' => true,'value' => ''.e(old('attendance',$student['attendance'])).'','class' => 'w-full border rounded-lg p-2 text-lg text-black focus:ring-2 focus:text-black focus:ring-blue-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'attendance','required' => true,'value' => ''.e(old('attendance',$student['attendance'])).'','class' => 'w-full border rounded-lg p-2 text-lg text-black focus:ring-2 focus:text-black focus:ring-blue-400']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal26c546557cdc09040c8dd00b2090afd0)): ?>
<?php $attributes = $__attributesOriginal26c546557cdc09040c8dd00b2090afd0; ?>
<?php unset($__attributesOriginal26c546557cdc09040c8dd00b2090afd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal26c546557cdc09040c8dd00b2090afd0)): ?>
<?php $component = $__componentOriginal26c546557cdc09040c8dd00b2090afd0; ?>
<?php unset($__componentOriginal26c546557cdc09040c8dd00b2090afd0); ?>
<?php endif; ?>
                                                        </div>
                                                        
                                                        <div class="">


                                                            <!-- INTEREST -->
                                                            <div>
                                                                <label
                                                                    class="block mb-1 text-sm font-medium text-left">Interest</label>

                                                                <select id="interest-<?php echo e($student['id']); ?>" wire:model="interest"
                                                                    class="interest-data w-full rounded-lg border border-zinc-300 dark:border-zinc-700 dark:bg-zinc-700">
                                                                    <optgroup label="Learner Interests">
                                                                        <option value="Playing games">Playing games
                                                                        </option>
                                                                        <option value="Drawing and coloring">Drawing and
                                                                            coloring</option>
                                                                        <option value="Reading storybooks">Reading
                                                                            storybooks</option>
                                                                        <option value="Watching cartoons">Watching
                                                                            cartoons</option>
                                                                        <option value="Sports">Sports</option>
                                                                        <option value="Music and dancing">Music and
                                                                            dancing</option>
                                                                        <option value="Science experiments">Science
                                                                            experiments</option>
                                                                        <option value="Group activities">Group
                                                                            activities</option>
                                                                        <option value="Building things">Building things
                                                                        </option>
                                                                        <option value="Nature and animals">Nature and
                                                                            animals</option>
                                                                        <option value="Role play">Role play</option>
                                                                        <option value="Competitions">Competitions
                                                                        </option>
                                                                    </optgroup>
                                                                </select>
                                                            </div>

                                                            <!-- CONDUCT -->
                                                            <div class="md:col-span-2">
                                                                <label
                                                                    class="block mb-2 text-sm font-medium text-left">Conduct</label>

                                                                <select id="interest-<?php echo e($student['id']); ?>"  wire:model="conduct" 
                                                                    class="interest-data w-full rounded-lg border border-zinc-300 dark:border-zinc-700 dark:bg-zinc-700">
                                                                    <optgroup label="Positive Conduct">
                                                                        <option value="Active participation">Active
                                                                            participation</option>
                                                                        <option value="Punctuality">Punctuality</option>
                                                                        <option value="Preparedness">Preparedness
                                                                        </option>
                                                                        <option value="Respectfulness">Respectfulness
                                                                        </option>
                                                                        <option value="Collaboration">Collaboration
                                                                        </option>
                                                                        <option value="Attentiveness">Attentiveness
                                                                        </option>
                                                                        <option value="Self-discipline">Self-discipline
                                                                        </option>
                                                                        <option value="Curiosity">Curiosity</option>
                                                                    </optgroup>
                                                                    <optgroup label="Negative Conduct">
                                                                        <option value="Disruptiveness">Destructiveness
                                                                        </option>
                                                                        <option value="Lateness">Lateness</option>
                                                                        <option value="Unpreparedness">Unpreparedness
                                                                        </option>
                                                                        <option value="Disrespect">Disrespect</option>
                                                                        <option value="Cheating">Cheating</option>
                                                                        <option value="Passive learning">Passive
                                                                            learning</option>
                                                                        <option value="Absenteeism">Absenteeism</option>
                                                                    </optgroup>
                                                                </select>
                                                            </div>


                                                            

                                                        </div>

                                                        <!-- Attitude -->
                                                        <div>
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Attitude</label>
                                                            <input type="text" wire:model="attitude"
                                                                class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-400">
                                                        </div>

                                                        <!-- Promoted -->
                                                        <div>
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Promoted</label>
                                                            <select wire:model="promoted"
                                                                class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-400">
                                                                <option value="">Select...</option>
                                                                <option value="Yes">Yes</option>
                                                                <option value="No">No</option>
                                                            </select>
                                                        </div>

                                                        <!-- Teacher Remarks -->
                                                        <div class="md:col-span-2">
                                                            <label
                                                                class="block mb-1 text-sm font-medium text-left">Teacher
                                                                Remarks</label>
                                                            <textarea wire:model="teacher_remarks" rows="4"
                                                                class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-400"></textarea>
                                                        </div>

                                                    </div>

                                                    <!-- Buttons -->
                                                    <div class="flex justify-end space-x-3 mt-6">
                                                        <button type="button"
                                                            data-modal-hide="details-modal-<?php echo e($student['id']); ?>"
                                                            class="text-zinc-700 bg-white border border-zinc-300 hover:bg-zinc-100 focus:ring-2 focus:ring-zinc-200 rounded-lg text-sm font-medium px-4 py-2 mr-2 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-700">
                                                            Cancel
                                                        </button>

                                                        <button type="submit"
                                                            class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700">
                                                            Save Details
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>

                                        </form>
                                        <script>
                                            // $(document).ready(function() {
                                            //     $('#conduct-<?php echo e($student['id']); ?>').select2({
                                            //         placeholder: "Select interests",
                                            //         allowClear: true,
                                            //         width: '100%'
                                            //     });
                                            // });
                                        </script>
                                        <style>
                                            /* Match the height and look of other inputs */
                                            .select2-container .select2-selection--multiple {
                                                min-height: 45px !important;
                                                border-radius: 0.5rem !important;
                                                border: 1px solid #d4d4d8 !important;
                                                padding: 6px !important;
                                                background: white !important;
                                            }

                                            .select2-selection__choice {
                                                background: #2563eb !important;
                                                color: white !important;
                                                border-radius: 0.375rem !important;
                                                margin-top: 6px !important;
                                                padding: 2px 8px !important;
                                            }

                                            .select2-selection__choice__remove {
                                                color: white !important;
                                                margin-right: 6px !important;
                                                font-weight: bold;
                                            }

                                            .select2-dropdown {
                                                border-radius: 0.5rem !important;
                                                background-color: gray;
                                            }
                                        </style>
                                        <!-- Modal footer -->
                                    </div>
                                </div>
                            </div>


                        </td>

                        
                        <td class="px-6 py-4 text-center">
                            <a href="<?php echo e(route('editstudent', $student['id'])); ?>"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-sky-600 rounded-lg hover:bg-sky-700 focus:ring-2 focus:ring-sky-400">
                                Edit
                            </a>
                        </td>

                        
                        <td class="px-6 py-4 text-center">
                            <button type="button" data-modal-target="delete-modal-<?php echo e($student['id']); ?>"
                                data-modal-toggle="delete-modal-<?php echo e($student['id']); ?>"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-400">
                                Delete
                            </button>

                            
                            <div id="delete-modal-<?php echo e($student['id']); ?>" tabindex="-1"
                                class="hidden fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex justify-center items-center w-full h-full bg-black/40 backdrop-blur-sm">
                                <div class="relative p-6 w-full max-w-md bg-white rounded-lg shadow dark:bg-zinc-800">
                                    <button type="button"
                                        class="absolute top-3 right-3 text-zinc-400 hover:text-zinc-900 dark:hover:text-white"
                                        data-modal-hide="delete-modal-<?php echo e($student['id']); ?>">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10
                                                8.586l4.293-4.293a1 1 0
                                                111.414 1.414L11.414 10l4.293
                                                4.293a1 1 0
                                                01-1.414 1.414L10 11.414l-4.293
                                                4.293a1 1 0
                                                01-1.414-1.414L8.586 10 4.293
                                                5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <div class="p-4 text-center">
                                        <h3 class="mb-5 text-lg font-semibold text-zinc-900 dark:text-white">
                                            Delete <span class="font-bold text-red-600">
                                                <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>

                                            </span>?
                                        </h3>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">
                                            This action cannot be undone.
                                        </p>

                                        <form wire:submit="deleteStudent(<?php echo e($student['id']); ?>)"
                                            wire:key="<?php echo e($student['id']); ?>">
                                            <button type="button"
                                                data-modal-hide="delete-modal-<?php echo e($student['id']); ?>"
                                                class="text-zinc-700 bg-white border border-zinc-300 hover:bg-zinc-100 focus:ring-2 focus:ring-zinc-200 rounded-lg text-sm font-medium px-4 py-2 mr-2 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-700">
                                                Cancel
                                            </button>

                                            <button type="submit"
                                                class="text-white bg-red-600 hover:bg-red-700 focus:ring-2 focus:ring-red-400 rounded-lg text-sm font-medium px-4 py-2">
                                                Delete Student
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-center text-zinc-500">
                            No female students found.
                        </td>
                    </tr>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($students->links()); ?>

    </div>

    <div class="bottom-0 flex flex-col  ">

        <?php if (isset($component)) { $__componentOriginal1db8c57e729d67f7d4103875cf3230cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1db8c57e729d67f7d4103875cf3230cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::modal.trigger','data' => ['name' => 'deleteStudent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::modal.trigger'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'deleteStudent']); ?>
            <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['variant' => 'danger','class' => 'relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'danger','class' => 'relative']); ?>Delete all student <?php echo $__env->renderComponent(); ?>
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
    </div>

    <?php if (isset($component)) { $__componentOriginal8cc9d3143946b992b324617832699c5f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8cc9d3143946b992b324617832699c5f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::modal.index','data' => ['name' => 'deleteStudent','class' => 'min-w-[22rem]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'deleteStudent','class' => 'min-w-[22rem]']); ?>
        <div class="space-y-6">
            <div>
                <?php if (isset($component)) { $__componentOriginale0fd5b6a0986beffac17a0a103dfd7b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0fd5b6a0986beffac17a0a103dfd7b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::heading','data' => ['size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 'lg']); ?>Delete all students  <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0fd5b6a0986beffac17a0a103dfd7b9)): ?>
<?php $attributes = $__attributesOriginale0fd5b6a0986beffac17a0a103dfd7b9; ?>
<?php unset($__attributesOriginale0fd5b6a0986beffac17a0a103dfd7b9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0fd5b6a0986beffac17a0a103dfd7b9)): ?>
<?php $component = $__componentOriginale0fd5b6a0986beffac17a0a103dfd7b9; ?>
<?php unset($__componentOriginale0fd5b6a0986beffac17a0a103dfd7b9); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal0638ebfbd490c7a414275d493e14cb4e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0638ebfbd490c7a414275d493e14cb4e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::text','data' => ['class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mt-2']); ?>

                    <p>This action cannot be reversed.</p>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0638ebfbd490c7a414275d493e14cb4e)): ?>
<?php $attributes = $__attributesOriginal0638ebfbd490c7a414275d493e14cb4e; ?>
<?php unset($__attributesOriginal0638ebfbd490c7a414275d493e14cb4e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0638ebfbd490c7a414275d493e14cb4e)): ?>
<?php $component = $__componentOriginal0638ebfbd490c7a414275d493e14cb4e; ?>
<?php unset($__componentOriginal0638ebfbd490c7a414275d493e14cb4e); ?>
<?php endif; ?>
            </div>

            <div class="flex gap-2">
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

                <?php if (isset($component)) { $__componentOriginalda55eef372798476d918d03158796935 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalda55eef372798476d918d03158796935 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::modal.close','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::modal.close'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['variant' => 'ghost']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'ghost']); ?>Cancel <?php echo $__env->renderComponent(); ?>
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
<?php if (isset($__attributesOriginalda55eef372798476d918d03158796935)): ?>
<?php $attributes = $__attributesOriginalda55eef372798476d918d03158796935; ?>
<?php unset($__attributesOriginalda55eef372798476d918d03158796935); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalda55eef372798476d918d03158796935)): ?>
<?php $component = $__componentOriginalda55eef372798476d918d03158796935; ?>
<?php unset($__componentOriginalda55eef372798476d918d03158796935); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalc04b147acd0e65cc1a77f86fb0e81580 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc04b147acd0e65cc1a77f86fb0e81580 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::button.index','data' => ['type' => 'submit','wire:click' => 'deleteAllStudent('.e($schoolclasses_id).')','variant' => 'danger']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','wire:click' => 'deleteAllStudent('.e($schoolclasses_id).')','variant' => 'danger']); ?>
                    Delete student <?php echo $__env->renderComponent(); ?>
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

</div>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/schoolclass/paginate.blade.php ENDPATH**/ ?>