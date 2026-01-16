<?php

class Presenter_Wiki_Index extends Presenter
{
    public function view()
    {
        $pages = $this->pages;
        $total = count($pages);

        $this->set('pages', $pages);
        $this->set('total', $total);
    }
}
