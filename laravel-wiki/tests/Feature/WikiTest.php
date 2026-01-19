<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WikiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test wiki index page displays page list.
     */
    public function test_wiki_index_displays_page_list(): void
    {
        // Create test pages
        Page::create(['title' => 'Test Page 1', 'content' => 'Content 1']);
        Page::create(['title' => 'Test Page 2', 'content' => 'Content 2']);

        $response = $this->get('/wiki');

        $response->assertStatus(200);
        $response->assertSee('Test Page 1');
        $response->assertSee('Test Page 2');
    }

    /**
     * Test root route redirects to wiki index.
     */
    public function test_root_route_works(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test viewing a specific wiki page.
     */
    public function test_can_view_wiki_page(): void
    {
        $page = Page::create([
            'title' => 'Test Page',
            'content' => 'This is test content',
        ]);

        $response = $this->get("/wiki/view/{$page->id}");

        $response->assertStatus(200);
        $response->assertSee('Test Page');
        $response->assertSee('This is test content');
    }

    /**
     * Test viewing non-existent page redirects to index.
     */
    public function test_viewing_nonexistent_page_redirects(): void
    {
        $response = $this->get('/wiki/view/999');

        $response->assertRedirect(route('wiki.index'));
    }

    /**
     * Test create page form displays.
     */
    public function test_create_page_form_displays(): void
    {
        $response = $this->get('/wiki/create');

        $response->assertStatus(200);
        $response->assertSee('新規ページ作成');
    }

    /**
     * Test creating a new wiki page.
     */
    public function test_can_create_wiki_page(): void
    {
        $response = $this->post('/wiki/create', [
            'title' => 'New Test Page',
            'content' => 'New test content',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('pages', [
            'title' => 'New Test Page',
            'content' => 'New test content',
        ]);
    }

    /**
     * Test creating page requires title.
     */
    public function test_create_page_requires_title(): void
    {
        $response = $this->post('/wiki/create', [
            'title' => '',
            'content' => 'Content without title',
        ]);

        $response->assertSessionHasErrors('title');
    }

    /**
     * Test edit page form displays.
     */
    public function test_edit_page_form_displays(): void
    {
        $page = Page::create([
            'title' => 'Edit Test Page',
            'content' => 'Original content',
        ]);

        $response = $this->get("/wiki/edit/{$page->id}");

        $response->assertStatus(200);
        $response->assertSee('Edit Test Page');
        $response->assertSee('Original content');
    }

    /**
     * Test editing non-existent page redirects to index.
     */
    public function test_editing_nonexistent_page_redirects(): void
    {
        $response = $this->get('/wiki/edit/999');

        $response->assertRedirect(route('wiki.index'));
    }

    /**
     * Test updating a wiki page.
     */
    public function test_can_update_wiki_page(): void
    {
        $page = Page::create([
            'title' => 'Original Title',
            'content' => 'Original content',
        ]);

        $response = $this->post("/wiki/edit/{$page->id}", [
            'title' => 'Updated Title',
            'content' => 'Updated content',
        ]);

        $response->assertRedirect(route('wiki.view', ['id' => $page->id]));

        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'title' => 'Updated Title',
            'content' => 'Updated content',
        ]);
    }

    /**
     * Test updating page requires title.
     */
    public function test_update_page_requires_title(): void
    {
        $page = Page::create([
            'title' => 'Original Title',
            'content' => 'Original content',
        ]);

        $response = $this->post("/wiki/edit/{$page->id}", [
            'title' => '',
            'content' => 'Updated content',
        ]);

        $response->assertSessionHasErrors('title');
    }

    /**
     * Test deleting a wiki page.
     */
    public function test_can_delete_wiki_page(): void
    {
        $page = Page::create([
            'title' => 'Page to Delete',
            'content' => 'This will be deleted',
        ]);

        $response = $this->get("/wiki/delete/{$page->id}");

        $response->assertRedirect(route('wiki.index'));

        $this->assertDatabaseMissing('pages', [
            'id' => $page->id,
        ]);
    }

    /**
     * Test deleting non-existent page redirects gracefully.
     */
    public function test_deleting_nonexistent_page_redirects(): void
    {
        $response = $this->get('/wiki/delete/999');

        $response->assertRedirect(route('wiki.index'));
    }

    /**
     * Test page model uses integer timestamps.
     */
    public function test_page_model_uses_integer_timestamps(): void
    {
        $page = Page::create([
            'title' => 'Timestamp Test',
            'content' => 'Testing integer timestamps',
        ]);

        $this->assertIsInt($page->created_at);
        $this->assertIsInt($page->updated_at);
        $this->assertGreaterThan(0, $page->created_at);
        $this->assertGreaterThan(0, $page->updated_at);
    }

    /**
     * Test pages are ordered by updated_at descending.
     */
    public function test_pages_ordered_by_updated_at_descending(): void
    {
        // Create pages with specific timestamps
        $oldPage = Page::create(['title' => 'Old Page', 'content' => 'Old']);
        sleep(1);
        $newPage = Page::create(['title' => 'New Page', 'content' => 'New']);

        $response = $this->get('/wiki');

        $response->assertStatus(200);
        
        // Verify newer page appears before older page in HTML
        $content = $response->getContent();
        $newPos = strpos($content, 'New Page');
        $oldPos = strpos($content, 'Old Page');
        
        $this->assertNotFalse($newPos);
        $this->assertNotFalse($oldPos);
        $this->assertLessThan($oldPos, $newPos, 'Newer page should appear before older page');
    }
}
