<?php

namespace App\View\Components;

use App\Dashboard\Area;
use Illuminate\View\Component;
use Illuminate\View\View;

/** Page frame of the admin and vendor dashboards: <x-dashboard-layout title="Inbox">. */
class DashboardLayout extends Component
{
    public readonly Area $area;

    public function __construct(public readonly ?string $title = null)
    {
        $this->area = Area::for(request()->user(), admin: request()->is('admin*'));
    }

    public function render(): View
    {
        return view('components.layouts.dashboard', ['notices' => $this->area->notices()]);
    }
}
