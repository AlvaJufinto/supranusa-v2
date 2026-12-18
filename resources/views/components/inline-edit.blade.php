@props(['product', 'field', 'type' => 'text'])

<span
    data-inline-edit
    data-field="{{ $field }}"
    data-type="{{ $type }}"
    data-url="{{ route('admin.products.inline-update', $product) }}"
    data-value="{{ $product->{$field} }}"
    tabindex="0"
    role="button"
    title="Click to edit"
    {{ $attributes->merge(['class' => 'inline-block cursor-pointer rounded px-1 -mx-1 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand']) }}
>{{ $product->{$field} }}</span>
