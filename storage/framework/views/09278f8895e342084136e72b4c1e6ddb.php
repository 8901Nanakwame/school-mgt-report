<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['session', 'color' => 'green']));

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

foreach (array_filter((['session', 'color' => 'green']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $colorClasses = [
        'green' => 'bg-green-100 border-green-200 dark:bg-green-700 dark:border-green-700 dark:hover:bg-green-600',
        'red'   => 'bg-red-100 border-red-200 dark:bg-red-700 dark:border-red-700 dark:hover:bg-red-600',
        'blue'  => 'bg-blue-100 border-blue-200 dark:bg-blue-700 dark:border-blue-700 dark:hover:bg-blue-600',
    ];
?>

<?php if(session($session)): ?>
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 6000)"
        x-show="show"
        x-transition
        class="block max-w-sm p-2 bg-white border rounded-lg shadow-sm <?php echo e($colorClasses[$color] ?? $colorClasses['green']); ?>"
    >
        <h5 class="text-xl font-bold tracking-tight text-center text-zinc-900 dark:text-white">
            <?php echo e(session($session)); ?>

        </h5>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/components/session.blade.php ENDPATH**/ ?>