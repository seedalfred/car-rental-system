<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rentals – DriveRent Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
    <style>[v-cloak]{display:none} .modal-bg{background:rgba(0,0,0,.6)}</style>
    <script>BASE = '<?= BASE_PATH ?>';</script>
</head>
<body class="bg-slate-950 min-h-screen text-white">

<?php include '../includes/nav.php'; ?>

<div id="app" v-cloak class="lg:ml-64 p-6">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">Rentals</h1>
        <p class="text-slate-400 text-sm">View and manage all car rental records</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-white">{{ totalCount }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Total</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-green-400">{{ activeCount }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Active</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold" :class="overdueCount > 0 ? 'text-red-400' : 'text-white'">{{ overdueCount }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Overdue</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-300">{{ returnedCount }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Returned</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 mb-5 flex flex-wrap gap-3 items-center">
        <input v-model="search" @input="debounceFetch" type="text" placeholder="Search customer, vehicle or plate…"
            class="bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 w-64 placeholder-slate-500">
        <div class="flex gap-2">
            <button v-for="tab in tabs" :key="tab.val"
                @click="filterStatus = tab.val; fetchRentals()"
                :class="filterStatus === tab.val ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-300 border border-slate-700 hover:bg-slate-700'"
                class="px-4 py-1.5 rounded-lg text-sm font-medium transition">
                {{ tab.label }}
            </button>
        </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.msg" :class="toast.ok ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400'"
        class="border text-sm px-4 py-3 rounded-lg mb-5">{{ toast.msg }}</div>

    <!-- Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Customer</th>
                    <th class="px-5 py-3 text-left">Vehicle</th>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-left">Pickup</th>
                    <th class="px-5 py-3 text-left">Return Date</th>
                    <th class="px-5 py-3 text-left">Returned On</th>
                    <th class="px-5 py-3 text-left">Daily Rate</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <tr v-if="loading">
                    <td colspan="9" class="text-center text-slate-500 py-10">Loading…</td>
                </tr>
                <tr v-else-if="!rentals.length">
                    <td colspan="9" class="text-center text-slate-500 py-10">No rentals found.</td>
                </tr>
                <tr v-for="r in rentals" :key="r.id"
                    class="hover:bg-slate-800/50 transition"
                    :style="r.status === 'overdue' ? 'background:rgba(239,68,68,.03)' : ''">
                    <td class="px-5 py-3">
                        <p class="font-medium text-white">{{ r.user_name }}</p>
                        <p class="text-xs text-slate-500">{{ r.email }}</p>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <img v-if="r.image" :src="BASE + '/' + r.image" class="w-12 h-8 rounded object-cover">
                            <div v-else class="w-12 h-8 rounded bg-slate-800 flex items-center justify-center text-slate-600"><i class="ri-roadster-line"></i></div>
                            <span class="text-slate-200">{{ r.equipment_name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-slate-400">{{ r.category }}</td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ r.rent_date }}</td>
                    <td class="px-5 py-3 text-xs" :class="r.status === 'overdue' ? 'text-red-400 font-semibold' : 'text-slate-500'">{{ r.due_date }}</td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ r.return_date ?? '—' }}</td>
                    <td class="px-5 py-3 text-amber-400 text-xs font-medium">${{ Number(r.daily_rate).toFixed(2) }}/day</td>
                    <td class="px-5 py-3">
                        <span :class="statusClass(r.status)"
                            class="px-2.5 py-1 rounded-full text-xs font-medium capitalize">{{ r.status }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button v-if="r.status !== 'returned'"
                            @click="openReturn(r)"
                            class="text-amber-400 hover:text-amber-300 text-xs font-medium mr-3">Return</button>
                        <span v-else class="text-slate-600 text-xs mr-3">Completed</span>
                        <button @click="confirmDelete(r)"
                            class="text-red-400 hover:text-red-300 text-xs font-medium">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Return confirm modal -->
    <div v-if="returnModal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-sm p-7 text-center">
            <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ri-key-line text-amber-400 text-xl"></i>
            </div>
            <h3 class="font-bold text-white mb-2">Mark as Returned?</h3>
            <p class="text-slate-400 text-sm mb-6">Confirm return of <strong class="text-white">{{ returnModal.name }}</strong></p>
            <div class="flex gap-3 justify-center">
                <button @click="returnModal.show = false"
                    class="px-4 py-2 border border-slate-700 rounded-lg text-sm text-slate-400 hover:text-white transition">Cancel</button>
                <button @click="doReturn" :disabled="returnModal.processing"
                    class="px-5 py-2 bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 rounded-lg text-sm font-semibold transition">
                    {{ returnModal.processing ? 'Processing…' : 'Confirm Return' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Delete confirm modal -->
    <div v-if="delModal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-sm p-7 text-center">
            <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ri-delete-bin-line text-red-400 text-xl"></i>
            </div>
            <h3 class="font-bold text-white mb-2">Delete Rental Record?</h3>
            <p class="text-slate-400 text-sm mb-6">Remove rental for <strong class="text-white">{{ delModal.name }}</strong>?<br>This cannot be undone.</p>
            <div class="flex gap-3 justify-center">
                <button @click="delModal.show = false"
                    class="px-4 py-2 border border-slate-700 rounded-lg text-sm text-slate-400 hover:text-white transition">Cancel</button>
                <button @click="doDelete" :disabled="delModal.processing"
                    class="px-4 py-2 bg-red-500 hover:bg-red-400 disabled:opacity-50 text-white rounded-lg text-sm font-medium transition">
                    {{ delModal.processing ? 'Deleting…' : 'Delete' }}
                </button>
            </div>
        </div>
    </div>

</div>

<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            BASE: BASE,
            rentals: [],
            loading: true,
            search: '',
            filterStatus: '',
            tabs: [
                { val: '',        label: 'All' },
                { val: 'active',  label: 'Active' },
                { val: 'overdue', label: 'Overdue' },
                { val: 'returned',label: 'Returned' }
            ],
            toast: { msg: '', ok: true },
            returnModal: { show: false, id: null, name: '', processing: false },
            delModal: { show: false, id: null, name: '', processing: false },
            debounceTimer: null
        };
    },
    computed: {
        totalCount()   { return this.rentals.length; },
        activeCount()  { return this.rentals.filter(r => r.status === 'active').length; },
        overdueCount() { return this.rentals.filter(r => r.status === 'overdue').length; },
        returnedCount(){ return this.rentals.filter(r => r.status === 'returned').length; }
    },
    mounted() { this.fetchRentals(); },
    methods: {
        fetchRentals() {
            this.loading = true;
            const params = {};
            if (this.filterStatus) params.status = this.filterStatus;
            if (this.search) params.search = this.search;
            $.get(BASE + '/api/rentals.php', params, (res) => {
                this.rentals = res.data ?? [];
                this.loading = false;
            });
        },
        debounceFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => this.fetchRentals(), 300);
        },
        openReturn(r) {
            this.returnModal = { show: true, id: r.id, name: r.equipment_name, processing: false };
        },
        doReturn() {
            this.returnModal.processing = true;
            $.ajax({
                url: BASE + '/api/rentals.php',
                method: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({ rental_id: this.returnModal.id }),
                success: (res) => {
                    this.returnModal.show = false;
                    this.showToast(res.message, res.success);
                    if (res.success) this.fetchRentals();
                },
                error: (xhr) => {
                    this.returnModal.show = false;
                    this.showToast(xhr.responseJSON?.message ?? 'Return failed.', false);
                },
                complete: () => { this.returnModal.processing = false; }
            });
        },
        confirmDelete(r) {
            this.delModal = { show: true, id: r.id, name: r.equipment_name, processing: false };
        },
        doDelete() {
            this.delModal.processing = true;
            $.ajax({
                url: `${BASE}/api/rentals.php?id=${this.delModal.id}`,
                method: 'DELETE',
                success: (res) => {
                    this.delModal.show = false;
                    this.showToast(res.message, res.success);
                    if (res.success) this.fetchRentals();
                },
                error: (xhr) => {
                    this.delModal.show = false;
                    this.showToast(xhr.responseJSON?.message ?? 'Delete failed.', false);
                },
                complete: () => { this.delModal.processing = false; }
            });
        },
        showToast(msg, ok) {
            this.toast = { msg, ok };
            setTimeout(() => { this.toast.msg = ''; }, 3500);
        },
        statusClass(s) {
            return { active: 'bg-green-500/10 text-green-400', returned: 'bg-slate-500/10 text-slate-400',
                     overdue: 'bg-red-500/10 text-red-400' }[s] ?? '';
        }
    }
}).mount('#app');
</script>
</body>
</html>
