@props([
    'id' => '',
    'active' => false,
    'ariaLabelledby' => '',
    'noPadding' => false
])

<div class="tab-pane fade @if($active) show active @endif"
     id="{{ $id }}"
     role="tabpanel"
     aria-labelledby="{{ $ariaLabelledby }}"
     {{ $attributes }}>
    @if(!$noPadding)
        <div class="p-4">
    @endif
        {{ $slot }}
    @if(!$noPadding)
        </div>
    @endif
</div>