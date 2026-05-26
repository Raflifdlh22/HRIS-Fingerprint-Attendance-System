<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;

class ClockWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.clock-widget';

    protected int|string|array $columnSpan = 'full';
}
