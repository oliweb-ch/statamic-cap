<div class="card p-4">
    <div class="flex items-center gap-2 mb-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-grey" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
        </svg>
        <h2 class="font-bold text-base">Cap CAPTCHA</h2>
    </div>

    @if (! $status)
        <div class="flex items-center gap-2 text-green-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="text-sm">{{ __('statamic-cap::messages.widget_no_issues') }}</span>
        </div>
    @else
        <div class="rounded p-3 text-sm {{ $status['type'] === 'unreachable' ? 'bg-orange-50 text-orange-800' : 'bg-red-50 text-red-800' }}">
            <p class="font-semibold mb-1">
                {{ $status['type'] === 'unreachable'
                    ? __('statamic-cap::messages.widget_unreachable_title')
                    : __('statamic-cap::messages.widget_misconfigured_title') }}
            </p>
            <p class="text-xs opacity-75 mb-2">{{ $status['at'] }}</p>

            @if ($status['type'] === 'unreachable')
                <p>{{ $status['message'] }}</p>
                @if ($status['fail_open'])
                    <p class="mt-2 font-semibold text-orange-900">
                        &#9888; {{ __('statamic-cap::messages.widget_fail_open_active') }}
                    </p>
                @endif
            @else
                <p>HTTP {{ $status['status_code'] }}</p>
            @endif

            <a href="{{ cp_route('statamic-cap.settings') }}" class="inline-block mt-2 text-xs underline">
                {{ __('statamic-cap::messages.widget_settings_link') }}
            </a>
        </div>
    @endif
</div>
