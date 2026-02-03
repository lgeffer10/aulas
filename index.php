<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-gray-50 antialiased">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>13e30 - Aulas</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        apple: {
                            gray: '#F5F5F7',
                            blue: '#0071E3',
                            text: '#1D1D1F'
                        }
                    }
                }
            }
        }
    </script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F5F7;
            color: #1D1D1F;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="h-full flex overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 glass-panel h-screen border-r border-gray-200 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 border-b border-gray-200/50">
            <h1 class="text-xl font-semibold tracking-tight">13e30</h1>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1">
            <a href="#"
                class="flex items-center px-4 py-2 text-sm font-medium rounded-lg bg-white/50 text-black shadow-sm">
                <svg class="mr-3 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dashboard
            </a>
            <a href="#"
                class="flex items-center px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-white/40 hover:text-black transition-colors">
                <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                Calendário
            </a>
        </nav>

        <div class="p-4 border-t border-gray-200/50">
            <button onclick="openClassModal()"
                class="w-full flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                + Nova Aula
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Top Bar -->
        <header class="h-16 glass-panel border-b border-gray-200 flex items-center justify-between px-6 z-10">
            <h2 class="text-lg font-medium text-gray-900">Minhas Aulas</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">Olá, Usuário</span>
                <div class="h-8 w-8 rounded-full bg-gray-300 overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name=User&background=random" alt="Avatar">
                </div>
            </div>
        </header>

        <!-- Scrollable Area -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8">
            <div id="classes-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Classes will be loaded here via JS -->
            </div>
        </div>
    </main>

    <!-- Create Class Modal -->
    <div id="create-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-filter backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg glass-panel">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modal-title">Nova Aula</h3>
                        <p class="mt-1 text-sm text-gray-500">Preencha as informações da aula.</p>
                    </div>
                    <form id="create-class-form" onsubmit="handleCreateClass(event)">
                        <div class="px-4 py-5 sm:p-6 space-y-4">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
                                <input type="text" name="title" id="title" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border">
                            </div>
                            <div>
                                <label for="description"
                                    class="block text-sm font-medium text-gray-700">Descrição</label>
                                <textarea name="description" id="description" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border"></textarea>
                            </div>
                            <div>
                                <label for="color" class="block text-sm font-medium text-gray-700">Cor</label>
                                <div class="mt-2 flex space-x-2">
                                    <input type="radio" name="color" value="blue" class="sr-only peer/blue"
                                        id="color-blue" checked>
                                    <label for="color-blue"
                                        class="w-6 h-6 rounded-full bg-blue-500 cursor-pointer ring-2 ring-offset-2 ring-transparent peer-checked/blue:ring-blue-500"></label>

                                    <input type="radio" name="color" value="green" class="sr-only peer/green"
                                        id="color-green">
                                    <label for="color-green"
                                        class="w-6 h-6 rounded-full bg-green-500 cursor-pointer ring-2 ring-offset-2 ring-transparent peer-checked/green:ring-green-500"></label>

                                    <input type="radio" name="color" value="purple" class="sr-only peer/purple"
                                        id="color-purple">
                                    <label for="color-purple"
                                        class="w-6 h-6 rounded-full bg-purple-500 cursor-pointer ring-2 ring-offset-2 ring-transparent peer-checked/purple:ring-purple-500"></label>

                                    <input type="radio" name="color" value="orange" class="sr-only peer/orange"
                                        id="color-orange">
                                    <label for="color-orange"
                                        class="w-6 h-6 rounded-full bg-orange-500 cursor-pointer ring-2 ring-offset-2 ring-transparent peer-checked/orange:ring-orange-500"></label>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit"
                                class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">Criar
                                Aula</button>
                            <button type="button" onclick="closeClassModal()"
                                class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>