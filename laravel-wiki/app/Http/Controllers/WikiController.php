<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WikiController extends Controller
{
    /**
     * Display a listing of wiki pages.
     *
     * @return View
     */
    public function index(): View
    {
        $pages = Page::orderBy('updated_at', 'desc')->get();
        $total = $pages->count();

        return view('wiki.index', [
            'pages' => $pages,
            'total' => $total,
            'page_title' => 'Wiki',
            'subtitle' => 'ナレッジを共有・管理しましょう',
        ]);
    }

    /**
     * Display the specified wiki page.
     *
     * @param  int  $id
     * @return View|RedirectResponse
     */
    public function view(int $id): View|RedirectResponse
    {
        $page = Page::find($id);

        if (!$page) {
            return redirect()->route('wiki.index');
        }

        return view('wiki.view', [
            'page' => $page,
            'page_title' => $page->title,
            'title' => $page->title,
            'back_link' => route('wiki.index'),
            'back_link_text' => 'ページ一覧に戻る',
            'created_at' => date('Y/m/d H:i', $page->created_at),
            'updated_at' => date('Y/m/d H:i', $page->updated_at),
        ]);
    }

    /**
     * Show the form for creating a new wiki page.
     *
     * @return View
     */
    public function create(): View
    {
        return view('wiki.create', [
            'title' => '新規ページ作成',
            'page_title' => '新規ページ作成',
            'subtitle' => '新しいWikiページを作成しましょう',
            'back_link' => route('wiki.index'),
            'back_link_text' => 'ページ一覧に戻る',
        ]);
    }

    /**
     * Store a newly created wiki page in storage.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $page = Page::create([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
        ]);

        return redirect()->route('wiki.view', ['id' => $page->id]);
    }

    /**
     * Show the form for editing the specified wiki page.
     *
     * @param  int  $id
     * @return View|RedirectResponse
     */
    public function edit(int $id): View|RedirectResponse
    {
        $page = Page::find($id);

        if (!$page) {
            return redirect()->route('wiki.index');
        }

        return view('wiki.edit', [
            'page' => $page,
            'title' => $page->title . 'を編集',
            'page_title' => 'ページを編集',
            'subtitle' => $page->title,
            'back_link' => route('wiki.view', ['id' => $page->id]),
            'back_link_text' => 'ページに戻る',
        ]);
    }

    /**
     * Update the specified wiki page in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $page = Page::find($id);

        if (!$page) {
            return redirect()->route('wiki.index');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $page->title = $validated['title'];
        $page->content = $validated['content'] ?? '';
        $page->save();

        return redirect()->route('wiki.view', ['id' => $page->id]);
    }

    /**
     * Remove the specified wiki page from storage.
     *
     * @param  int  $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $page = Page::find($id);

        if ($page) {
            $page->delete();
        }

        return redirect()->route('wiki.index');
    }
}

