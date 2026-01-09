<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Builder - Livewire PoC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        dark: {
                            bg: '#f8fafc',      // slate-50
                            card: '#ffffff',    // white
                            input: '#ffffff',   // white
                            hover: '#f1f5f9',   // slate-100
                            border: '#e2e8f0',  // slate-200
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .markdown-content h1 { font-size: 1.5rem; font-weight: bold; margin-bottom: 0.5rem; color: #0f172a; }
        .markdown-content h2 { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b; }
        .markdown-content p { margin-bottom: 0.5rem; color: #334155; }
        .markdown-content ul { list-style: disc; margin-left: 1.5rem; color: #334155; }
    </style>
    @livewireStyles
</head>
<body class="bg-dark-bg text-slate-900 min-h-screen font-sans">
    <header class="bg-dark-card border-b border-dark-border sticky top-0 z-40">
        <div class="max-w-screen-2xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <x-lucide-clipboard-edit class="w-6 h-6 text-blue-600" /> Form Builder
            </a>
            <nav class="flex gap-2">
                <a href="{{ route('forms') }}" class="px-4 py-2 rounded-lg hover:bg-dark-input transition text-sm {{ request()->routeIs('forms') ? 'bg-dark-input' : '' }}">
                    Forms
                </a>
                <a href="{{ route('builder') }}" class="px-4 py-2 rounded-lg hover:bg-dark-input transition text-sm {{ request()->routeIs('builder') ? 'bg-dark-input' : '' }}">
                    Builder
                </a>
            </nav>
        </div>
    </header>

    <main class="min-h-[calc(100vh-57px)]">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
