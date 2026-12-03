@extends('layouts.app')
@section('title', 'Products')

@section('content')
  <section class="bg-white pt-16 lg:pt-24">
    <div class="mx-auto max-w-7xl px-6 pb-8">
      <div>
        <h1 class="text-3xl font-extrabold text-slate-800 sm:text-4xl">Products</h1>
        @if (request('search'))
          <p class="mt-1 text-sm text-slate-500">Results for "{{ request('search') }}" — {{ $products->count() }} found</p>
        @else
          <p class="mt-2 text-slate-500">Browse our complete product range</p>
        @endif
      </div>
    </div>
  </section>

  @if ($products->count())
    <x-product-catalogue :brands="$brands" :products-by-brand="$productsByBrand" :show-header="false" />
  @else
    <section class="bg-white py-16 text-center text-slate-500">
      <p>No products available yet.</p>
    </section>
  @endif
@endsection
