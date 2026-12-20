@props(['as' => 'div', 'delay' => 0])
<{{ $as }} x-data x-intersect.once.margin.-60px="$el.classList.add('in')" style="--d: {{ $delay }}ms" {{ $attributes->class('reveal') }}>{{ $slot }}</{{ $as }}>
