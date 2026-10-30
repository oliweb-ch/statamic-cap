<?php

namespace StatamicCap\Widgets;

use Illuminate\Support\Facades\Cache;
use Statamic\Widgets\Widget;

class CapStatusWidget extends Widget
{
    public static $handle = 'cap_status';

    public function html(): string
    {
        return view('statamic-cap::widgets.cap-status', [
            'status' => Cache::get('statamic_cap_server_status'),
        ])->render();
    }
}
