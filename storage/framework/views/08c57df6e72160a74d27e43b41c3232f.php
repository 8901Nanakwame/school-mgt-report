        
        <?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['route','page'=>'false']));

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

foreach (array_filter((['route','page'=>'false']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
        
        
        <li>
          <a href="<?php echo e(route( $route)); ?>" 


          class=" <?php echo e($page== "page"?'block py-2 px-3 text-white bg-blue-700 rounded-sm md:bg-transparent md:text-blue-700 md:p-0 md:dark:text-blue-500 dark:bg-blue-600 md:dark:bg-transparent' :'py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-white md:dark:hover:text-blue-500 dark:focus:text-white dark:border-gray-700 dark:hover:bg-gray-700 md:dark:hover:bg-transparent'); ?>"


          <?php echo e($page?'page':'false'); ?>

          
          <?php echo e($attributes(['class'=>  ' block py-2 px-3 dd' ]  )); ?>

          
          class ="block py-2 px-3   transparent" 
            aria-current="<?php echo e($page?'page':'false'); ?>"><?php echo e($slot); ?></a>

        </li> 

        <?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/components/utilities/page.blade.php ENDPATH**/ ?>