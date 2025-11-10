<x-app-layout>

@section('title', 'Accueil')
@section('content')
    @php $first = $articles->first(); @endphp

    @if($first && $first->image_path)
        <style>
            body {
                background-image: url("{{ $first->image_url ?? asset($first->image_path) }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
        </style>
    @endif

    <h1>Derniers Articles du Blog</h1>
    <div class="articles-list">
        @forelse ($articles as $article)
            <div class="article-card" style="background-color: rgb(103, 124, 133);">
                @if($article->image_path)
                    <img src="{{ $article->image_url ?? asset($article->image_path) }}"
                         alt="{{ $article->title }}"
                         style="max-width: 100%; height: auto;">
                @endif
                <h2>{{ $article->title }}</h2>
                @if($article->author)
                  <p>Par <a href="{{ route('profile.show', ['username' => $article->author->username]) }}">@{{ $article->author->username }}</a></p>
                @endif
                <p>Publié le {{ $article->created_at->format('d/m/y') }}</p>
                <p><a href="{{ route('articles.show', $article->slug) }}">Lire l'article &rarr;</a></p>
            </div>
        @empty
            <p>Aucun article publié pour le moment.</p>
        @endforelse
    </div>

    {{ $articles->links() }}
@endsection
</x-app-layout>
