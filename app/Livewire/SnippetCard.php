<?php

namespace App\Livewire;

use App\Models\Snippet;
use Livewire\Component;

class SnippetCard extends Component
{
    public Snippet $snippet;

    public function render()
    {
        return view('livewire.snippet-card');
    }
}