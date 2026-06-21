<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::query()
            ->with(['category', 'author'])
            ->published()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim().'%';

                $query->where(function ($subQuery) use ($term): void {
                    $subQuery
                        ->where('title', 'like', $term)
                        ->orWhere('excerpt', 'like', $term)
                        ->orWhere('content', 'like', $term);
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category'))
            ))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.articles.index', [
            'articles' => $articles,
            'categories' => ArticleCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless(
            $article->status === 'published'
                && (! $article->published_at || $article->published_at->isPast()),
            404
        );

        $article->increment('view_count');
        $article->refresh()->load(['category', 'author']);

        $plainContent = trim(strip_tags((string) $article->content));
        $wordCount = str_word_count($plainContent);
        $readingTime = max(1, (int) ceil($wordCount / 200));

        $related = Article::query()
            ->with('category')
            ->published()
            ->where('id', '!=', $article->getKey())
            ->when(
                $article->article_category_id,
                fn ($query) => $query->where('article_category_id', $article->article_category_id)
            )
            ->latest('published_at')
            ->limit(3)
            ->get();

        $previousArticle = Article::query()
            ->published()
            ->where('id', '<', $article->id)
            ->latest('id')
            ->first();

        $nextArticle = Article::query()
            ->published()
            ->where('id', '>', $article->id)
            ->oldest('id')
            ->first();

        return view('frontend.articles.show', compact(
            'article',
            'related',
            'readingTime',
            'previousArticle',
            'nextArticle'
        ));
    }
}
