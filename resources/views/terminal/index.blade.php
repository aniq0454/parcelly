@extends('layouts.app')

@section('title', 'Locker Terminal')
@section('portal_label', 'Station Hardware')
@section('page_title', 'Locker Terminal')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight text-[#112224]">Locker terminal</h1>
    <p class="text-sm text-gray-500 mt-1">Touchscreen verification experience to unlock a compartment with your 6-digit OTP.</p>
</div>

<div class="max-w-xl mx-auto bg-parcelly-dark rounded-[2rem] p-3 shadow-xl">
    <div class="bg-white rounded-[1.5rem] p-8">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-parcelly-lime flex items-center justify-center text-[#112224] font-bold">P</div>
                <span class="font-bold text-[#112224]">Parcelly</span>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> HUB-01 &middot; Online
            </span>
        </div>

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-[#112224]">Pick up your package</h2>
            <p class="text-sm text-gray-500 mt-1">Enter your Parcel ID and 6-digit pickup PIN to unlock.</p>
        </div>

        <div id="term-msg" class="hidden mb-5 p-3.5 rounded-xl text-sm font-medium border text-center"></div>

        <form id="collect-form" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Parcel ID</label>
                <input type="number" id="parcel_id" required placeholder="e.g. 1"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 text-center text-lg font-semibold focus:ring-2 focus:ring-[#112224] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">6-Digit Pickup PIN (OTP)</label>
                <input type="text" id="otp" required maxlength="6" placeholder="123456"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 text-center text-2xl font-bold tracking-[0.4em] focus:ring-2 focus:ring-[#112224] focus:outline-none">
            </div>
            <button type="submit" id="collect-btn"
                class="w-full py-3.5 rounded-xl bg-parcelly-lime text-[#112224] font-bold text-sm hover:opacity-90 transition">
                Unlock Compartment
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (!requireAuth()) throw new Error('Redirecting to login');

    document.getElementById('collect-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = document.getElementById('term-msg');
        const btn = document.getElementById('collect-btn');
        const parcelId = document.getElementById('parcel_id').value.trim();
        const otp = document.getElementById('otp').value.trim();

        msg.classList.add('hidden');
        btn.disabled = true;
        btn.textContent = 'Verifying...';

        try {
            const res = await fetch(`/api/parcels/${parcelId}/collect`, {
                method: 'POST',
                headers: authHeaders(),
                body: JSON.stringify({ passcode: otp, otp: otp })
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Invalid or expired PIN.');

            msg.textContent = data.message || 'Door unlocked! Please collect your parcel.';
            msg.className = 'mb-5 p-3.5 rounded-xl text-sm font-medium border text-center bg-emerald-50 text-emerald-800 border-emerald-200';
            e.target.reset();
        } catch (ex) {
            msg.textContent = ex.message;
            msg.className = 'mb-5 p-3.5 rounded-xl text-sm font-medium border text-center bg-red-50 text-red-700 border-red-200';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Unlock Compartment';
        }
    });
</script>
@endpush