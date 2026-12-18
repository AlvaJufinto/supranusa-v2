@extends('layouts.app')
@section('title', 'Projects')

@section('content')
  @php
    $projects = collect(require resource_path('data/projects.php'))
        ->map(fn($project) => (object) $project)
        ->reject(fn($project) => $project->brand === 'ducting')
        ->values();
  @endphp

  <section class="bg-white pb-16 lg:pb-24">

    {{-- Page Header --}}
    <div class="relative flex min-h-[280px] items-center justify-center bg-cover bg-center lg:min-h-[360px]"
      style="background-image: url('https://plus.unsplash.com/premium_photo-1733317372362-d34c198096bd?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D');">

      {{-- Dark Overlay --}}
      <div class="absolute inset-0 bg-black/50"></div>

      <div class="relative z-10 mx-auto max-w-7xl px-6 text-center">
        <h1 class="text-4xl font-extrabold tracking-wider text-white sm:text-5xl lg:text-6xl">
          PROJECT REFERENCES
        </h1>
      </div>
    </div>

    {{-- Projects --}}
    <div class="mx-auto max-w-7xl px-6 pt-12 lg:pt-16">

      @if ($projects->count())

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

          @foreach ($projects as $project)
            <x-project-card :project="$project" :tags="is_array($project->tags) ? $project->tags : []" :show-image="true" />
          @endforeach

        </div>
      @else
        <div
          class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 py-24 text-center">

          <div class="text-brand/50 mb-4">
            <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
          </div>

          <h3 class="text-lg font-bold text-slate-900">No projects available</h3>
          <p class="mt-2 text-slate-500">
            We couldn't find any projects matching your criteria.
          </p>
        </div>

      @endif

    </div>
  </section>
@endsection
