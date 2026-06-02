import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Sortable = Sortable;

Alpine.start();

// Kanban init — runs after this module executes (deferred)
document.addEventListener('DOMContentLoaded', initKanbanIfPresent);
// Fallback if DOMContentLoaded already fired
if (document.readyState !== 'loading') initKanbanIfPresent();

function initKanbanIfPresent() {
    const board = document.getElementById('kanban-board');
    if (!board) return; // not on kanban page

    const indicator = document.getElementById('save-indicator');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let saveTimer;

    function syncOrder() {
        clearTimeout(saveTimer);
        if (indicator) { indicator.classList.remove('hidden'); indicator.classList.add('flex'); }

        const payload = [];
        document.querySelectorAll('.kanban-col').forEach(col => {
            col.querySelectorAll('.kanban-card').forEach((card, idx) => {
                payload.push({ id: parseInt(card.dataset.id), status: col.dataset.status, order: idx });
            });
        });

        saveTimer = setTimeout(() => {
            fetch('/api/kanban/update-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ tasks: payload })
            })
            .then(r => r.json())
            .then(() => { if (indicator) { indicator.classList.add('hidden'); indicator.classList.remove('flex'); } })
            .catch(() => { if (indicator) { indicator.classList.add('hidden'); indicator.classList.remove('flex'); } });
        }, 400);
    }

    document.querySelectorAll('.kanban-col').forEach(col => {
        Sortable.create(col, {
            group:       'kanban',
            animation:   200,
            ghostClass:  'kanban-ghost',
            chosenClass: 'kanban-chosen',
            dragClass:   'kanban-drag',
            onEnd:       syncOrder,
        });
    });

    console.log('[RSAT] Kanban initialized on', document.querySelectorAll('.kanban-col').length, 'columns');
}
