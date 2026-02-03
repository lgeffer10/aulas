<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-gray-50 antialiased">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Aula - 13e30</title>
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

        /* Custom scrollbar for better UX */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>
</head>

<body class="h-full flex flex-col md:flex-row overflow-hidden">

    <!-- Sidebar (Mini for details page) -->
    <aside class="w-20 glass-panel h-screen border-r border-gray-200 flex-col items-center py-6 hidden md:flex z-20">
        <a href="index.php" class="p-3 rounded-xl bg-gray-100 hover:bg-gray-200 transition-colors mb-8 group relative">
            <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            <span
                class="absolute left-14 bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Voltar</span>
        </a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Header -->
        <header class="h-16 glass-panel border-b border-gray-200 flex items-center justify-between px-6 z-10 shrink-0">
            <div>
                <h1 id="class-title" class="text-xl font-semibold text-gray-900">Carregando...</h1>
                <p id="class-desc" class="text-sm text-gray-500 truncate max-w-md hidden md:block"></p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="saveNote()"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-all">
                    Salvar Nota
                </button>
                <button onclick="aiStructure()"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-all relative group">
                    <svg class="h-5 w-5 mr-2 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    IA Resume
                    <span
                        class="absolute right-0 top-10 w-48 bg-black text-white text-xs p-2 rounded shadow-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50">Gera
                        um resumo estruturado da nota atual</span>
                </button>
            </div>
        </header>

        <!-- Content Grid -->
        <div class="flex-1 flex flex-col md:flex-row overflow-hidden">

            <!-- Editor Area -->
            <div class="flex-1 flex flex-col p-6 overflow-hidden">
                <div class="flex-1 glass-panel rounded-2xl p-1 relative flex flex-col shadow-sm">
                    <textarea id="note-editor"
                        class="flex-1 w-full h-full p-6 bg-transparent border-0 focus:ring-0 resize-none outline-none text-gray-800 text-lg leading-relaxed placeholder-gray-400"
                        placeholder="Comece a digitar suas anotações aqui..."></textarea>
                    <div id="ai-loading"
                        class="absolute inset-0 bg-white/50 backdrop-blur-sm z-10 hidden flex items-center justify-center rounded-2xl">
                        <div class="flex flex-col items-center">
                            <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600 mb-2"></div>
                            <span class="text-sm font-medium text-blue-600">A IA está pensando...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes List / AI Output Sidebar -->
            <div class="w-full md:w-96 bg-white border-l border-gray-200 flex flex-col z-0">
                <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-medium text-gray-900">Histórico & Resumos</h3>
                </div>
                <div id="notes-list" class="flex-1 overflow-y-auto p-4 space-y-4">
                    <!-- Notes will be loaded here -->
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/class_detail.js"></script>
</body>

</html>