<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Gym Admin | Tailwind</title>
    @vite('resources/css/app.css')@vite('resources/js/app.js')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gym-dark': '#0f172a',
                        'gym-primary': '#3b82f6',
                        'gym-sidebar': '#1e293b', // Warna biru gelap sidebar
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        /* Custom Scrollbar for Sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }

        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Active Link Indicator */
        .nav-link.active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%);
            color: #60a5fa;
            border-left: 4px solid #3b82f6;
        }
    </style>
</head>

<body class="h-full font-sans text-slate-900">

    <div id="sidebarOverlay" onclick="toggleMobileSidebar()"
        class="fixed inset-0 bg-slate-900/50 z-40 hidden backdrop-blur-sm transition-opacity opacity-0"></div>

    @include('layouts.partials.sidebar')

    <main id="mainWrapper" class="sidebar-transition lg:ml-64 min-h-screen flex flex-col">

        <header
            class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-30 px-4 sm:px-8 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button onclick="toggleMobileSidebar()"
                    class="lg:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-600">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <nav class="hidden sm:flex items-center text-sm font-medium text-slate-500">
                    <span class="hover:text-gym-primary cursor-pointer">Pages</span>
                    <i data-lucide="chevron-right" class="w-4 h-4 mx-2 text-slate-300"></i>
                    <span class="hover:text-gym-primary cursor-pointer">Dashboard</span>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <button class="relative p-2 rounded-full hover:bg-slate-100 text-slate-600 transition-colors">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
                <div class="h-6 w-[1px] bg-slate-200 mx-1"></div>
                <form method="POST" action="#" class="m-0">
                    <button
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors text-sm font-semibold">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span class="hidden md:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="p-2 sm:p-8 flex-1 space-y-6 bg-gray-100">
            @yield('content')
        </div>
    </main>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        const sidebar = document.getElementById('sidebarMenu');
        const mainWrapper = document.getElementById('mainWrapper');
        const overlay = document.getElementById('sidebarOverlay');
        const sidebarContents = document.querySelectorAll('.sidebar-content');

        function toggleSidebar() {
            const isCollapsed = sidebar.classList.contains('w-64');

            if (isCollapsed) {
                // Collapse
                sidebar.classList.replace('w-64', 'w-20');
                mainWrapper.classList.replace('lg:ml-64', 'lg:ml-20');
                sidebarContents.forEach(el => el.classList.add('hidden'));
            } else {
                // Expand
                sidebar.classList.replace('w-20', 'w-64');
                mainWrapper.classList.replace('lg:ml-20', 'lg:ml-64');
                sidebarContents.forEach(el => el.classList.remove('hidden'));
            }
        }

        function toggleMobileSidebar() {
            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.add('opacity-100'), 10);
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.replace('opacity-100', 'opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
                document.body.style.overflow = '';
            }
        }
    </script>
</body>

</html>