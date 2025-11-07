<?php 
namespace App\Policies;

use App\Models\User;
use App\Models\Article;

class ArticlePolicy{
    public function delete(User $user, Article $article): bool
    {
        return $article->user_id && $user->id === $article->user_id;
    }
}