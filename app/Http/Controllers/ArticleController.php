<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Support\PublicImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function publicIndex(): View
    {
        return view('articles.index', [
            'articles' => Article::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function publicShow(Article $article): View
    {
        abort_unless($article->status === 'published' && $article->published_at !== null && $article->published_at->lte(now()), 404);

        return view('articles.show', ['article' => $article]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $articles = Article::query()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('category', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', ['articles' => $articles]);
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(Request $request, PublicImageStorage $images): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['title']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $images->store($request->file('thumbnail'), 'articles');
        }

        Article::query()->create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', ['article' => $article]);
    }

    public function update(Request $request, Article $article, PublicImageStorage $images): RedirectResponse
    {
        $validated = $this->validatedData($request, $article);
        $requestedSlug = ($validated['slug'] ?? '') ?: ($article->title === $validated['title'] ? $article->slug : $validated['title']);
        $validated['slug'] = $this->uniqueSlug($requestedSlug, $article->id);

        $oldThumbnail = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $newThumbnail = $images->store($request->file('thumbnail'), 'articles');
            $validated['thumbnail'] = $newThumbnail;
        }

        $article->update($validated);

        if ($request->hasFile('thumbnail')) {
            $images->delete($oldThumbnail);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article, PublicImageStorage $images): RedirectResponse
    {
        $thumbnail = $article->thumbnail;
        $article->delete();
        $images->delete($thumbnail);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Article $article = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('articles', 'slug')->ignore($article)],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:30000'],
            'category' => ['required', 'string', 'max:100'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date', 'required_if:status,published'],
        ]);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'artikel';
        $slug = $base;
        $suffix = 2;

        while (Article::query()
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
