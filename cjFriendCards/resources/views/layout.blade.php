<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'cjFriendCards')</title>
    <script>
        try {
            var savedTheme = localStorage.getItem('cjfriendcards-theme');
            if (savedTheme === 'light' || savedTheme === 'dark') document.documentElement.dataset.theme = savedTheme;
        } catch (error) { /* Default to dark when storage is unavailable. */ }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/htmx.org"></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="terminal-header">
        <div class="terminal-header-inner">
            <a class="terminal-brand" href="{{ route('cards.index') }}"><span aria-hidden="true">╭─ </span>cjFriendCards<span aria-hidden="true"> ─╮</span></a>
            <button id="theme-toggle" class="terminal-theme-toggle" type="button" aria-label="Use light theme" aria-pressed="false">[ <span aria-hidden="true">☾</span> <span class="theme-label">dark</span> ]</button>
            <nav class="terminal-nav" aria-label="Main navigation">
                <a href="{{ route('cards.index') }}">[ cards ]</a>
                <a href="{{ route('cards.birthday-calendar') }}">[ birthdays ]</a>
                <a href="{{ route('cards.relationship-graph') }}">[ graph ]</a>
                <a class="terminal-nav-primary" href="{{ route('cards.create') }}">[ + new card ]</a>
            </nav>
        </div>
    </header>
    <main id="main-content" class="terminal-main">
        @if ($message = Session::get('success'))
            <div class="terminal-notice" role="status">{{ $message }}</div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
