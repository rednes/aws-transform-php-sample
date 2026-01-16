<?php

class Presenter_Wiki_View extends Presenter
{
    public function view()
    {
        $page = $this->page;

        $this->set('page', $page);
        $this->set('created_at', date('Y/m/d H:i', $page->created_at));
        $this->set('updated_at', date('Y/m/d H:i', $page->updated_at));
    }
}
