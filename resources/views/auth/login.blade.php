<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Parcelly</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-parcelly-dark { background-color: #112224; }
        .bg-parcelly-lime { background-color: #D4F469; }
    </style>
</head>
<body class="bg-[#F6F8F5] min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-gray-200/80 p-8">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-10 rounded-xl bg-parcelly-lime flex items-center justify-center text-[#112224]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-[#112224] leading-tight">Parcelly</h1>
                <p class="text-xs text-gray-500">Smart Campus Parcel &amp; Locker System</p>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-[#112224] mb-1">Welcome back</h2>
        <p class="text-sm text-gray-500 mb-6">Sign in to manage your campus deliveries.</p>

        <div id="error-box" class="hidden mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-sm border border-red-200"></div>

        <form id="login-form" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Email</label>
                <input type="email" id="email" required value="student@parcelly.uitm.edu.my"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#112224] focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" id="password" required value="password"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#112224] focus:outline-none text-sm">
            </div>
            <button type="submit" id="submit-btn"
                class="w-full py-3 rounded-xl bg-parcelly-dark text-white font-semibold text-sm hover:opacity-95 transition">
                Sign In
            </button>
        </form>
    </div>

    <script>
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const err = document.getElementById('error-box');
            const btn = document.getElementById('submit-btn');
            err.classList.add('hidden');
            btn.disabled = true;
            btn.textContent = 'Signing in...';

            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value
                    })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Invalid credentials');

                localStorage.setItem('parcelly_token', data.token);
                localStorage.setItem('parcelly_user', JSON.stringify(data.user));

                if (data.user.role === 'admin' || data.user.role === 'mailroom_staff') {
                    window.location.href = '{{ route('admin') }}';
                } else if (data.user.role === 'courier') {
                    window.location.href = '{{ route('courier') }}';
                } else {
                    window.location.href = '{{ route('dashboard') }}';
                }
            } catch (ex) {
                err.textContent = ex.message;
                err.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Sign In';
            }
        });
    </script>
</body>
</html>