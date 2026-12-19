<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Business;
use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.welcome';

    protected int|string|array $columnSpan = ['default' => 'full', 'md' => 'full', 'lg' => 'full', 'xl' => 'full'];

    protected static ?int $sort = -2;

    public function getPendingCount(): int
    {
        return Business::query()->where('status', 'pending')->count();
    }
}
