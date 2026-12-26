<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Parcelly') — Smart Campus Locker</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-parcelly-dark { background-color: #112224; }
        .bg-parcelly-card { background-color: #162B2E; }
        .bg-parcelly-lime { background-color: #D4F469; }
        .text-parcelly-lime { color: #D4F469; }
    </style>
</head>
<body class="bg-[#F6F8F5] text-[#112224] min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-parcelly-dark text-white flex flex-col justify-between min-h-screen fixed left-0 top-0 bottom-0 z-20">
        <div>
            <!-- Logo -->
            <div class="px-6 py-6 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-parcelly-lime flex items-center justify-center text-[#112224] font-bold text-lg">
                    <svg class="w-5 h-5" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-tight">Parcelly</span>
            </div>

            <!-- Nav -->
            <div class="px-4 mt-4">
                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40 mb-2">Workspace</p>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-parcelly-lime' : 'text-white/75 hover:bg-white/5 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            My Deliveries
                        </span>
                        @if(request()->routeIs('dashboard')) <span class="w-1.5 h-1.5 rounded-full bg-parcelly-lime"></span> @endif
                    </a>

                    <a href="{{ route('courier') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('courier') ? 'bg-white/10 text-parcelly-lime' : 'text-white/75 hover:bg-white/5 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/></svg>
                            Courier Intake
                        </span>
                        @if(request()->routeIs('courier')) <span class="w-1.5 h-1.5 rounded-full bg-parcelly-lime"></span> @endif
                    </a>

                    <a href="{{ route('terminal') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('terminal') ? 'bg-white/10 text-parcelly-lime' : 'text-white/75 hover:bg-white/5 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                            Locker Terminal
                        </span>
                        @if(request()->routeIs('terminal')) <span class="w-1.5 h-1.5 rounded-full bg-parcelly-lime"></span> @endif
                    </a>

                    <a href="{{ route('admin') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin') ? 'bg-white/10 text-parcelly-lime' : 'text-white/75 hover:bg-white/5 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            Admin Console
                        </span>
                        @if(request()->routeIs('admin')) <span class="w-1.5 h-1.5 rounded-full bg-parcelly-lime"></span> @endif
                    </a>
                </nav>
            </div>
        </div>

        <!-- Bottom User Profile -->
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center justify-between gap-2 px-2 py-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div id="sidebar-avatar" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-xs font-semibold text-parcelly-lime shrink-0">--</div>
                    <div class="min-w-0">
                        <p id="sidebar-name" class="text-sm font-medium truncate">Guest</p>
                        <p id="sidebar-role" class="text-xs text-white/50 truncate">Not signed in</p>
                    </div>
                </div>
                <button onclick="logout()" title="Sign out" class="text-white/50 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-4 h-4" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                </button>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 ml-64 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="h-16 bg-white/80 backdrop-blur border-b border-gray-200/70 px-8 flex items-center justify-between sticky top-0 z-10">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">@yield('portal_label', 'Parcelly Portal')</span>
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-gray-600">@yield('page_title', 'My Deliveries')</span>
            </div>
        </header>

        <main class="p-8 max-w-6xl w-full mx-auto flex-1">
            @yield('content')
        </main>
    </div>

    <script>
        const TOKEN_KEY = 'parcelly_token';
        const USER_KEY = 'parcelly_user';

        function getToken() { return localStorage.getItem(TOKEN_KEY); }
        function getUser() {
            try { return JSON.parse(localStorage.getItem(USER_KEY)); } catch { return null; }
        }

        function authHeaders() {
            return {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${getToken()}`
            };
        }

        function requireAuth() {
            if (!getToken()) {
                window.location.href = '{{ route('login') }}';
                return false;
            }
            return true;
        }

        async function logout() {
            if (getToken()) {
                try {
                    await fetch('/api/logout', { method: 'POST', headers: authHeaders() });
                } catch {}
            }
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(USER_KEY);
            window.location.href = '{{ route('login') }}';
        }

        // Populate sidebar user
        document.addEventListener('DOMContentLoaded', () => {
            const user = getUser();
            if (user) {
                document.getElementById('sidebar-name').textContent = user.name || user.email;
                document.getElementById('sidebar-role').textContent = (user.role || '').replace('_', ' ').toUpperCase();
                const initials = (user.name || user.email || 'U').split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();
                document.getElementById('sidebar-avatar').textContent = initials;
            }
        });
    </script>
    @stack('scripts')
</body>
</html>