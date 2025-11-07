@extends('layouts.app')

@section('title', 'Modifier cet article')

@section('content')
    <h1>Modifier l'Article</h1>
    <p><a href="{{ route('home') }}">&larr; Retour à la liste des articles</a></p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('articles.update', $article->slug) }}" enctype="multipart/form-data">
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
            <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
        </div>

        <div>
            <label for="image">Image (max 2MB)</label>
            @if($article->image_path)
                <div style="margin-bottom: 10px;">
                    <p><strong>Image actuelle :</strong></p>
                    <img src="{{ $article->image_url ?? asset($article->image_path) }}" 
                         alt="{{ $article->title }}" 
                         style="max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;">
                    <p style="font-size: 0.9em; color: #666;">Choisir une nouvelle image remplacera celle-ci.</p>
                </div>
            @endif
            <input type="file" id="image" name="image" accept="image/*">
            @error('image') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Modifier l'Article</button>
    </form>
@endsection
