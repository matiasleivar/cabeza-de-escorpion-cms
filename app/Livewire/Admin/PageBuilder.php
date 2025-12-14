<?php

namespace App\Livewire\Admin;

use App\Models\Page;
use Livewire\Component;

class PageBuilder extends Component
{
    public Page $page;
    public $blocks = [];

    public function mount(Page $page)
    {
        $this->blocks = $page->blocks ?? [];
    }

    public function addBlock($type)
    {
        $this->blocks[] = [
            'type' => $type,
            'data' => [],
        ];
    }

    public function save()
    {
        $this->page->update([
            'blocks' => $this->blocks,
        ]);
    }

    public function render()
    {
        return view('admin.pages.builder');
    }
}

