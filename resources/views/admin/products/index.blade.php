@extends('layouts.admin')
@section('title', 'Products')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-brand text-white rounded-lg hover:bg-brand-hover">Add Product</a>
</div>

<form method="GET" class="mb-6 flex flex-wrap gap-4 items-end">
    <div class="flex items-center gap-2">
        <label for="brand_id" class="text-sm text-slate-600 font-medium">Brand:</label>
        <select id="brand_id" name="brand_id" class="border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand">
            <option value="">All Brands</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="px-4 py-2 bg-brand text-white rounded-lg hover:bg-brand-hover text-sm">Filter</button>
        @if(request('brand_id'))
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Clear</a>
        @endif
    </div>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Order</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Image</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Name</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Brand</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Status</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($isBrandFiltered && $grouped && $grouped->count())
                @foreach($grouped as $section)
                    <tr class="bg-slate-100">
                        <td colspan="6" class="px-6 py-3 text-base font-bold text-slate-800">{{ $section['display_name'] }}</td>
                    </tr>
                    @foreach($section['products'] as $product)
                    <tr class="border-t border-slate-200">
                        <td class="px-6 py-4"><x-inline-edit :product="$product" field="order" type="number" /></td>
                        <td class="px-6 py-4">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-10 w-auto object-cover rounded border border-slate-200">
                            @else
                                <span class="text-slate-400 text-sm">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium"><x-inline-edit :product="$product" field="name" /></td>
                        <td class="px-6 py-4 text-slate-500">{{ $product->brand?->name }}</td>
                        <td class="px-6 py-4">
                            <x-status-badge :status="$product->status" />
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-brand hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" data-confirm="Delete this product?" class="text-red-500 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            @else
                @forelse($products as $product)
                <tr class="border-t border-slate-200">
                    <td class="px-6 py-4"><x-inline-edit :product="$product" field="order" type="number" /></td>
                    <td class="px-6 py-4">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-10 w-auto object-cover rounded border border-slate-200">
                        @else
                            <span class="text-slate-400 text-sm">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-medium"><x-inline-edit :product="$product" field="name" /></td>
                    <td class="px-6 py-4 text-slate-500">{{ $product->brand?->name }}</td>
                    <td class="px-6 py-4">
                        <x-status-badge :status="$product->status" />
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-brand hover:underline mr-3">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-confirm="Delete this product?" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">No products yet.</td>
                </tr>
                @endforelse
            @endif
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('[data-inline-edit]').forEach(function (el) {
    function start() {
      if (el.dataset.editing === '1') return;
      el.dataset.editing = '1';

      var field = el.dataset.field;
      var input = document.createElement('input');
      input.type = el.dataset.type;
      input.value = el.dataset.value;
      input.className = 'rounded-lg border border-slate-300 px-2 py-1 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand';
      input.style.width = Math.max(el.getBoundingClientRect().width + 24, 72) + 'px';

      el.classList.add('hidden');
      el.after(input);
      input.focus();
      input.select();

      var done = false;

      function cancel() {
        if (done) return;
        done = true;
        input.remove();
        el.classList.remove('hidden');
        delete el.dataset.editing;
      }

      function save() {
        if (done) return;
        if (input.value.trim() === '' || input.value === el.dataset.value) return cancel();
        done = true;
        input.disabled = true;

        var payload = {};
        payload[field] = input.value;

        fetch(el.dataset.url, {
          method: 'PATCH',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify(payload)
        })
          .then(function (res) {
            return res.json().then(function (data) {
              if (!res.ok) throw new Error(data.message || 'Update failed');
              return data;
            });
          })
          .then(function (data) {
            el.dataset.value = data[field];
            el.textContent = data[field];
            input.remove();
            el.classList.remove('hidden');
            delete el.dataset.editing;
          })
          .catch(function (err) {
            input.remove();
            el.classList.remove('hidden');
            delete el.dataset.editing;
            alert(err.message);
          });
      }

      input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); save(); }
        if (e.key === 'Escape') { e.preventDefault(); cancel(); }
      });
      input.addEventListener('blur', save);
    }

    el.addEventListener('click', start);
    el.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); start(); }
    });
  });
</script>
@endpush
