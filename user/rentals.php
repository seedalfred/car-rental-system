<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Rentals – DriveRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>[v-cloak]{display:none} .modal-bg{background:rgba(0,0,0,.6)}</style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
    <script>window.BASE = '<?= BASE_PATH ?>';</script>
</head>
<body class="bg-slate-950 min-h-screen text-white">

<?php include '../includes/nav.php'; ?>

<div id="app" v-cloak class="max-w-7xl mx-auto px-5 py-8">

    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">My Rentals</h1>
        <p class="text-slate-400 text-sm">Track your current and past car rentals</p>
    </div>

    <!-- Summary bar -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-amber-400">{{ activeCount }}</p>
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

    <!-- Toast -->
    <div v-if="toast.msg" :class="toast.ok ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400'"
        class="border text-sm px-4 py-3 rounded-lg mb-5">{{ toast.msg }}</div>

    <!-- Filter tabs -->
    <div class="flex gap-2 mb-5">
        <button v-for="tab in tabs" :key="tab.val"
            @click="activeTab = tab.val"
            :class="activeTab === tab.val ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-300 border border-slate-700 hover:bg-slate-700'"
            class="px-4 py-1.5 rounded-lg text-sm font-medium transition">
            {{ tab.label }}
        </button>
    </div>

    <!-- Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Vehicle</th>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-left">Rate</th>
                    <th class="px-5 py-3 text-left">Pickup</th>
                    <th class="px-5 py-3 text-left">Return Date</th>
                    <th class="px-5 py-3 text-left">Returned</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <tr v-if="loading">
                    <td colspan="8" class="text-center text-slate-500 py-10">Loading…</td>
                </tr>
                <tr v-else-if="!visibleRentals.length">
                    <td colspan="8" class="text-center text-slate-500 py-10">No rentals in this category.</td>
                </tr>
                <tr v-for="r in visibleRentals" :key="r.id" class="hover:bg-slate-800/50 transition"
                    :class="r.status === 'overdue' ? 'bg-red-500/5' : ''">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <img v-if="r.image" :src="BASE + '/' + r.image" class="w-12 h-8 rounded object-cover">
                            <div v-else class="w-12 h-8 rounded bg-slate-800 flex items-center justify-center text-slate-600"><i class="ri-roadster-line"></i></div>
                            <span class="font-medium text-white">{{ r.equipment_name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-slate-400">{{ r.category }}</td>
                    <td class="px-5 py-3 text-amber-400 text-xs font-medium">${{ Number(r.daily_rate || 0).toFixed(0) }}/d</td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ r.rent_date }}</td>
                    <td class="px-5 py-3 text-xs" :class="r.status === 'overdue' ? 'text-red-400 font-semibold' : 'text-slate-500'">
                        {{ r.due_date }}
                    </td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ r.return_date ?? '—' }}</td>
                    <td class="px-5 py-3">
                        <span :class="statusClass(r.status)"
                            class="px-2.5 py-1 rounded-full text-xs font-medium capitalize">{{ r.status }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button v-if="r.status !== 'returned'"
                            @click="returnItem(r)"
                            class="bg-amber-500 hover:bg-amber-400 text-slate-900 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            Return
                        </button>
                        <span v-else class="text-slate-500 text-xs">—</span>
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
            <h3 class="font-bold text-white mb-2">Return Vehicle?</h3>
            <p class="text-slate-400 text-sm mb-6">Confirm return of <strong class="text-white">{{ returnModal.name }}</strong></p>
            <div class="flex gap-3 justify-center">
                <button @click="returnModal.show = false" class="px-4 py-2 border border-slate-700 rounded-lg text-sm text-slate-400 hover:text-white transition">Cancel</button>
                <button @click="confirmReturn" :disabled="returnModal.processing"
                    class="px-5 py-2 bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 rounded-lg text-sm font-semibold">
                    {{ returnModal.processing ? 'Processing…' : 'Confirm Return' }}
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
            BASE: window.BASE,
            rentals:     [],
            loading:     true,
            activeTab:   'all',
            tabs: [
                { val: 'all',      label: 'All' },
                { val: 'active',   label: 'Active' },
                { val: 'overdue',  label: 'Overdue' },
                { val: 'returned', label: 'Returned' }
            ],
            toast:       { msg: '', ok: true },
            returnModal: { show: false, id: null, name: '', processing: false }
        };
    },
    computed: {
        visibleRentals() {
            if (this.activeTab === 'all') return this.rentals;
            return this.rentals.filter(r => r.status === this.activeTab);
        },
        activeCount()   { return this.rentals.filter(r => r.status === 'active').length; },
        overdueCount()  { return this.rentals.filter(r => r.status === 'overdue').length; },
        returnedCount() { return this.rentals.filter(r => r.status === 'returned').length; }
    },
    mounted() { this.fetchRentals(); },
    methods: {
        fetchRentals() {
            this.loading = true;
            $.get(window.BASE + '/api/rentals.php', (res) => {
                this.rentals = res.data ?? [];
                this.loading = false;
            });
        },
        returnItem(r) {
            this.returnModal = { show: true, id: r.id, name: r.equipment_name, processing: false };
        },
        confirmReturn() {
            this.returnModal.processing = true;
            $.ajax({
                url: window.BASE + '/api/rentals.php',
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
                }
            });
        },
        showToast(msg, ok) {
            this.toast = { msg, ok };
            setTimeout(() => { this.toast.msg = ''; }, 4000);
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
