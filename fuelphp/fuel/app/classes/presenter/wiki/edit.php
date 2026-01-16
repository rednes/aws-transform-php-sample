<?php

class Presenter_Wiki_Edit extends Presenter
{
    public function view()
    {
        $page = $this->page;

        $this->set('page', $page);
    }
}
