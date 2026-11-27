@extends('layout')
@section('title', 'Cardbox — cjFriendCards')
@section('content')
<div class="terminal-page-heading">
    <div><p class="terminal-kicker">// YOUR PEOPLE</p><h1>cardbox<span class="terminal-accent" aria-hidden="true">_</span></h1><p class="terminal-muted">A directory of the people in your life.</p></div>
    <div class="terminal-toolbar">
        <a class="terminal-button" href="{{ route('cards.index', ['sort_order' => $nextSortOrder]) }}" aria-label="Sort by last name {{ $sortOrder === 'asc' ? 'descending' : 'ascending' }}">[ last name {{ $sortOrder === 'asc' ? '↑' : '↓' }} ]</a>
        <div class="terminal-view-controls" role="group" aria-label="Card display">
            <button id="view-grid-btn" type="button" class="terminal-button active" aria-label="Grid view" aria-pressed="true">[ grid ]</button>
            <button id="view-list-btn" type="button" class="terminal-button" aria-label="List view" aria-pressed="false">[ list ]</button>
        </div>
    </div>
</div>
@if ($cards->isEmpty())
    <section class="terminal-panel terminal-empty"><h2>No cards yet<span aria-hidden="true">_</span></h2><p>Create your first friendship card.</p><a class="terminal-button terminal-button-primary" href="{{ route('cards.create') }}">[ + create card ]</a></section>
@else
    <div id="grid-view" class="terminal-card-grid">
        @foreach ($cards as $card)
            <article class="terminal-panel terminal-card">
                <form class="terminal-card-delete-form" action="{{ route('cards.destroy', $card) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button class="terminal-card-delete" type="submit" title="Delete card" aria-label="Delete {{ $card->full_name }}"><span aria-hidden="true">×</span></button>
                </form>
                <div class="terminal-panel-label">// FRIEND CARD</div>
                <h2>{{ $card->full_name }}</h2><p class="terminal-muted">{{ '@' . $card->unique_name }}</p>
                <dl class="terminal-details">
                    @if ($card->phone)<div><dt>phone</dt><dd>{{ $card->phone }}</dd></div>@endif
                    @if ($card->email_personal)<div><dt>email</dt><dd>{{ $card->email_personal }}</dd></div>@endif
                    @if ($card->birthday)<div><dt>birthday</dt><dd>{{ $card->birthday->format('M d, Y') }} ({{ $card->getAge() }})</dd></div>@endif
                </dl>
                <div class="terminal-card-actions">
                    <a class="terminal-button" href="{{ route('cards.show', $card) }}" aria-label="View {{ $card->full_name }}">[ view ]</a>
                    <a class="terminal-button" href="{{ route('cards.edit', $card) }}" aria-label="Edit {{ $card->full_name }}">[ edit ]</a>
                </div>
            </article>
        @endforeach
    </div>
    <div id="list-view" class="terminal-panel terminal-table-wrap hidden">
        <table class="terminal-table"><thead><tr><th scope="col">Name</th><th scope="col">Actions</th></tr></thead><tbody>
        @foreach ($cards as $card)
            <tr><td><a href="{{ route('cards.show', $card) }}">{{ $card->full_name }}</a><div class="terminal-muted">{{ '@' . $card->unique_name }}</div></td><td><div class="terminal-card-actions">
                <a class="terminal-button" href="{{ route('cards.show', $card) }}" aria-label="View {{ $card->full_name }}">[ view ]</a>
                <a class="terminal-button" href="{{ route('cards.edit', $card) }}" aria-label="Edit {{ $card->full_name }}">[ edit ]</a>
                <form class="terminal-card-delete-form" action="{{ route('cards.destroy', $card) }}" method="POST" onsubmit="return confirm('Are you sure?');">@csrf @method('DELETE')<button class="terminal-card-delete" type="submit" title="Delete card" aria-label="Delete {{ $card->full_name }}"><span aria-hidden="true">×</span></button></form>
            </div></td></tr>
        @endforeach
        </tbody></table>
    </div>
    <div class="terminal-export"><a class="terminal-button" href="{{ route('cards.export-csv') }}">[ export all to CSV ]</a></div>
    <script>
    (function () {
        const gridButton = document.getElementById('view-grid-btn'), listButton = document.getElementById('view-list-btn');
        function selectView(mode) {
            const grid = mode !== 'list';
            document.getElementById('grid-view').classList.toggle('hidden', !grid);
            document.getElementById('list-view').classList.toggle('hidden', grid);
            gridButton.classList.toggle('active', grid); listButton.classList.toggle('active', !grid);
            gridButton.setAttribute('aria-pressed', String(grid)); listButton.setAttribute('aria-pressed', String(!grid));
            try { localStorage.setItem('cardViewMode', grid ? 'grid' : 'list'); } catch (error) { /* Default remains available. */ }
        }
        gridButton.addEventListener('click', () => selectView('grid'));
        listButton.addEventListener('click', () => selectView('list'));
        try { selectView(localStorage.getItem('cardViewMode')); } catch (error) { selectView('grid'); }
    })();
    </script>
@endif
@endsection
