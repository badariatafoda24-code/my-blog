<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Mon Blog Laravel</title>
    <style>
        /* Reset et structure de base */
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif; margin: 0; background-color: #f8f8f8; color: #333; }
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }

        /* --- Barre de Navigation (Dashboard) --- */
        .navbar { background-color: white; border-bottom: 1px solid #e6e6e6; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .navbar-brand { font-size: 1.5em; font-weight: bold; color: #333; text-decoration: none; }

        /* Section droite de la barre */
        .navbar-actions { display: flex; align-items: center; gap: 20px; }

        /* Bouton Écrire (similaire à Medium) */
        .write-btn { background-color: #007bff; color: white; border: none; padding: 8px 15px; border-radius: 20px; font-weight: 500; text-decoration: none; cursor: pointer; transition: background-color 0.2s; }
        .write-btn:hover { background-color: #0056b3; }

        /* Barre de recherche (simple) */
        .search-bar input { border: 1px solid #ccc; padding: 8px 12px; border-radius: 20px; font-size: 0.9em; width: 200px; }

        /* Icônes (simulées par des lettres/symboles) */
        .icon { font-size: 1.2em; color: #777; cursor: pointer; }

        /* --- Style des Articles --- */
        .article-card { background-color: white; border: 1px solid #ddd; padding: 25px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .article-card h2 a { color: #333; text-decoration: none; font-size: 1.8em; }
        .article-card h2 a:hover { color: #007bff; }
        .article-card p { color: #555; }
    </style>

    </head>
<body>
    <header class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">MyBlog</a>

        <div class="navbar-actions">
            <form method="GET" action="{{ route('home') }}" class="search-bar">
                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher..."
                />
                    <a href="{{ route('articles.create') }}" class="write-btn">Écrire</a>

                    <!-- <span class="icon" title="Notifications">🔔</span>

                    <span class="icon" title="Profil">👤</span> -->
                    </form>
        </div>
            </header>

    <main class="container">
        @yield('content')
    </main>

    </body>
</html>
