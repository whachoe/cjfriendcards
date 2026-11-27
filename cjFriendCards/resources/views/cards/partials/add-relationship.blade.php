<!-- Add Relationship Form -->
<div class="bg-primary-light rounded-lg shadow p-6 border border-primary-accent">
    <h3 class="text-lg font-semibold text-primary-dark mb-4">Add New Relationship</h3>

    <form action="{{ route('relationships.store', $card) }}" method="POST" hx-boost="true" data-relationship-form data-autocomplete-url="{{ route('relationships.autocomplete', $card) }}">
        @csrf

        <div class="mb-4">
            <label for="unique_name_search" class="block text-sm font-medium text-primary-dark mb-2">Card *</label>
            <input
                type="hidden"
                name="related_card_id"
                id="related_card_id"
                required
                class="related_card_id_input"
            />
            <input
                type="text"
                id="unique_name_search"
                placeholder="Search by card name..."
                autocomplete="off"
                aria-controls="autocomplete_results" aria-expanded="false"
                class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger"
            />
            <div id="autocomplete_results" class="mt-2 border border-primary-accent rounded-lg hidden max-h-48 overflow-y-auto bg-primary-light"></div>
            @error('related_card_id')
                <p class="text-primary-danger text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="relationship_type" class="block text-sm font-medium text-primary-dark mb-2">Relationship Type *</label>
            <select name="relationship_type" id="relationship_type" required
                    class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                <option value="">Select a relationship type</option>
                <option value="friend">Friend</option>
                <option value="colleague">Colleague</option>
                <option value="family">Family</option>
                <option value="spouse">Spouse</option>
                <option value="child">Child</option>
                <option value="parent">Parent</option>
                <option value="acquaintance">Acquaintance</option>
                <option value="ex-partner">Ex-Partner</option>
            </select>
            @error('relationship_type')
                <p class="text-primary-danger text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="relationship_notes" class="block text-sm font-medium text-primary-dark mb-2">Notes</label>
            <textarea name="notes" id="relationship_notes" rows="2"
                      class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger"></textarea>
            @error('notes')
                <p class="text-primary-danger text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-primary-accent text-white px-6 py-2 rounded hover:brightness-110 transition">Add Relationship</button>
    </form>
</div>
