// c:\wamp64\www\aulas\assets\js\app.js

document.addEventListener('DOMContentLoaded', () => {
    fetchClasses();
});

function openClassModal() {
    document.getElementById('create-modal').classList.remove('hidden');
}

function closeClassModal() {
    document.getElementById('create-modal').classList.add('hidden');
}

async function fetchClasses() {
    try {
        const response = await fetch('api/classes.php');
        const classes = await response.json();
        renderClasses(classes);
    } catch (error) {
        console.error('Error fetching classes:', error);
    }
}

function renderClasses(classes) {
    const grid = document.getElementById('classes-grid');
    grid.innerHTML = '';

    if (classes.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full flex flex-col items-center justify-center text-gray-400 py-12">
                <svg class="h-16 w-16 mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <p class="text-lg font-medium">Nenhuma aula encontrada</p>
                <p class="text-sm">Clique em "Nova Aula" para começar.</p>
            </div>
        `;
        return;
    }

    classes.forEach(cls => {
        const colorClasses = {
            blue: 'bg-blue-50 text-blue-700 border-blue-200',
            green: 'bg-green-50 text-green-700 border-green-200',
            purple: 'bg-purple-50 text-purple-700 border-purple-200',
            orange: 'bg-orange-50 text-orange-700 border-orange-200'
        };

        const cardClass = colorClasses[cls.color] || colorClasses.blue;

        const card = document.createElement('div');
        card.className = `glass-panel rounded-2xl p-6 transition-all hover:shadow-lg cursor-pointer border border-transparent hover:border-blue-100 bg-white relative group`;
        card.onclick = () => window.location.href = `class_detail.php?id=${cls.id}`;
        card.innerHTML = `
            <div class="flex items-start justify-between mb-4">
                <div class="h-12 w-12 rounded-xl ${cardClass} flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <button onclick="event.stopPropagation(); deleteClass(${cls.id})" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">${cls.title}</h3>
            <p class="text-sm text-gray-500 line-clamp-2">${cls.description || 'Sem descrição'}</p>
            <div class="mt-4 flex items-center justify-between text-xs text-gray-400">
                <span>${new Date(cls.created_at).toLocaleDateString()}</span>
            </div>
        `;
        grid.appendChild(card);
    });
}

async function handleCreateClass(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    try {
        const response = await fetch('api/classes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            closeClassModal();
            form.reset();
            fetchClasses();
        } else {
            alert('Erro ao criar aula');
        }
    } catch (error) {
        console.error('Error creating class:', error);
    }
}

async function deleteClass(id) {
    if (!confirm('Tem certeza que deseja apagar esta aula?')) return;

    try {
        const response = await fetch(`api/classes.php?id=${id}`, {
            method: 'DELETE'
        });

        if (response.ok) {
            fetchClasses();
        }
    } catch (error) {
        console.error('Error deleting class:', error);
    }
}
