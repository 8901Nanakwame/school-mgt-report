
<?php if (isset($component)) { $__componentOriginal85db9666d226bc498093d899ae857294 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal85db9666d226bc498093d899ae857294 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app.myheader','data' => ['title' => 'app.name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app.myheader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'app.name']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal85db9666d226bc498093d899ae857294)): ?>
<?php $attributes = $__attributesOriginal85db9666d226bc498093d899ae857294; ?>
<?php unset($__attributesOriginal85db9666d226bc498093d899ae857294); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal85db9666d226bc498093d899ae857294)): ?>
<?php $component = $__componentOriginal85db9666d226bc498093d899ae857294; ?>
<?php unset($__componentOriginal85db9666d226bc498093d899ae857294); ?>
<?php endif; ?><?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/contact.blade.php ENDPATH**/ ?>