@props(['user', 'size' => 40, 'square' => false])

@php($url = $user->profilePhotoUrl())
@php($initial = strtoupper(substr(trim($user->name), 0, 1)) ?: '?')

<img {{ $attributes->merge(['class' => 'avatar-img']) }}
    src="{{ $url ?? 'data:image/svg+xml,' . rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" width="' . ($size * 2) . '" height="' . ($size * 2) . '">'
        . '<rect width="100%" height="100%" fill="hsl(' . $user->avatarHue() . ', 45%, 82%)"/>'
        . '<text x="50%" y="50%" dy=".36em" text-anchor="middle" font-family="Georgia, serif" font-size="' . $size . '" fill="hsl(' . $user->avatarHue() . ', 40%, 30%)">'
        . $initial . '</text></svg>'
    ) }}"
    width="{{ $size }}" height="{{ $size }}"
    style="width: {{ $size }}px; height: {{ $size }}px; border-radius: {{ $square ? '4px' : '50%' }}; object-fit: cover; flex-shrink: 0;"
    alt="{{ $user->name }}"
    loading="lazy">
