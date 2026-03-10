<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<nav class="bg-white border-gray-200 dark:bg-gray-900 dark:border-gray-700 fixed  w-full ">
  <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
    <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
        <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Flowbite Logo" />
        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white ">School lab</span>
</a>  
    <button data-collapse-toggle="navbar-dropdown" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-dropdown" aria-expanded="false">
        <span class="sr-only">Open main menu</span>
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
        </svg>
    </button>
    <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
      <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
   

        <?php if (isset($component)) { $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.utilities.page','data' => ['route' => 'home','page' => ''.e(request()->is('home')?'page':'false').'','wire:navigate' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('utilities.page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'home','page' => ''.e(request()->is('home')?'page':'false').'','wire:navigate' => true]); ?>Home <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $attributes = $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $component = $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.utilities.page','data' => ['route' => 'contact','page' => ''.e(request()->is('contact')?'page':'false').' ','wire:navigate' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('utilities.page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'contact','page' => ''.e(request()->is('contact')?'page':'false').' ','wire:navigate' => true]); ?>contract <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $attributes = $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $component = $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
        
        <?php if (isset($component)) { $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.utilities.page','data' => ['route' => 'login','page' => ''.e(request()->is('login')?'page':'false').'','wire:navigate' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('utilities.page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'login','page' => ''.e(request()->is('login')?'page':'false').'','wire:navigate' => true]); ?>LOGIN <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $attributes = $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $component = $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.utilities.page','data' => ['route' => 'register','page' => ''.e(request()->is('register')?'page':'false').' ','wire:navigate' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('utilities.page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'register','page' => ''.e(request()->is('register')?'page':'false').' ','wire:navigate' => true]); ?>REGISTER <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $attributes = $__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__attributesOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4)): ?>
<?php $component = $__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4; ?>
<?php unset($__componentOriginalf5e0bb3b08699bc222c677f1e6ccaab4); ?>
<?php endif; ?>
        <li>
            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar" class="flex items-center justify-between w-full py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-white md:dark:hover:text-blue-500 dark:focus:text-white dark:border-gray-700 dark:hover:bg-gray-700 md:dark:hover:bg-transparent">Dropdown <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
  </svg></button>
            <!-- Dropdown menu -->
            <div id="dropdownNavbar" class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 dark:bg-gray-700 dark:divide-gray-600">
                <ul class="py-2 text-sm text-gray-700 dark:text-gray-400" aria-labelledby="dropdownLargeButton">
                  <li>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Dashboard</a>
                  </li>
                  <li>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Settings</a>
                  </li>
                  <li>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Earnings</a>
                  </li>
                </ul>
                <div class="py-1">
                  <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Sign out</a>
                </div>
            </div>
        </li>
        <li>
        </li>
        <li>

      </ul>
    </div>
  </div>
</nav><?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/components/layouts/app/myheader.blade.php ENDPATH**/ ?>