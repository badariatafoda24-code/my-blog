@extends('layouts.app')

@section('title', $article->title)
@section('content')
   @if($article->image_url)
        <style>
            body {
                background-image: url("{{ $article->image_url }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
        </style>
    @endif
    <p><a href="{{ route('home') }}">&larr; Retour à la liste des articles</a></p>

    <h1>{{ $article->title }}</h1>
    <p class="meta">Publié le {{ $article->created_at->format('d M Y') }}</p>

    <div class="content">
        {!! nl2br(e($article->content)) !!}
    </div>

        <a href="{{ route('articles.edit', $article->slug) }}">Modifier l'article &rarr;</a>

        @can('delete', $article)

    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ? Cette action est irréversible.');">

        @csrf
        @method('DELETE')

        <button type="submit" class="bouton-rouge-suppression">
            Supprimer l'Article
        </button>
    </form>

@endcan


@endsection
