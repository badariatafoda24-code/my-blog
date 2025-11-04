@extends('layouts.app')

@section('title', 'modifier cet article')


@section('content')

<form method="post" action="{{ route('articles.update', $article->slug) }}">
        @csrf
        @method('PUT')
        <div>
            <label for="title">Titre</label>
            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required>
        </div>

        <div>
            <label for="content">Contenu</label>
            <textarea id="content" name="content" required>{{ old('content', $article->content) }}</textarea>
        </div>

        <div>
            <label for="is_published">Publier l'article ?</label>
            <input type="checkbox" id="is_published" name="is_published" value="{{ old('is_published', $article->is_published)? 'checked' : '' }}">
        </div>

        <button type="submit">Modifier l'Article</button>
    </form>
@endsection
