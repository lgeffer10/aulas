// c:\wamp64\www\aulas\assets\js\class_detail.js

const urlParams = new URLSearchParams(window.location.search);
const classId = urlParams.get('id');

if (!classId) {
    window.location.href = 'index.php';
}

document.addEventListener('DOMContentLoaded', () => {
    fetchClassDetails();
    fetchNotes();
});

let currentClass = null;

async function fetchClassDetails() {
    try {
        // Since we don't have a single GET /classes/id endpoint yet, we fetch all and find (not efficient but fine for prototype)
        // Or better, update api/classes.php to support ?id=X for single fetch?
        // Let's just fetch all for now or optimize later.
        // Actually, let's implement the filter in JS for now as the API returns all.
        const response = await fetch('api/classes.php');
        const classes = await response.json();
        currentClass = classes.find(c => c.id == classId);

        if (currentClass) {
            document.getElementById('class-title').innerText = currentClass.title;
            document.getElementById('class-desc').innerText = currentClass.description || '';
            document.title = `${currentClass.title} - 13e30`;
        } else {
            alert('Aula não encontrada');
            window.location.href = 'index.php';
        }
    } catch (error) {
        console.error('Error fetching class details:', error);
    }
}

async function fetchNotes() {
    try {
        const response = await fetch(`api/notes.php?class_id=${classId}`);
        const notes = await response.json();
        renderNotes(notes);
    } catch (error) {
        console.error('Error fetching notes:', error);
    }
}

function renderNotes(notes) {
    const list = document.getElementById('notes-list');
    list.innerHTML = '';

    if (notes.length === 0) {
        list.innerHTML = `<p class="text-center text-gray-400 text-sm mt-10">Nenhuma anotação ainda.</p>`;
        return;
    }

    notes.forEach(note => {
        const item = document.createElement('div');
        item.className = 'p-4 rounded-xl border border-gray-100 bg-white hover:shadow-md transition-shadow cursor-pointer text-sm group relative';

        const isSummary = note.type === 'summary';
        const badge = isSummary
            ? '<span class="inline-flex items-center rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-700 ring-1 ring-inset ring-purple-700/10 mb-2">IA Resumo</span>'
            : '<span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10 mb-2">Nota</span>';

        // Limit content preview
        const preview = note.content.length > 100 ? note.content.substring(0, 100) + '...' : note.content;
        // Escape HTML for safety in preview
        const safePreview = preview.replace(/</g, "&lt;").replace(/>/g, "&gt;");

        item.innerHTML = `
            <div class="flex justify-between items-start">
                ${badge}
                <button onclick="event.stopPropagation(); deleteNote(${note.id})" class="text-gray-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <p class="text-gray-600 whitespace-pre-wrap font-mono text-xs">${safePreview}</p>
            <p class="text-gray-300 text-xs mt-2 text-right">${new Date(note.created_at).toLocaleTimeString()} - ${new Date(note.created_at).toLocaleDateString()}</p>
        `;

        // On click, load specific note into editor? Or just view?
        // Let's make it view-only or copy to editor.
        item.onclick = () => {
            document.getElementById('note-editor').value = note.content;
        };

        list.appendChild(item);
    });
}

async function saveNote(type = 'note', contentOverride = null) {
    const content = contentOverride || document.getElementById('note-editor').value;
    if (!content.trim()) return;

    try {
        const response = await fetch('api/notes.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                class_id: classId,
                content: content,
                type: type
            })
        });

        if (response.ok) {
            fetchNotes();
            if (!contentOverride) document.getElementById('note-editor').value = ''; // Clear if manual save
        }
    } catch (error) {
        console.error('Error saving note:', error);
    }
}

async function aiStructure() {
    const content = document.getElementById('note-editor').value;
    if (!content.trim()) {
        alert('Escreva algo para a IA estruturar.');
        return;
    }

    const editor = document.getElementById('note-editor');
    const loading = document.getElementById('ai-loading');

    loading.classList.remove('hidden');

    try {
        const response = await fetch('api/ai_structure.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ content: content })
        });

        const data = await response.json();

        if (data.structured) {
            // Save the original first? Maybe not.
            // Save the structured version as a new 'summary' note
            await saveNote('summary', data.structured);
            // Optionally update editor with structured content
            editor.value = data.structured;
        }
    } catch (error) {
        console.error('AI Error:', error);
        alert('Erro ao processar com IA');
    } finally {
        loading.classList.add('hidden');
    }
}

async function deleteNote(id) {
    if (!confirm('Apagar esta nota?')) return;
    try {
        await fetch(`api/notes.php?id=${id}`, { method: 'DELETE' });
        fetchNotes();
    } catch (e) { console.error(e); }
}
