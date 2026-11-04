@extends('statamic::layout')
@section('title', 'Cap CAPTCHA')

@section('content')

    <div class="max-w-page mx-auto">

        <header class="relative flex flex-wrap items-center justify-between gap-4 px-2 sm:px-0 py-6 max-md:pb-8 md:py-8">
            <h1 class="text-[25px] leading-[1.25] st-text-legibility font-medium antialiased flex items-center gap-2.5 md:flex-1">
                Cap CAPTCHA
            </h1>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <button form="cap-settings-form" type="submit" class="relative inline-flex items-center justify-center whitespace-nowrap shrink-0 font-medium antialiased cursor-pointer no-underline disabled:[&_svg]:opacity-30 disabled:cursor-not-allowed [&_svg]:shrink-0 dark:[&_svg]:text-white bg-linear-to-b from-primary/90 to-primary hover:bg-primary-hover text-white disabled:opacity-60 disabled:text-white dark:disabled:text-white border border-primary-border shadow-ui-md inset-shadow-2xs inset-shadow-white/25 disabled:inset-shadow-none dark:disabled:inset-shadow-none [&_svg]:text-white [&_svg]:opacity-60 px-4 h-10 text-sm gap-2 rounded-lg">
                    {{ __('statamic-cap::messages.save') }}
                </button>
            </div>
        </header>

        @if (session('success'))
            <div class="rounded-xl ring ring-green-200 dark:ring-green-700/50 bg-green-50 dark:bg-green-950/40 text-green-800 dark:text-green-300 shadow-ui-sm px-4 py-3 mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($alert ?? null)
            <div class="rounded-xl ring {{ $alert['type'] === 'unreachable' ? 'ring-orange-200 dark:ring-orange-700/50 bg-orange-50 dark:bg-orange-950/40 text-orange-800 dark:text-orange-300' : 'ring-red-200 dark:ring-red-700/50 bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300' }} shadow-ui-sm px-4 py-3 mb-6">
                <p class="font-semibold text-sm">
                    @if ($alert['type'] === 'unreachable')
                        {{ __('statamic-cap::messages.alert_unreachable_title') }}
                    @else
                        {{ __('statamic-cap::messages.alert_misconfigured_title') }}
                    @endif
                </p>
                <p class="text-sm mt-1">
                    @if ($alert['type'] === 'unreachable')
                        {{ __('statamic-cap::messages.alert_unreachable_body', ['message' => $alert['message'], 'endpoint' => $alert['endpoint']]) }}
                    @else
                        {{ __('statamic-cap::messages.alert_misconfigured_body', ['code' => $alert['status_code'], 'endpoint' => $alert['endpoint']]) }}
                    @endif
                </p>
                @if (($alert['fail_open'] ?? false) && $alert['type'] === 'unreachable')
                    <p class="text-sm font-semibold mt-1">
                        {{ __('statamic-cap::messages.alert_fail_open_warning') }}
                    </p>
                @endif
                <p class="text-xs opacity-60 mt-1.5">{{ $alert['at'] }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl ring ring-red-200 dark:ring-red-700/50 bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300 shadow-ui-sm p-4 mb-6">
                <ul class="list-disc list-inside text-sm space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="cap-settings-form" method="POST" action="{{ cp_route('statamic-cap.settings.update') }}">
            @csrf

            <section class="space-y-6">

                {{-- Panel : configuration serveur --}}
                <div class="@container/panel relative bg-gray-150 dark:bg-gray-950/35 dark:inset-shadow-2xs dark:inset-shadow-black w-full rounded-2xl mb-8 max-[600px]:p-1.25 p-1.75 [&:has(>[data-ui-panel-header])]:pt-0 focus-none">
                    <header class="px-4.5 py-3 flex items-center justify-between" data-ui-panel-header="">
                        <div class="font-medium antialiased flex items-center gap-2 text-sm tracking-tight text-gray-700 dark:text-white">
                            {{ __('statamic-cap::messages.section_server') }}
                        </div>
                    </header>
                    <div class="bg-white dark:bg-gray-850 rounded-xl ring ring-gray-200 dark:ring-x-0 dark:ring-b-0 dark:ring-gray-700/80 shadow-ui-md divide-y divide-gray-100 dark:divide-gray-700/50">

                        <div class="px-4 sm:px-4.5 py-5">
                            <label class="block font-medium text-sm text-gray-800 dark:text-gray-100 mb-1.5">
                                {{ __('statamic-cap::messages.field_endpoint') }}
                                <span class="text-red-500 ml-0.5">*</span>
                            </label>
                            <input type="url"
                                   name="endpoint"
                                   value="{{ old('endpoint', $settings['endpoint'] ?? '') }}"
                                   class="input-text w-full"
                                   required
                                   placeholder="https://cap.example.com/your-site-key/">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">{{ __('statamic-cap::messages.field_endpoint_hint') }}</p>
                        </div>

                        <div class="px-4 sm:px-4.5 py-5">
                            <label class="block font-medium text-sm text-gray-800 dark:text-gray-100 mb-1.5">
                                {{ __('statamic-cap::messages.field_token_field') }}
                            </label>
                            <input type="text"
                                   name="token_field"
                                   value="{{ old('token_field', $settings['token_field'] ?? 'cap-token') }}"
                                   class="input-text w-64">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">{{ __('statamic-cap::messages.field_token_field_hint') }}</p>
                        </div>

                        <div class="px-4 sm:px-4.5 py-5">
                            <label class="block font-medium text-sm text-gray-800 dark:text-gray-100 mb-1.5">
                                {{ __('statamic-cap::messages.field_timeout') }}
                            </label>
                            <input type="number"
                                   name="timeout"
                                   value="{{ old('timeout', $settings['timeout'] ?? 5) }}"
                                   class="input-text w-24"
                                   min="1"
                                   max="60">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">{{ __('statamic-cap::messages.field_timeout_hint') }}</p>
                        </div>

                    </div>
                </div>

                {{-- Panel : options --}}
                <div class="@container/panel relative bg-gray-150 dark:bg-gray-950/35 dark:inset-shadow-2xs dark:inset-shadow-black w-full rounded-2xl mb-8 max-[600px]:p-1.25 p-1.75 [&:has(>[data-ui-panel-header])]:pt-0 focus-none">
                    <header class="px-4.5 py-3 flex items-center justify-between" data-ui-panel-header="">
                        <div class="font-medium antialiased flex items-center gap-2 text-sm tracking-tight text-gray-700 dark:text-white">
                            {{ __('statamic-cap::messages.section_options') }}
                        </div>
                    </header>
                    <div class="bg-white dark:bg-gray-850 rounded-xl ring ring-gray-200 dark:ring-x-0 dark:ring-b-0 dark:ring-gray-700/80 shadow-ui-md divide-y divide-gray-100 dark:divide-gray-700/50">

                        <div class="px-4 sm:px-4.5 py-5">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="hidden" name="fail_open" value="0">
                                <input type="checkbox"
                                       name="fail_open"
                                       value="1"
                                       class="mt-0.5 shrink-0"
                                       @checked(old('fail_open', $settings['fail_open'] ?? false))>
                                <div>
                                    <span class="block font-medium text-sm text-gray-800 dark:text-gray-100">{{ __('statamic-cap::messages.field_fail_open') }}</span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('statamic-cap::messages.field_fail_open_hint') }}</p>
                                </div>
                            </label>
                        </div>

                        <div class="px-4 sm:px-4.5 py-5">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="hidden" name="hide_attribution" value="0">
                                <input type="checkbox"
                                       name="hide_attribution"
                                       value="1"
                                       class="mt-0.5 shrink-0"
                                       @checked(old('hide_attribution', $settings['hide_attribution'] ?? false))>
                                <div>
                                    <span class="block font-medium text-sm text-gray-800 dark:text-gray-100">{{ __('statamic-cap::messages.field_hide_attribution') }}</span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('statamic-cap::messages.field_hide_attribution_hint') }}</p>
                                </div>
                            </label>
                        </div>

                        <div class="px-4 sm:px-4.5 py-5">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="hidden" name="wasm_cdn_fallback" value="0">
                                <input type="checkbox"
                                       name="wasm_cdn_fallback"
                                       value="1"
                                       class="mt-0.5 shrink-0"
                                       @checked(old('wasm_cdn_fallback', $settings['wasm_cdn_fallback'] ?? false))>
                                <div>
                                    <span class="block font-medium text-sm text-gray-800 dark:text-gray-100">{{ __('statamic-cap::messages.field_wasm_cdn_fallback') }}</span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('statamic-cap::messages.field_wasm_cdn_fallback_hint') }}</p>
                                </div>
                            </label>
                        </div>

                    </div>
                </div>

            </section>

            <div class="flex px-2 sm:px-0 pb-8">
                <button type="submit" class="relative inline-flex items-center justify-center whitespace-nowrap shrink-0 font-medium antialiased cursor-pointer no-underline disabled:[&_svg]:opacity-30 disabled:cursor-not-allowed [&_svg]:shrink-0 dark:[&_svg]:text-white bg-linear-to-b from-primary/90 to-primary hover:bg-primary-hover text-white disabled:opacity-60 disabled:text-white dark:disabled:text-white border border-primary-border shadow-ui-md inset-shadow-2xs inset-shadow-white/25 disabled:inset-shadow-none dark:disabled:inset-shadow-none [&_svg]:text-white [&_svg]:opacity-60 px-4 h-10 text-sm gap-2 rounded-lg">
                    {{ __('statamic-cap::messages.save') }}
                </button>
            </div>

        </form>

    </div>

@endsection
