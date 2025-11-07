<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('is_published', true)->latest();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('content', 'like', '%' . $searchTerm . '%');
            });
        }

        $articles = $query->paginate(10);

        return view('articles.index', compact('articles'));
    }
    

    public function create()
    {
        return view('articles.create');
    }

     public function store(Request $request)
    {
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_INI_SIZE) {
            return redirect()->back()->withInput()->withErrors(['image' => 'Fichier trop volumineux (limite serveur).']);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:articles,title',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2 MB
            'is_published' => 'nullable',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->has('is_published');

        $imagesDir = public_path('images');
        if (!is_dir($imagesDir)) {
            @mkdir($imagesDir, 0755, true);
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $imageName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $file->getClientOriginalExtension();
            $file->move($imagesDir, $imageName);
            $validated['image_path'] = 'images/' . $imageName;
        }
        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
        }

        Article::create($validated);

        return redirect()->route('home')->with('success', 'Article créé avec succès !');
    }


    public function show(Article $article)
    {
        if (!$article->is_published) {
            abort(404);
        }

        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => ['required','string','max:255', Rule::unique('articles','title')->ignore($article->id)],
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2 MB
            'is_published' =>'nullable',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            if ($article->image_path && file_exists(public_path($article->image_path))) {
                @unlink(public_path($article->image_path));
            }
            $file = $request->file('image');
            $imageName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $imageName);
            $validated['image_path'] = 'images/' . $imageName;
        } else {
            $validated['image_path'] = $article->image_path;
        }
        if (auth()->check() && !$article->user_id) {
            $validated['user_id'] = auth()->id();
        }

        $article->update($validated);

        return redirect()->route('home')->with('success', 'Article mis à jour avec succès !');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.index')->with('success','L\'article " '.$article->title .'" a été définitivement supprimé.');
    }
}
 