@extends('layouts.app')

@section('title', 'Courier Intake')
@section('portal_label', 'Courier Operations')
@section('page_title', 'Courier Intake')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight text-[#112224]">Ingest a package</h1>
    <p class="text-sm text-gray-500 mt-1">Scan, identify, and assign a locker compartment in under a minute.</p>
</div>

<div id="courier-toast" class="hidden mb-6 p-4 rounded-2xl text-sm font-medium border"></div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Left: Deposit Form -->
    <form id="deposit-form" class="lg:col-span-2 bg-white rounded-3xl border border-gray-200/80 p-8 space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
            <span class="w-7 h-7 rounded-lg bg-parcelly-dark text-white text-xs font-bold flex items-center justify-center">01</span>
            <div>
                <h2 class="font-bold text-[#112224]">Package &amp; Recipient Details</h2>
                <p class="text-xs text-gray-500">Enter the tracking number and recipient ID.</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="tracking_number" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Tracking Barcode</label>
                <input type="text" id="tracking_number" required placeholder="e.g. JT998877665MY"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#112224] focus:outline-none text-sm">
            </div>
            <div>
                <label for="courier_company" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Courier Company</label>
                <input type="text" id="courier_company" required placeholder="e.g. J&T Express"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#112224] focus:outline-none text-sm">
            </div>
            <div>
                <label for="recipient_id" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Recipient User ID</label>
                <input type="number" id="recipient_id" required placeholder="e.g. 4"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#112224] focus:outline-none text-sm">
            </div>
            <div>
                <label for="compartment_id" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Compartment Location (Optional)</label>
                <select id="compartment_id"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-white focus:ring-2 focus:ring-[#112224] focus:outline-none text-sm">
                    <option value="">Auto-assign first vacant matching size</option>
                </select>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2 pb-2 border-b border-gray-100">
            <span class="w-7 h-7 rounded-lg bg-parcelly-dark text-white text-xs font-bold flex items-center justify-center">02</span>
            <div>
                <h2 class="font-bold text-[#112224]">Select Package Size</h2>
                <p class="text-xs text-gray-500">Choose the smallest locker that safely fits the parcel.</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <label class="cursor-pointer">
                <input type="radio" name="size_category" value="small" class="peer sr-only">
                <div class="p-4 rounded-2xl border-2 border-gray-200 peer-checked:border-[#112224] peer-checked:bg-[#F6F8F5] transition">
                    <p class="font-bold text-sm text-[#112224]">Small</p>
                    <p class="text-xs text-gray-500 mt-0.5">Up to 8 &times; 6 &times; 4 in</p>
                </div>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="size_category" value="medium" checked class="peer sr-only">
                <div class="p-4 rounded-2xl border-2 border-gray-200 peer-checked:border-[#112224] peer-checked:bg-[#F6F8F5] transition">
                    <p class="font-bold text-sm text-[#112224]">Medium</p>
                    <p class="text-xs text-gray-500 mt-0.5">Up to 14 &times; 12 &times; 8 in</p>
                </div>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="size_category" value="large" class="peer sr-only">
                <div class="p-4 rounded-2xl border-2 border-gray-200 peer-checked:border-[#112224] peer-checked:bg-[#F6F8F5] transition">
                    <p class="font-bold text-sm text-[#112224]">Large</p>
                    <p class="text-xs text-gray-500 mt-0.5">Up to 22 &times; 16 &times; 16 in</p>
                </div>
            </label>
        </div>

        <button type="submit" id="deposit-btn"
            class="w-full py-3 rounded-xl bg-parcelly-dark text-white font-semibold text-sm hover:opacity-95 transition">
            Deposit Parcel &amp; Generate OTP / QR
        </button>
    </form>

    <!-- Right: Snapshot Card -->
    <div class="bg-parcelly-dark text-white rounded-3xl p-7 flex flex-col justify-between">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-parcelly-lime mb-2">Today's Activity</p>
            <h2 class="text-xl font-bold mb-6">Courier snapshot</h2>

            <div class="space-y-6">
                <div>
                    <p class="text-xs text-white/50 mb-1">Active Stations</p>
                    <p id="snap-stations" class="text-3xl font-bold text-parcelly-lime">-</p>
                </div>
                <div>
                    <p class="text-xs text-white/50 mb-1">Available Compartments</p>
                    <p id="snap-vacant" class="text-3xl font-bold">-</p>
                </div>
                <div>
                    <p class="text-xs text-white/50 mb-1">Last Deposit Status</p>
                    <p id="snap-last" class="text-sm text-white/80">No deposit in this session yet.</p>
                </div>
            </div>

            <!-- Generated OTP & QR Preview -->
            <div id="otp-qr-box" class="hidden mt-6 pt-6 border-t border-white/10 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-white/50">Parcel ID</p>
                        <p id="res-parcel-id" class="text-lg font-bold text-white">-</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] uppercase tracking-wider text-white/50">6-Digit OTP</p>
                        <p id="res-otp" class="text-2xl font-mono font-bold tracking-widest text-parcelly-lime">-</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-3 flex flex-col items-center">
                    <img id="res-qr-img" src="" alt="Generated Pickup QR Code" class="w-40 h-40 object-contain">
                    <a id="res-qr-link" href="#" target="_blank" rel="noopener"
                        class="mt-2 text-xs font-semibold text-[#112224] underline hover:opacity-75">
                        Open QR Image
                    </a>
                </div>
                <p id="res-expires" class="text-[11px] text-white/60 text-center"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (!requireAuth()) throw new Error('Redirecting to login');

    function showToast(msg, ok = true) {
        const el = document.getElementById('courier-toast');
        el.textContent = msg;
        el.className = `mb-6 p-4 rounded-2xl text-sm font-medium border ${ok ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200'}`;
    }

    async function loadStationsSnapshot() {
        try {
            const res = await fetch('/api/stations', { headers: authHeaders() });
            const json = await res.json();
            const stations = json.data || json || [];
            document.getElementById('snap-stations').textContent = stations.length;

            let vacant = 0;
            stations.forEach(s => {
                if (Array.isArray(s.compartments)) {
                    vacant += s.compartments.filter(c => c.availability_status === 'vacant').length;
                }
            });
            document.getElementById('snap-vacant').textContent = vacant || '—';
        } catch {}
    }

    async function loadVacantCompartments() {
        const select = document.getElementById('compartment_id');
        // Keep only the default auto-assign option
        select.innerHTML = '<option value="">Auto-assign first vacant matching size</option>';
        try {
            const res = await fetch('/api/compartments/vacant', { headers: authHeaders() });
            const json = await res.json();
            (json.data || []).forEach(c => {
                const station = c.station?.station_name ?? 'Unknown Station';
                const size = c.size_category.charAt(0).toUpperCase() + c.size_category.slice(1);
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = `${station} — Box ${c.compartment_number} (${size}) [ID: ${c.id}]`;
                select.appendChild(opt);
            });
        } catch (err) {
            console.error('Failed to load vacant compartments:', err);
        }
    }

    document.getElementById('deposit-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('deposit-btn');
        btn.disabled = true;
        btn.textContent = 'Depositing...';

        const size = document.querySelector('input[name="size_category"]:checked').value;
        const compId = document.getElementById('compartment_id').value;
        const payload = {
            tracking_number: document.getElementById('tracking_number').value.trim(),
            courier_company: document.getElementById('courier_company').value.trim(),
            recipient_id: parseInt(document.getElementById('recipient_id').value, 10),
            size_category: size,
        };
        if (compId) payload.compartment_id = parseInt(compId, 10);

        try {
            const res = await fetch('/api/parcels/deposit', {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Deposit failed.');

            showToast(data.message || 'Parcel deposited and notification sent!', true);
            document.getElementById('snap-last').textContent = `Deposited ${payload.tracking_number} (OTP sent to recipient).`;

            // Show OTP & QR preview using ParcelController's nested `data` object
            const info = data.data || data;
            const box = document.getElementById('otp-qr-box');
            if (box && (info.pickup_otp || info.qr_code_url || info.parcel?.id)) {
                box.classList.remove('hidden');
                if (info.parcel?.id) document.getElementById('res-parcel-id').textContent = info.parcel.id;
                if (info.pickup_otp) document.getElementById('res-otp').textContent = info.pickup_otp;
                if (info.qr_code_url) {
                    document.getElementById('res-qr-img').src = info.qr_code_url;
                    document.getElementById('res-qr-link').href = info.qr_code_url;
                }
                if (info.expires_at) {
                    document.getElementById('res-expires').textContent = `Expires: ${info.expires_at}`;
                }
            }

            e.target.reset();
            loadStationsSnapshot();
            loadVacantCompartments();
        } catch (ex) {
            showToast(ex.message, false);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Deposit Parcel & Generate OTP / QR';
        }
    });

    loadStationsSnapshot();
    loadVacantCompartments();
</script>
@endpush