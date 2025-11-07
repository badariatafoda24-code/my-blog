@extends('layouts.app')

@section('title', $article->title)
@section('content')
    <p><a href="{{ route('home') }}">&larr; Retour à la liste des articles</a></p>

    @if($article->image_path)
        <div style="margin-bottom: 30px;">
            <img src="{{ $article->image_url ?? asset($article->image_path) }}" 
                 alt="{{ $article->title }}" 
                 style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        </div>
    @endif

    <h1>{{ $article->title }}</h1>
    <p class="meta">Publié le {{ $article->created_at->format('d M Y') }}</p>

    <div class="content">
        {!! nl2br(e($article->content)) !!}
    </div>

        <a href="{{ route('articles.edit', $article->slug) }}">Modifier l'article &rarr;</a>

        @can('delete', $article)

    <form action="{{ route('articles.destroy', $article->slug) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ? Cette action est irréversible.');">

        @csrf
        @method('DELETE')

        <button type="submit" class="bouton-rouge-suppression">
            Supprimer l'Article
        </button>
    </form>

@endcan


@endsection
