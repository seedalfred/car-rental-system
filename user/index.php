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
    <title>Browse Cars – DriveRent</title>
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
    <a href="<?= BASE_PATH ?>/" class="inline-flex items-center gap-2 text-amber-400 hover:text-amber-300 text-sm mb-4 transition"><i class="ri-arrow-left-line"></i> Back to Home</a>

    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">Browse Cars</h1>
        <p class="text-slate-400 text-sm">Search available vehicles and rent what you need (max 3 active rentals)</p>
    </div>

    <!-- Search & filter bar -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 mb-5 flex flex-wrap gap-3 items-center">
        <input v-model="search" @input="fetchItems" type="text" placeholder="Search cars…"
            class="bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 w-56 placeholder-slate-500">
        <select v-model="filterCat" @change="fetchItems"
            class="bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
            <option value="">All Categories</option>
            <option v-for="c in categories" :key="c">{{ c }}</option>
        </select>
        <select v-model="filterAvail" @change="fetchItems"
            class="bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
            <option value="">All Availability</option>
            <option value="1">Available only</option>
        </select>
        <button @click="search=''; filterCat=''; filterAvail=''; fetchItems()"
            class="text-sm text-slate-400 hover:text-white transition">Clear</button>
    </div>

    <!-- Toast -->
    <div v-if="toast.msg" :class="toast.ok ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400'"
        class="border text-sm px-4 py-3 rounded-lg mb-5">{{ toast.msg }}</div>

    <!-- Loading -->
    <div v-if="loading" class="text-center text-slate-500 py-20">Loading vehicles…</div>

    <!-- Car grid -->
    <div v-else-if="filteredItems.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div v-for="item in filteredItems" :key="item.id"
            class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden flex flex-col hover:border-slate-700 transition group">
            <!-- Image -->
            <div class="relative h-44 bg-slate-800 overflow-hidden">
                <img v-if="item.image" :src="BASE + '/' + item.image"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                <div v-else class="w-full h-full flex items-center justify-center text-slate-600">
                    <i class="ri-roadster-line text-4xl"></i>
                </div>
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-medium capitalize"
                    :class="condClass(item.condition)">{{ item.condition }}</span>
                <span v-if="item.daily_rate" class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur text-amber-400 text-sm font-bold px-2.5 py-1 rounded-lg">
                    ${{ Number(item.daily_rate).toFixed(0) }}/day
                </span>
            </div>
            <!-- Body -->
            <div class="p-4 flex flex-col flex-1">
                <h3 class="font-semibold text-white text-sm">{{ item.name }}</h3>
                <p class="text-slate-500 text-xs mt-0.5 mb-3">{{ item.category }}</p>
                <div class="flex items-center gap-3 text-xs text-slate-400 mb-4">
                    <span v-if="item.passengers"><i class="ri-user-line mr-1"></i>{{ item.passengers }}</span>
                    <span v-if="item.fuel_type"><i class="ri-gas-station-line mr-1"></i>{{ item.fuel_type }}</span>
                    <span v-if="item.transmission"><i class="ri-settings-3-line mr-1"></i>{{ item.transmission }}</span>
                </div>
                <div class="flex items-center justify-between mt-auto">
                    <div>
                        <span v-if="item.available_qty > 0" class="text-green-400 text-sm font-semibold">
                            {{ item.available_qty }} available
                        </span>
                        <span v-else class="text-red-400 text-sm font-semibold">Unavailable</span>
                    </div>
                    <button v-if="item.available_qty > 0"
                        @click="openRent(item)"
                        class="bg-amber-500 hover:bg-amber-400 text-slate-900 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                        Rent
                    </button>
                    <span v-else class="text-xs text-slate-500 italic">Unavailable</span>
                </div>
            </div>
        </div>
    </div>

    <div v-else class="text-center text-slate-500 py-20">No vehicles found matching your search.</div>

    <!-- Rent modal -->
    <div v-if="rentModal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-sm p-7">
            <h2 class="text-lg font-bold text-white mb-1">Rent Vehicle</h2>
            <p class="text-slate-400 text-sm mb-5">{{ rentModal.name }}</p>

            <div v-if="rentModal.error" class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-2 rounded-lg mb-4">
                {{ rentModal.error }}
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-300 mb-2">Rental Duration</label>
                <div class="flex items-center gap-3">
                    <input v-model.number="rentModal.days" type="number" min="1" max="30"
                        class="w-24 bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm text-center focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                    <span class="text-sm text-slate-400">days (max 30)</span>
                </div>
                <p class="text-xs text-slate-500 mt-2">Return date: <strong class="text-white">{{ dueDate }}</strong></p>
            </div>

            <div class="flex gap-3 justify-end">
                <button @click="rentModal.show = false"
                    class="px-4 py-2 text-sm border border-slate-700 rounded-lg text-slate-400 hover:text-white transition">Cancel</button>
                <button @click="confirmRent" :disabled="rentModal.saving"
                    class="px-5 py-2 bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 text-sm font-semibold rounded-lg transition">
                    {{ rentModal.saving ? 'Processing…' : 'Confirm Rental' }}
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
            items:      [],
            loading:    true,
            search:     '',
            filterCat:  '',
            filterAvail: '',
            categories: ['Sedan','SUV','Luxury','Economy','Sports','Electric','Truck','Van'],
            toast:     { msg: '', ok: true },
            rentModal: { show: false, id: null, name: '', days: 7, saving: false, error: '' }
        };
    },
    computed: {
        filteredItems() {
            return this.items.filter(i => {
                if (this.filterAvail === '1' && i.available_qty < 1) return false;
                return true;
            });
        },
        dueDate() {
            const d = new Date();
            d.setDate(d.getDate() + (this.rentModal.days || 1));
            return d.toISOString().substring(0, 10);
        }
    },
    mounted() { this.fetchItems(); },
    methods: {
        fetchItems() {
            this.loading = true;
            $.get(window.BASE + '/api/equipment.php', { search: this.search, category: this.filterCat }, (res) => {
                this.items   = res.data ?? [];
                this.loading = false;
            });
        },
        openRent(item) {
            this.rentModal = { show: true, id: item.id, name: item.name, days: 7, saving: false, error: '' };
        },
        confirmRent() {
            if (this.rentModal.days < 1 || this.rentModal.days > 30) {
                this.rentModal.error = 'Duration must be between 1 and 30 days.';
                return;
            }
            this.rentModal.saving = true;
            this.rentModal.error  = '';
            $.ajax({
                url: window.BASE + '/api/rentals.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ equipment_id: this.rentModal.id, days: this.rentModal.days }),
                success: (res) => {
                    if (res.success) {
                        this.rentModal.show = false;
                        this.showToast(res.message, true);
                        this.fetchItems();
                    } else {
                        this.rentModal.error = res.message;
                    }
                },
                error: (xhr) => { this.rentModal.error = xhr.responseJSON?.message ?? 'Rental failed.'; },
                complete: () => { this.rentModal.saving = false; }
            });
        },
        showToast(msg, ok) {
            this.toast = { msg, ok };
            setTimeout(() => { this.toast.msg = ''; }, 4000);
        },
        condClass(c) {
            return { excellent: 'bg-green-500/10 text-green-400', good: 'bg-blue-500/10 text-blue-400',
                     fair: 'bg-yellow-500/10 text-yellow-400', poor: 'bg-red-500/10 text-red-400' }[c] ?? '';
        }
    }
}).mount('#app');
</script>
</body>
</html>
