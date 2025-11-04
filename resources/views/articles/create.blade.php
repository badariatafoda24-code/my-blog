@extends('layouts.app')

@section('title', 'Créer un nouvel Article')

@section('content')
    <h1>Créer un Nouvel Article</h1>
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

    <form method="post" action="{{ route('articles.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="title">Titre</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </div>

        <div>
            <label for="content">Contenu</label>
            <textarea id="content" name="content" required>{{ old('content') }}</textarea>
        </div>

        <div>
            <label for="is_published">Publier ?</label>
            <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
        </div>

        <div>
            <label for="image">Image (max 2MB)</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Sauvegarder l'Article</button>
    </form>
@endsection
