let relationshipModalOpener = null;

function initializeRelationshipForms() {
    document.querySelectorAll('[data-relationship-form]').forEach((form) => {
        if (form.dataset.bound) return;
        form.dataset.bound = 'true';
        const search = form.querySelector('#unique_name_search');
        const results = form.querySelector('#autocomplete_results');
        const selected = form.querySelector('#related_card_id');
        let requestNumber = 0;
        function hideResults() { results.classList.add('hidden'); search.setAttribute('aria-expanded', 'false'); }
        search.addEventListener('input', async () => {
            selected.value = '';
            const query = search.value.trim();
            const request = ++requestNumber;
            if (!query) { hideResults(); return; }
            try {
                const response = await fetch(`${form.dataset.autocompleteUrl}?q=${encodeURIComponent(query)}`);
                if (!response.ok) throw new Error('Search failed');
                const cards = await response.json();
                if (request !== requestNumber) return;
                results.replaceChildren();
                if (!cards.length) {
                    const empty = document.createElement('p'); empty.className = 'p-2'; empty.textContent = 'No results found'; results.append(empty);
                }
                cards.forEach((card) => {
                    const button = document.createElement('button');
                    button.type = 'button'; button.className = 'relationship-result'; button.textContent = card.display;
                    button.addEventListener('click', () => { selected.value = card.id; search.value = card.unique_name; hideResults(); search.focus(); });
                    results.append(button);
                });
                results.classList.remove('hidden'); search.setAttribute('aria-expanded', 'true');
            } catch (error) {
                if (request !== requestNumber) return;
                results.textContent = 'Could not load results.'; results.classList.remove('hidden'); search.setAttribute('aria-expanded', 'true');
            }
        });
        search.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') hideResults();
            if (event.key === 'ArrowDown') { const first = results.querySelector('button'); if (first) { event.preventDefault(); first.focus(); } }
        });
        results.addEventListener('keydown', (event) => { if (event.key === 'Escape') { hideResults(); search.focus(); } });
    });

    document.querySelectorAll('#edit_modal').forEach((modal) => {
        if (modal.dataset.bound) return;
        modal.dataset.bound = 'true';
        const close = () => { modal.classList.add('hidden'); if (relationshipModalOpener && relationshipModalOpener.isConnected) relationshipModalOpener.focus(); };
        modal.querySelector('[data-close-relationship-modal]').addEventListener('click', close);
        modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
        modal.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') { event.preventDefault(); close(); return; }
            if (event.key !== 'Tab') return;
            const focusable = [...modal.querySelectorAll('button, select, textarea, input:not([type="hidden"])')].filter((el) => !el.disabled);
            if (!focusable.length) return;
            const first = focusable[0], last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        });
    });
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-edit-relationship]');
    if (!button) return;
    const modal = document.getElementById('edit_modal');
    if (!modal) return;
    relationshipModalOpener = button;
    modal.querySelector('#edit_relationship_type').value = button.dataset.type;
    modal.querySelector('#edit_notes').value = button.dataset.notes;
    modal.querySelector('#edit_form').action = button.dataset.url;
    modal.classList.remove('hidden');
    modal.querySelector('#edit_relationship_type').focus();
});

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initializeRelationshipForms);
else initializeRelationshipForms();
document.addEventListener('htmx:afterSwap', initializeRelationshipForms);
