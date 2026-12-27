@extends('layouts.app')

@section('title', 'My Deliveries')
@section('portal_label', 'Recipient Portal')
@section('page_title', 'My Deliveries')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-[#112224]">
            Good day, <span id="user-first-name">Student</span>
        </h1>
        <p id="ready-summary" class="text-sm text-gray-500 mt-1">Loading your packages...</p>
    </div>
    <a href="{{ route('terminal') }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium text-[#112224] hover:bg-gray-50 transition">
        Open Locker Terminal
    </a>
</div>

<!-- Feedback Banner -->
<div id="toast" class="hidden mb-6 p-4 rounded-2xl text-sm font-medium border"></div>

<!-- Hero Card (Latest Ready Parcel) -->
<div id="hero-card" class="hidden bg-parcelly-dark text-white rounded-3xl p-8 mb-8 grid md:grid-cols-3 gap-6 items-center">
    <div class="md:col-span-2">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-parcelly-lime text-xs font-semibold uppercase tracking-wider mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-parcelly-lime"></span> Ready for Pickup
        </span>
        <h2 id="hero-courier" class="text-2xl font-bold mb-1">-</h2>
        <p id="hero-tracking" class="text-sm text-white/60 mb-5">Tracking #- </p>

        <div class="flex items-start gap-3 text-sm text-white/80 mb-6">
            <svg class="w-5 h-5 text-parcelly-lime shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
            <div>
                <p id="hero-location" class="font-semibold text-white">Locker Compartment</p>
                <p id="hero-station" class="text-white/50 text-xs">Campus Station</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('terminal') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-parcelly-lime text-[#112224] font-semibold text-sm hover:opacity-90 transition">
                Collect at Terminal &rarr;
            </a>
            <button id="hero-extend-btn" class="px-4 py-2.5 rounded-xl bg-white/10 text-white text-sm font-medium hover:bg-white/20 transition">
                Extend +24h
            </button>
            <button id="hero-delegate-btn" class="px-4 py-2.5 rounded-xl bg-white/10 text-white text-sm font-medium hover:bg-white/20 transition">
                Delegate Pickup
            </button>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-white/50 mb-2">Pickup Status</p>
        <p class="text-3xl font-bold text-parcelly-lime mb-1" id="hero-comp-num">-</p>
        <p class="text-xs text-white/60">Use your 6-digit OTP or QR code sent to your email to unlock.</p>
    </div>
</div>

<!-- Delegate Result Modal / Box -->
<div id="delegate-box" class="hidden mb-8 bg-white border border-gray-200 rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700 mb-1">Proxy Pickup Code Generated</p>
        <p class="text-sm text-gray-600">
            Parcel ID: <span id="delegate-parcel-id" class="font-bold text-[#112224]">-</span> — share this temporary 6-digit OTP with your friend:
        </p>
        <p id="delegate-otp" class="text-3xl font-bold tracking-widest text-[#112224] mt-2">------</p>
    </div>
    <button onclick="document.getElementById('delegate-box').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-100 text-sm font-medium">Dismiss</button>
</div>

<!-- All Deliveries Table -->
<div class="bg-white rounded-3xl border border-gray-200/80 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-lg text-[#112224]">Active &amp; Past Deliveries</h3>
        <span id="parcel-count" class="text-xs font-semibold text-gray-400">0 total</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50/70 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-6 py-3.5">Tracking #</th>
                    <th class="px-6 py-3.5">Courier</th>
                    <th class="px-6 py-3.5">Compartment</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="parcels-body" class="divide-y divide-gray-100">
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Loading parcels...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (!requireAuth()) throw new Error('Redirecting to login');

    const user = getUser();
    if (user?.name) {
        document.getElementById('user-first-name').textContent = user.name.split(' ')[0];
    }

    function showToast(msg, ok = true) {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.className = `mb-6 p-4 rounded-2xl text-sm font-medium border ${ok ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200'}`;
    }

    function statusBadge(status) {
        const map = {
            ready_for_pickup: 'bg-lime-100 text-lime-800',
            collected: 'bg-gray-100 text-gray-600',
            in_vault: 'bg-amber-100 text-amber-800'
        };
        const label = (status || '').replaceAll('_', ' ').toUpperCase();
        return `<span class="px-2.5 py-1 rounded-full text-[11px] font-semibold ${map[status] || 'bg-gray-100 text-gray-600'}">${label}</span>`;
    }

    async function extendParcel(id) {
        const res = await fetch(`/api/parcels/${id}/extend`, { method: 'POST', headers: authHeaders() });
        const data = await res.json();
        showToast(data.message || (res.ok ? 'Extended by 24 hours.' : 'Could not extend.'), res.ok);
        if (res.ok) loadParcels();
    }

   async function delegateParcel(id) {
        const res = await fetch(`/api/parcels/${id}/delegate`, { method: 'POST', headers: authHeaders() });
        const data = await res.json();
        if (res.ok) {
            const otp = data.data?.delegated_otp || data.delegated_otp || data.data?.otp || data.otp || 'Check Email';
            const parcelId = data.data?.parcel_id || id;
            document.getElementById('delegate-parcel-id').textContent = `#${parcelId}`;
            document.getElementById('delegate-otp').textContent = otp;
            document.getElementById('delegate-box').classList.remove('hidden');
            showToast('Temporary proxy pickup code generated!', true);
        } else {
            showToast(data.message || 'Could not generate proxy code.', false);
        }
    }

    async function loadParcels() {
        const res = await fetch('/api/parcels', { headers: authHeaders() });
        const json = await res.json();
        const parcels = json.data || json || [];

        const ready = parcels.filter(p => p.delivery_status === 'ready_for_pickup');
        document.getElementById('ready-summary').textContent = `You have ${ready.length} package${ready.length === 1 ? '' : 's'} ready for pickup.`;
        document.getElementById('parcel-count').textContent = `${parcels.length} total`;

        const hero = document.getElementById('hero-card');
        if (ready.length > 0) {
            const p = ready[0];
            hero.classList.remove('hidden');
            document.getElementById('hero-courier').textContent = p.courier_company || 'Parcel Delivery';
            document.getElementById('hero-tracking').textContent = `Tracking #${p.tracking_number}`;
            document.getElementById('hero-location').textContent = p.compartment ? `Locker ${p.compartment.compartment_number}` : 'Central Mailroom';
            document.getElementById('hero-station').textContent = p.compartment?.station?.station_name || 'Smart Campus Station';
            document.getElementById('hero-comp-num').textContent = p.compartment?.compartment_number || 'VAULT';
            document.getElementById('hero-extend-btn').onclick = () => extendParcel(p.id);
            document.getElementById('hero-delegate-btn').onclick = () => delegateParcel(p.id);
        } else {
            hero.classList.add('hidden');
        }

        const tbody = document.getElementById('parcels-body');
        if (parcels.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">No parcels found.</td></tr>';
            return;
        }

        tbody.innerHTML = parcels.map(p => `
            <tr class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-semibold text-[#112224]">
                    ${p.tracking_number}
                    <span class="block text-xs font-normal text-gray-400">Parcel ID: #${p.id}</span>
                </td>
                <td class="px-6 py-4 text-gray-600">${p.courier_company || '-'}</td>
                <td class="px-6 py-4 text-gray-600">${p.compartment ? p.compartment.compartment_number : 'Mailroom Vault'}</td>
                <td class="px-6 py-4">${statusBadge(p.delivery_status)}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    ${p.delivery_status === 'ready_for_pickup' ? `
                        <button onclick="extendParcel(${p.id})" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium">+24h</button>
                        <button onclick="delegateParcel(${p.id})" class="px-3 py-1.5 rounded-lg bg-[#112224] text-white hover:opacity-90 text-xs font-medium">Delegate</button>
                    ` : `<span class="text-xs text-gray-400">—</span>`}
                </td>
            </tr>
        `).join('');
    }

    loadParcels();
</script>
@endpush