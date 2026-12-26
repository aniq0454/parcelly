@extends('layouts.app')

@section('title', 'Admin Console')
@section('portal_label', 'Network Operations')
@section('page_title', 'Admin Console')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-[#112224]">Locker management</h1>
        <p class="text-sm text-gray-500 mt-1">Monitor capacity, parcel health, and station access across campus.</p>
    </div>
    <button onclick="document.getElementById('station-modal').classList.remove('hidden')"
        class="px-5 py-2.5 rounded-xl bg-parcelly-dark text-white text-sm font-semibold hover:opacity-95 transition">
        + Add station
    </button>
</div>

<div id="admin-toast" class="hidden mb-6 p-4 rounded-2xl text-sm font-medium border"></div>

<!-- KPI Cards -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6">
        <p class="text-xs font-semibold text-gray-500 mb-2">Active Stations</p>
        <p id="kpi-stations" class="text-3xl font-bold text-[#112224]">-</p>
    </div>
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6">
        <p class="text-xs font-semibold text-gray-500 mb-2">Network Occupancy</p>
        <p id="kpi-occupancy" class="text-3xl font-bold text-[#112224]">-</p>
    </div>
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6">
        <p class="text-xs font-semibold text-gray-500 mb-2">Overdue Parcels</p>
        <p id="kpi-overdue" class="text-3xl font-bold text-amber-600">-</p>
    </div>
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6">
        <p class="text-xs font-semibold text-gray-500 mb-2">Total Parcels</p>
        <p id="kpi-parcels" class="text-3xl font-bold text-[#112224]">-</p>
    </div>
</div>

<!-- Stations Table -->
<div class="bg-white rounded-3xl border border-gray-200/80 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100">
        <h2 class="font-bold text-lg text-[#112224]">Locker stations</h2>
        <p class="text-xs text-gray-500">Live occupancy and hardware health across campus.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50/70 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-6 py-3.5">Station</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Occupancy</th>
                    <th class="px-6 py-3.5">Vacant</th>
                    <th class="px-6 py-3.5">Maintenance</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="stations-body" class="divide-y divide-gray-100">
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Loading analytics...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Station Modal -->
<div id="station-modal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-xl">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-xl font-bold text-[#112224]">Add Locker Station</h3>
            <button onclick="document.getElementById('station-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">&times;</button>
        </div>
        <form id="station-form" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Station Name</label>
                <input type="text" id="station_name" required placeholder="e.g. Kolej Mawar Station C"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-[#112224] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Location Description</label>
                <input type="text" id="location_description" placeholder="Lobby near main entrance"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-[#112224] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Total Compartments</label>
                <input type="number" id="total_compartments" required min="1" value="12"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-[#112224] focus:outline-none">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-parcelly-dark text-white font-semibold text-sm hover:opacity-95 transition">
                Create Station
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (!requireAuth()) throw new Error('Redirecting to login');

    function showToast(msg, ok = true) {
        const el = document.getElementById('admin-toast');
        el.textContent = msg;
        el.className = `mb-6 p-4 rounded-2xl text-sm font-medium border ${ok ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200'}`;
    }

    async function loadAnalytics() {
        try {
            const res = await fetch('/api/admin/analytics', { headers: authHeaders() });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'Sign in as Admin/Staff to view analytics.');

            const d = json.data;
            document.getElementById('kpi-stations').textContent = d.stations.length;
            document.getElementById('kpi-occupancy').textContent = `${d.compartments.utilization_rate_percent}%`;
            document.getElementById('kpi-overdue').textContent = d.parcels.overdue;
            document.getElementById('kpi-parcels').textContent = d.parcels.total;

            const tbody = document.getElementById('stations-body');
            if (d.stations.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">No stations found.</td></tr>';
                return;
            }
            tbody.innerHTML = d.stations.map(s => `
                <tr class="hover:bg-gray-50/60 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-[#112224]">${s.station_name}</p>
                        <p class="text-xs text-gray-400">${s.location_description || 'Campus Hub'}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">${(s.status || 'active').toUpperCase()}</span>
                    </td>
                    <td class="px-6 py-4 font-semibold">${s.utilization_rate}%</td>
                    <td class="px-6 py-4 text-emerald-700 font-medium">${s.vacant_count} boxes</td>
                    <td class="px-6 py-4 text-gray-500">${s.maintenance_count} boxes</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="deleteStation(${s.id}, '${s.station_name.replace(/'/g, "\\'")}')"
                            class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold transition">
                            Delete
                        </button>
                    </td>
                </tr>
            `).join('');
        } catch (ex) {
            showToast(ex.message, false);
        }
    }

    async function deleteStation(id, name) {
        if (!confirm(`Delete "${name}" and all its compartments?`)) return;

        try {
            const res = await fetch(`/api/admin/stations/${id}`, {
                method: 'DELETE',
                headers: authHeaders()
            });
            const data = await res.json();
            showToast(data.message || (res.ok ? 'Station deleted.' : 'Failed to delete station.'), res.ok);
            if (res.ok) loadAnalytics();
        } catch (ex) {
            showToast('Error deleting station.', false);
        }
    }

    document.getElementById('station-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const res = await fetch('/api/admin/stations', {
            method: 'POST',
            headers: authHeaders(),
            body: JSON.stringify({
                station_name: document.getElementById('station_name').value.trim(),
                location_description: document.getElementById('location_description').value.trim(),
                total_compartments: parseInt(document.getElementById('total_compartments').value, 10)
            })
        });
        const data = await res.json();
        showToast(data.message || (res.ok ? 'Station created!' : 'Failed to create station.'), res.ok);
        if (res.ok) {
            document.getElementById('station-modal').classList.add('hidden');
            e.target.reset();
            loadAnalytics();
        }
    });

    loadAnalytics();
</script>
@endpush