<?php

class Controller_Wiki extends Controller_Template
{
    public $template = 'template';

    public function action_index()
    {
        $this->template->page_title = 'Wiki';
        $this->template->subtitle = 'ナレッジを共有・管理しましょう';

        $presenter = Presenter::forge('wiki/index');
        $presenter->pages = Model_Page::find('all', array(
            'order_by' => array('updated_at' => 'desc'),
        ));
        $this->template->content = $presenter;
    }

    public function action_view($id = null)
    {
        if (!$id) {
            return Response::redirect('wiki');
        }

        $page = Model_Page::find($id);

        if (!$page) {
            return Response::redirect('wiki');
        }

        $this->template->title = $page->title;
        $this->template->page_title = $page->title;
        $this->template->back_link = Uri::create('wiki');
        $this->template->back_link_text = 'ページ一覧に戻る';

        $presenter = Presenter::forge('wiki/view');
        $presenter->page = $page;
        $this->template->content = $presenter;
    }

    public function action_create()
    {
        if (Input::method() == 'POST') {
            $title = Input::post('title');
            $content = Input::post('content');

            $page = Model_Page::forge(array(
                'title' => $title,
                'content' => $content,
            ));

            if ($page->save()) {
                return Response::redirect('wiki/view/' . $page->id);
            }
        }

        $this->template->title = '新規ページ作成';
        $this->template->page_title = '新規ページ作成';
        $this->template->subtitle = '新しいWikiページを作成しましょう';
        $this->template->back_link = Uri::create('wiki');
        $this->template->back_link_text = 'ページ一覧に戻る';

        $this->template->content = Presenter::forge('wiki/create');
    }

    public function action_edit($id = null)
    {
        if (!$id) {
            return Response::redirect('wiki');
        }

        $page = Model_Page::find($id);
        if (!$page) {
            return Response::redirect('wiki');
        }

        if (Input::method() == 'POST') {
            $page->title = Input::post('title');
            $page->content = Input::post('content');

            if ($page->save()) {
                return Response::redirect('wiki/view/' . $page->id);
            }
        }

        $this->template->title = $page->title . 'を編集';
        $this->template->page_title = 'ページを編集';
        $this->template->subtitle = $page->title;
        $this->template->back_link = Uri::create('wiki/view/' . $page->id);
        $this->template->back_link_text = 'ページに戻る';

        $presenter = Presenter::forge('wiki/edit');
        $presenter->page = $page;
        $this->template->content = $presenter;
    }

    public function action_delete($id = null)
    {
        if ($id) {
            $page = Model_Page::find($id);
            if ($page) {
                $page->delete();
            }
        }
        return Response::redirect('wiki');
    }
}
