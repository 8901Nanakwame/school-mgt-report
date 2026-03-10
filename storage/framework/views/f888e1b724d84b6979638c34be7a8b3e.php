<div class="flex flex-col gap-6">
   
    


    
    <!--[if BLOCK]><![endif]--><?php if( is_iterable($referrerSchool) ): ?>
    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $referrerSchool; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $referrer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    
<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('auth.register', ['referrer' => $referrer]);

$__html = app('livewire')->mount($__name, $__params, 'lw-753621814-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php else: ?>
    <?php echo e(redirect(to_route('register'))->with('status'.'referral link is invalid ')); ?>

<?php endif; ?><!--[if ENDBLOCK]><![endif]-->

</div>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/teacher/teacher-referral.blade.php ENDPATH**/ ?>