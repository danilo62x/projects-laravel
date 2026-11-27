{{-- Shared <head> contents + window.PM bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Projetos — Kanban & Tarefas</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors projects/react src/data + stores).
    window.PM = {
        lists: @json(\App\Support\PmData::lists()),
        priorities: @json(\App\Support\PmData::priorities()),
        labels: @json(\App\Support\PmData::labels()),
        members: @json(\App\Support\PmData::members()),
        projects: @json(\App\Support\PmData::projects()),
        cards: @json(\App\Support\PmData::cards()),
        activity: @json(\App\Support\PmData::activity()),
        currentMemberId: {{ \App\Support\PmData::CURRENT_MEMBER_ID }},
        weekActivity: @json(\App\Support\PmData::weekActivity()),
        burndown: @json(\App\Support\PmData::burndown()),
        user: @json(session('user')),
    };
</script>
@stack('head')
