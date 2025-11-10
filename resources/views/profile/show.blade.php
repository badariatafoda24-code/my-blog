<!-- resources/views/Profile/show.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center mb-6">
                    <img src="{{ $user->avatar_url }}"
                         alt="{{ $user->name }}" 
                         width="96" 
                         height="96" 
                         class="rounded-full me-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $user->name }}
                        </h1>
                        <div class="text-gray-500 dark:text-gray-400">@{{ $user->username }}</div>
                        @if($user->bio)
                            <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $user->bio }}</p>
                        @endif
                        <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-600 dark:text-gray-400">
                            @if($user->location)
                                <span>📍 {{ $user->location }}</span>
                            @endif
                            @if($user->website)
                                <a href="{{ $user->website }}" target="_blank" rel="noopener" class="hover:underline">
                                    🌐 Site web
                                </a>
                            @endif
                            @if($user->twitter)
                                <a href="https://twitter.com/{{ ltrim($user->twitter,'@') }}" target="_blank" class="hover:underline">
                                    🐦 Twitter
                                </a>
                            @endif
                            @if($user->github)
                                <a href="https://github.com/{{ $user->github }}" target="_blank" class="hover:underline">
                                    💻 GitHub
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Articles</h2>
                    @forelse($articles as $article)
                        <div class="mb-6 pb-6 border-b border-gray-200 dark:border-gray-700 last:border-0">
                            <a href="{{ route('articles.show', $article) }}" 
                               class="text-xl font-semibold text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400">
                                {{ $article->title }}
                            </a>
                            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $article->created_at->format('d M Y') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">Aucun article publié pour le moment.</p>
                    @endforelse

                    {{ $articles->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>