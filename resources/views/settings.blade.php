@extends('statamic::layout')
@section('title', 'Cap CAPTCHA')

@php
$inputClass = 'w-full block bg-white dark:bg-gray-900 border border-gray-300 with-contrast:border-gray-500 dark:border-gray-700 dark:with-contrast:border-gray-500 dark:inset-shadow-2xs dark:inset-shadow-black text-gray-925 dark:text-gray-300 placeholder:text-gray-500 dark:placeholder:text-gray-400/85 appearance-none antialiased shadow-ui-sm disabled:shadow-none disabled:opacity-50 not-prose text-base rounded-lg px-3 py-2 h-10 leading-[1.375rem]';
$labelClass = 'flex justify-between text-sm font-medium [&_button]:font-medium text-gray-925 select-none dark:text-gray-300 [&_button:has(svg)]:h-auto relative';
$descClass  = 'text-sm font-normal text-gray-600/90 dark:text-gray-400 st-text-trim-start [&_a]:underline [&_a:hover]:text-gray-700 dark:[&_a:hover]:text-gray-300 [&_code]:px-0.5 [&_code]:rounded-sm';
$fieldClass = 'min-w-0 grid md:grid-cols-2 items-start px-4.5 py-4 gap-y-3 md:gap-y-0 md:gap-x-5!';
@endphp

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

            {{-- Panel : configuration serveur --}}
            <div class="@container/panel relative bg-gray-150 dark:bg-gray-950/35 dark:inset-shadow-2xs dark:inset-shadow-black w-full rounded-2xl mb-4 max-[600px]:p-1.25 p-1.75 [&:has(>[data-ui-panel-header])]:pt-0 focus-none">
                <header class="px-4.5 py-3 flex items-center justify-between" data-ui-panel-header="">
                    <div class="font-medium antialiased flex items-center gap-2 text-sm tracking-tight text-gray-700 dark:text-white">
                        {{ __('statamic-cap::messages.section_server') }}
                    </div>
                </header>
                <div class="bg-white dark:bg-gray-850 rounded-xl ring ring-gray-200 dark:ring-x-0 dark:ring-b-0 dark:ring-gray-700/80 shadow-ui-md divide-y divide-gray-200 dark:divide-gray-800">

                    <div class="{{ $fieldClass }}">
                        <div class="flex flex-col gap-1.5">
                            <label class="{{ $labelClass }}">
                                {{ __('statamic-cap::messages.field_endpoint') }}
                                <span class="text-red-500 font-normal ml-0.5">*</span>
                            </label>
                            <p class="{{ $descClass }}">{{ __('statamic-cap::messages.field_endpoint_hint') }}</p>
                        </div>
                        <div>
                            <div class="group/input flex w-full" data-ui-input-group="">
                                <div class="group/input relative block w-full st-text-legibility" data-ui-input="">
                                    <input type="url"
                                           name="endpoint"
                                           value="{{ old('endpoint', $settings['endpoint'] ?? '') }}"
                                           class="{{ $inputClass }}"
                                           required
                                           placeholder="https://cap.example.com/your-site-key/">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="{{ $fieldClass }}">
                        <div class="flex flex-col gap-1.5">
                            <label class="{{ $labelClass }}">
                                {{ __('statamic-cap::messages.field_token_field') }}
                            </label>
                            <p class="{{ $descClass }}">{{ __('statamic-cap::messages.field_token_field_hint') }}</p>
                        </div>
                        <div>
                            <div class="group/input flex w-full" data-ui-input-group="">
                                <div class="group/input relative block w-full st-text-legibility" data-ui-input="">
                                    <input type="text"
                                           name="token_field"
                                           value="{{ old('token_field', $settings['token_field'] ?? 'cap-token') }}"
                                           class="{{ $inputClass }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="{{ $fieldClass }}">
                        <div class="flex flex-col gap-1.5">
                            <label class="{{ $labelClass }}">
                                {{ __('statamic-cap::messages.field_timeout') }}
                            </label>
                            <p class="{{ $descClass }}">{{ __('statamic-cap::messages.field_timeout_hint') }}</p>
                        </div>
                        <div class="max-w-24">
                            <div class="group/input flex w-full" data-ui-input-group="">
                                <div class="group/input relative block w-full st-text-legibility" data-ui-input="">
                                    <input type="number"
                                           name="timeout"
                                           value="{{ old('timeout', $settings['timeout'] ?? 5) }}"
                                           class="{{ $inputClass }}"
                                           min="1"
                                           max="60">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Panel : options --}}
            <div class="@container/panel relative bg-gray-150 dark:bg-gray-950/35 dark:inset-shadow-2xs dark:inset-shadow-black w-full rounded-2xl mb-6 max-[600px]:p-1.25 p-1.75 [&:has(>[data-ui-panel-header])]:pt-0 focus-none">
                <header class="px-4.5 py-3 flex items-center justify-between" data-ui-panel-header="">
                    <div class="font-medium antialiased flex items-center gap-2 text-sm tracking-tight text-gray-700 dark:text-white">
                        {{ __('statamic-cap::messages.section_options') }}
                    </div>
                </header>
                <div class="bg-white dark:bg-gray-850 rounded-xl ring ring-gray-200 dark:ring-x-0 dark:ring-b-0 dark:ring-gray-700/80 shadow-ui-md divide-y divide-gray-200 dark:divide-gray-800">

                    <div class="{{ $fieldClass }}">
                        <div class="flex flex-col gap-1.5">
                            <label class="{{ $labelClass }}">{{ __('statamic-cap::messages.field_fail_open') }}</label>
                            <p class="{{ $descClass }}">{{ __('statamic-cap::messages.field_fail_open_hint') }}</p>
                        </div>
                        <div class="flex items-center gap-2 h-full">
                            <input type="hidden" name="fail_open" value="0">
                            <input type="checkbox"
                                   name="fail_open"
                                   value="1"
                                   @checked(old('fail_open', $settings['fail_open'] ?? false))>
                        </div>
                    </div>

                    <div class="{{ $fieldClass }}">
                        <div class="flex flex-col gap-1.5">
                            <label class="{{ $labelClass }}">{{ __('statamic-cap::messages.field_hide_attribution') }}</label>
                            <p class="{{ $descClass }}">{{ __('statamic-cap::messages.field_hide_attribution_hint') }}</p>
                        </div>
                        <div class="flex items-center gap-2 h-full">
                            <input type="hidden" name="hide_attribution" value="0">
                            <input type="checkbox"
                                   name="hide_attribution"
                                   value="1"
                                   @checked(old('hide_attribution', $settings['hide_attribution'] ?? false))>
                        </div>
                    </div>

                    <div class="{{ $fieldClass }}">
                        <div class="flex flex-col gap-1.5">
                            <label class="{{ $labelClass }}">{{ __('statamic-cap::messages.field_wasm_cdn_fallback') }}</label>
                            <p class="{{ $descClass }}">{{ __('statamic-cap::messages.field_wasm_cdn_fallback_hint') }}</p>
                        </div>
                        <div class="flex items-center gap-2 h-full">
                            <input type="hidden" name="wasm_cdn_fallback" value="0">
                            <input type="checkbox"
                                   name="wasm_cdn_fallback"
                                   value="1"
                                   @checked(old('wasm_cdn_fallback', $settings['wasm_cdn_fallback'] ?? false))>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flex px-2 sm:px-0 pb-8">
                <button type="submit" class="relative inline-flex items-center justify-center whitespace-nowrap shrink-0 font-medium antialiased cursor-pointer no-underline disabled:[&_svg]:opacity-30 disabled:cursor-not-allowed [&_svg]:shrink-0 dark:[&_svg]:text-white bg-linear-to-b from-primary/90 to-primary hover:bg-primary-hover text-white disabled:opacity-60 disabled:text-white dark:disabled:text-white border border-primary-border shadow-ui-md inset-shadow-2xs inset-shadow-white/25 disabled:inset-shadow-none dark:disabled:inset-shadow-none [&_svg]:text-white [&_svg]:opacity-60 px-4 h-10 text-sm gap-2 rounded-lg">
                    {{ __('statamic-cap::messages.save') }}
                </button>
            </div>

        </form>

    </div>

@endsection
