<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user', 'size' => 40, 'square' => false]));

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

foreach (array_filter((['user', 'size' => 40, 'square' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php ($url = $user->profilePhotoUrl()); ?>
<?php ($initial = strtoupper(substr(trim($user->name), 0, 1)) ?: '?'); ?>

<img <?php echo e($attributes->merge(['class' => 'avatar-img'])); ?>

    src="<?php echo e($url ?? 'data:image/svg+xml,' . rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" width="' . ($size * 2) . '" height="' . ($size * 2) . '">'
        . '<rect width="100%" height="100%" fill="hsl(' . $user->avatarHue() . ', 45%, 82%)"/>'
        . '<text x="50%" y="50%" dy=".36em" text-anchor="middle" font-family="Georgia, serif" font-size="' . $size . '" fill="hsl(' . $user->avatarHue() . ', 40%, 30%)">'
        . $initial . '</text></svg>'
    )); ?>"
    width="<?php echo e($size); ?>" height="<?php echo e($size); ?>"
    style="width: <?php echo e($size); ?>px; height: <?php echo e($size); ?>px; border-radius: <?php echo e($square ? '4px' : '50%'); ?>; object-fit: cover; flex-shrink: 0;"
    alt="<?php echo e($user->name); ?>"
    loading="lazy">
<?php /**PATH C:\laragon\www\FYPair\resources\views/components/avatar.blade.php ENDPATH**/ ?>