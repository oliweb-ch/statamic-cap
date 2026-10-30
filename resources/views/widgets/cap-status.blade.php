<div class="bg-white dark:bg-gray-850 rounded-xl ring ring-gray-200 dark:ring-x-0 dark:ring-b-0 dark:ring-gray-700/80 shadow-ui-md @container/widget min-h-54">
    <div class="flex h-full flex-col">

        <header class="flex items-center min-h-[49px] justify-between border-b border-gray-200 px-4.5 py-2 dark:border-gray-700">
            <a class="flex items-center gap-2 sm:gap-3" href="{{ cp_route('statamic-cap.settings') }}">
                <svg class="size-5 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Cap CAPTCHA</span>
            </a>
            <a href="{{ cp_route('statamic-cap.settings') }}"
               class="inline-flex items-center justify-center px-3 h-8 text-[0.8125rem] leading-tight font-medium rounded-lg border border-gray-300 bg-linear-to-b from-white to-gray-50 hover:to-gray-100 text-gray-900 shadow-ui-sm no-underline dark:from-gray-850 dark:to-gray-900 dark:border-gray-700/80 dark:text-gray-300 dark:shadow-ui-md">
                {{ __('statamic-cap::messages.widget_settings_link') }}
            </a>
        </header>

        <div class="flex flex-col px-4.5 py-4">
            @if (! $status)
                <div class="flex items-center gap-2 text-green-700 dark:text-green-400">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-sm font-medium">{{ __('statamic-cap::messages.widget_no_issues') }}</span>
                </div>
            @else
                <div class="rounded-lg border px-4 py-3 text-sm {{ $status['type'] === 'unreachable' ? 'border-orange-200 bg-orange-50 text-orange-800 dark:border-orange-700/50 dark:bg-orange-950/40 dark:text-orange-300' : 'border-red-200 bg-red-50 text-red-800 dark:border-red-700/50 dark:bg-red-950/40 dark:text-red-300' }}">
                    <p class="font-semibold">
                        {{ $status['type'] === 'unreachable'
                            ? __('statamic-cap::messages.widget_unreachable_title')
                            : __('statamic-cap::messages.widget_misconfigured_title') }}
                    </p>
                    <p class="text-xs opacity-60 mt-0.5 mb-2">{{ $status['at'] }}</p>

                    @if ($status['type'] === 'unreachable')
                        <p class="text-xs">{{ $status['message'] }}</p>
                        @if ($status['fail_open'])
                            <p class="mt-2 text-xs font-semibold">
                                &#9888; {{ __('statamic-cap::messages.widget_fail_open_active') }}
                            </p>
                        @endif
                    @else
                        <p class="text-xs">HTTP {{ $status['status_code'] }}</p>
                    @endif
                </div>
            @endif
        </div>

    </div>
</div>
