<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function __construct(
        public mixed $profile = null,
        public mixed $socialLinks = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $keywords = null,
        public ?string $canonical = null,
        public ?string $ogType = null,
        public ?string $ogImage = null,
    ) {
    }

    public function render(): View
    {
        return view('layouts.app');
    }
}
