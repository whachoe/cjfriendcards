<!-- Relationships List -->
<div class="bg-primary-light rounded-lg shadow p-6 border border-primary-accent">
    <h3 class="text-lg font-semibold text-primary-dark mb-4">Relationships</h3>

    @php
        $allRelationships = collect();
        if (isset($relationships)) {
            $allRelationships = $relationships;
        }
        if (isset($relatedRelationships)) {
            $allRelationships = $allRelationships->concat($relatedRelationships);
        }
    @endphp

    @if ($allRelationships->isEmpty())
        <p class="text-primary-danger text-center py-4">No relationships yet. Add one below!</p>
    @else
        <div class="space-y-3">
            {{-- Direct relationships (where this card is card_id) --}}
            @foreach ($relationships ?? [] as $rel)
                <div class="p-4 bg-primary-light rounded border border-primary-accent flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <a href="{{ route('cards.show', $rel->relatedCard) }}" class="text-primary-accent hover:underline font-medium">
                                {{ $rel->relatedCard->full_name }}
                            </a>
                            <span class="bg-primary-light text-primary-dark text-xs font-semibold px-2 py-1 rounded border border-primary-accent">
                                {{ ucfirst(str_replace('_', ' ', $rel->relationship_type)) }}
                            </span>
                        </div>
                        @if ($rel->notes)
                            <p class="text-sm text-primary-dark">{{ $rel->notes }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2 ml-4">
                        <button
                            type="button"
                            data-edit-relationship data-type="{{ $rel->relationship_type }}" data-notes="{{ $rel->notes }}" data-url="{{ route('relationships.update', [$card, $rel]) }}"
                            aria-label="Edit relationship with {{ $rel->relatedCard->full_name }}"
                            class="text-primary-dark hover:text-primary-danger text-sm"
                        >
                            ✎
                        </button>
                        <form action="{{ route('relationships.destroy', [$card, $rel]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this relationship?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Delete relationship with {{ $rel->relatedCard->full_name }}" class="text-primary-danger hover:text-primary-dark text-sm">✕</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Edit Relationship Modal (hidden by default) -->
<div id="edit_modal" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-primary-light rounded-lg shadow p-6 max-w-md w-full mx-4 border border-primary-accent">
        <h3 id="edit-modal-title" class="text-lg font-semibold text-primary-dark mb-4">Edit Relationship</h3>

        <form id="edit_form" method="POST">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label for="edit_relationship_type" class="block text-sm font-medium text-primary-dark mb-2">Relationship Type *</label>
                <select name="relationship_type" id="edit_relationship_type" required
                        class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    <option value="friend">Friend</option>
                    <option value="colleague">Colleague</option>
                    <option value="family">Family</option>
                    <option value="spouse">Spouse</option>
                    <option value="child">Child</option>
                    <option value="parent">Parent</option>
                    <option value="acquaintance">Acquaintance</option>
                    <option value="ex-partner">Ex-Partner</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="edit_notes" class="block text-sm font-medium text-primary-dark mb-2">Notes</label>
                <textarea name="notes" id="edit_notes" rows="2"
                          class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger"></textarea>
            </div>

            <div class="flex gap-2 justify-end">
                <button type="button" data-close-relationship-modal class="px-4 py-2 text-primary-dark bg-primary-secondary rounded hover:brightness-110 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary-accent text-white rounded hover:brightness-110 transition">Update</button>
            </div>
        </form>
    </div>
</div>
