@extends('layout')

@section('title', 'Welcome — cjFriendCards')

@section('content')
<section class="terminal-welcome terminal-panel">
    <div class="terminal-kicker">// PERSONAL DIRECTORY</div>
    <h1>Keep your people<br><span class="terminal-accent">close<span aria-hidden="true">_</span></span></h1>
    <p>A little place for the people who make your world yours. Collect their details, remember birthdays, and trace the connections between them.</p>
    <div class="terminal-welcome-actions">
        <a class="terminal-button terminal-button-primary" href="{{ route('cards.index') }}">[ open cardbox ]</a>
        <a class="terminal-button" href="{{ route('cards.create') }}">[ + new card ]</a>
    </div>
    <div class="terminal-welcome-footer" aria-hidden="true">╰─ people &nbsp;·&nbsp; stories &nbsp;·&nbsp; connections ─╯</div>
</section>
@endsection
