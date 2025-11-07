<!-- resources/views/profile/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex align-items-center mb-4">
    <img src="{{ $user->avatar_url }}"
         alt="{{ $user->name }}" width="96" height="96" class="rounded-circle me-3">
    <div>
      <h1 class="h3 mb-1">{{ $user->name }}</h1>
      <div class="text-muted">@{{ $user->username }}</div>
      @if($user->bio)<p class="mt-2">{{ $user->bio }}</p>@endif
      <div class="small text-muted">
        @if($user->location) <span class="me-3">{{ $user->location }}</span> @endif
        @if($user->website) <a href="{{ $user->website }}" target="_blank" rel="noopener">Site</a> @endif
        @if($user->twitter) <span class="ms-2"><a href="https://twitter.com/{{ ltrim($user->twitter,'@') }}" target="_blank">Twitter</a></span> @endif
        @if($user->github) <span class="ms-2"><a href="https://github.com/{{ $user->github }}" target="_blank">GitHub</a></span> @endif
      </div>
    </div>
  </div>

  <h2 class="h5 mb-3">Articles</h2>
  @forelse($articles as $article)
    <div class="mb-4">
      <a href="{{ route('articles.show', $article) }}" class="h5 d-block mb-1">{{ $article->title }}</a>
      <div class="text-muted small">{{ $article->created_at->format('d M Y') }}</div>
    </div>
  @empty
    <p class="text-muted">Aucun article pour le moment.</p>
  @endforelse

  {{ $articles->links() }}
</div>
@endsection