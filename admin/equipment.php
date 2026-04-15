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
    <title>Vehicles – DriveRent Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
    <style>
        [v-cloak]{display:none}
        .modal-bg{background:rgba(0,0,0,.6)}
    </style>
    <script>window.BASE = '<?= BASE_PATH ?>';</script>
</head>
<body class="bg-slate-950 min-h-screen text-white">

<?php include '../includes/nav.php'; ?>

<div id="app" v-cloak class="lg:ml-64 p-6">

    <!-- Header + Add button -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-white">Vehicles</h1>
            <p class="text-slate-400 text-sm">Manage car fleet</p>
        </div>
        <button @click="openAdd"
            class="bg-amber-500 hover:bg-amber-400 text-slate-900 text-sm font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2">
            <i class="ri-add-line"></i> Add Vehicle
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 mb-5 flex flex-wrap gap-3">
        <input v-model="search" @input="fetchEquipment" type="text" placeholder="Search name or plate…"
            class="bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 w-56 placeholder-slate-500">
        <select v-model="filterCat" @change="fetchEquipment"
            class="bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
            <option value="">All Categories</option>
            <option v-for="c in categories" :key="c">{{ c }}</option>
        </select>
        <button @click="search=''; filterCat=''; fetchEquipment()" class="text-sm text-slate-400 hover:text-white transition">Clear</button>
    </div>

    <!-- Toast -->
    <div v-if="toast.msg" :class="toast.ok ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400'"
        class="border text-sm px-4 py-3 rounded-lg mb-4">{{ toast.msg }}</div>

    <!-- Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Image</th>
                    <th class="px-5 py-3 text-left">Vehicle Name</th>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-left">Plate No.</th>
                    <th class="px-5 py-3 text-left">Rate</th>
                    <th class="px-5 py-3 text-center">Qty</th>
                    <th class="px-5 py-3 text-center">Available</th>
                    <th class="px-5 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <tr v-if="loading">
                    <td colspan="8" class="text-center text-slate-500 py-10">Loading…</td>
                </tr>
                <tr v-else-if="!items.length">
                    <td colspan="8" class="text-center text-slate-500 py-10">No vehicles found.</td>
                </tr>
                <tr v-for="item in items" :key="item.id" class="hover:bg-slate-800/50 transition">
                    <td class="px-5 py-3">
                        <img v-if="item.image" :src="BASE + '/' + item.image" class="w-14 h-10 rounded object-cover">
                        <div v-else class="w-14 h-10 rounded bg-slate-800 flex items-center justify-center text-slate-600"><i class="ri-image-line"></i></div>
                    </td>
                    <td class="px-5 py-3 font-medium text-white">{{ item.name }}</td>
                    <td class="px-5 py-3 text-slate-300">{{ item.category }}</td>
                    <td class="px-5 py-3 text-slate-400 font-mono text-xs">{{ item.serial_number }}</td>
                    <td class="px-5 py-3 text-amber-400 text-sm font-medium">${{ Number(item.daily_rate || 0).toFixed(0) }}/d</td>
                    <td class="px-5 py-3 text-center text-slate-300">{{ item.quantity }}</td>
                    <td class="px-5 py-3 text-center">
                        <span :class="item.available_qty > 0 ? 'text-green-400 font-semibold' : 'text-red-400 font-semibold'">
                            {{ item.available_qty }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button @click="openEdit(item)"
                            class="text-amber-400 hover:text-amber-300 text-xs font-medium mr-3">Edit</button>
                        <button @click="confirmDelete(item)"
                            class="text-red-400 hover:text-red-300 text-xs font-medium">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Add / Edit Modal -->
    <div v-if="modal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-md p-7">
            <h2 class="text-lg font-bold text-white mb-5">{{ modal.editing ? 'Edit Vehicle' : 'Add Vehicle' }}</h2>

            <div v-if="modal.error" class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-2 rounded-lg mb-4">
                {{ modal.error }}
            </div>

            <div class="space-y-4">
                <!-- Image upload -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Vehicle Image</label>
                    <div class="flex items-center gap-3">
                        <img v-if="form.image" :src="BASE + '/' + form.image" class="w-20 h-14 rounded object-cover border border-slate-700">
                        <div v-else class="w-20 h-14 rounded bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-600">
                            <i class="ri-image-line text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <input type="file" id="imgUpload" accept="image/*" @change="uploadImage" class="hidden">
                            <button type="button" @click="document.getElementById('imgUpload').click()"
                                class="text-xs text-amber-400 hover:text-amber-300 font-medium">
                                <i class="ri-upload-2-line mr-1"></i>Upload Image
                            </button>
                            <button v-if="form.image" type="button" @click="form.image = ''"
                                class="text-xs text-red-400 hover:text-red-300 font-medium ml-3">
                                <i class="ri-close-line mr-1"></i>Remove
                            </button>
                            <p class="text-[10px] text-slate-500 mt-1">JPG/PNG, max 2MB. Saved to assets/images/cars/</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-400 mb-1">Vehicle Name *</label>
                        <input v-model="form.name" type="text"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Category *</label>
                        <input v-model="form.category" type="text" list="catlist"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                        <datalist id="catlist">
                            <option v-for="c in categories" :value="c"/>
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Plate Number *</label>
                        <input v-model="form.serial_number" type="text"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Daily Rate ($) *</label>
                        <input v-model.number="form.daily_rate" type="number" min="0" step="5"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Passengers</label>
                        <input v-model.number="form.passengers" type="number" min="1" max="20"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Fuel Type</label>
                        <select v-model="form.fuel_type"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                            <option value="Petrol">Petrol</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Electric">Electric</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Transmission</label>
                        <select v-model="form.transmission"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                            <option value="Automatic">Automatic</option>
                            <option value="Manual">Manual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Condition</label>
                        <select v-model="form.condition"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                            <option value="excellent">Excellent</option>
                            <option value="good">Good</option>
                            <option value="fair">Fair</option>
                            <option value="poor">Poor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">Quantity *</label>
                        <input v-model.number="form.quantity" type="number" min="1"
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button @click="modal.show = false"
                    class="px-4 py-2 text-sm text-slate-400 hover:text-white border border-slate-700 rounded-lg transition">
                    Cancel
                </button>
                <button @click="saveEquipment" :disabled="modal.saving"
                    class="px-5 py-2 bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 text-sm font-semibold rounded-lg transition">
                    {{ modal.saving ? 'Saving…' : (modal.editing ? 'Update' : 'Add Vehicle') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Delete confirmation -->
    <div v-if="delModal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-sm p-7 text-center">
            <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ri-delete-bin-line text-red-400 text-xl"></i>
            </div>
            <h3 class="font-bold text-white mb-2">Delete Vehicle?</h3>
            <p class="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong class="text-white">{{ delModal.name }}</strong>? This cannot be undone.</p>
            <div class="flex gap-3 justify-center">
                <button @click="delModal.show = false" class="px-4 py-2 border border-slate-700 rounded-lg text-sm text-slate-400 hover:text-white transition">Cancel</button>
                <button @click="deleteEquipment" class="px-4 py-2 bg-red-500 hover:bg-red-400 text-white rounded-lg text-sm font-medium">Delete</button>
            </div>
        </div>
    </div>

</div>

<script>
const { createApp } = Vue;

const CATEGORIES = ['Sedan','SUV','Luxury','Economy','Sports','Electric','Truck','Van'];

createApp({
    data() {
        return {
            BASE: window.BASE,
            items:     [],
            loading:   true,
            search:    '',
            filterCat: '',
            categories: CATEGORIES,
            toast: { msg: '', ok: true },
            modal: { show: false, editing: false, saving: false, error: '' },
            delModal: { show: false, id: null, name: '' },
            form: { id: null, name: '', category: '', serial_number: '', condition: 'good', quantity: 1, daily_rate: 50, image: '', passengers: 5, fuel_type: 'Petrol', transmission: 'Automatic' }
        };
    },
    mounted() { this.fetchEquipment(); },
    methods: {
        fetchEquipment() {
            this.loading = true;
            $.get(window.BASE + '/api/equipment.php', { search: this.search, category: this.filterCat }, (res) => {
                this.items   = res.data ?? [];
                this.loading = false;
            });
        },
        openAdd() {
            this.form  = { id: null, name: '', category: '', serial_number: '', condition: 'good', quantity: 1, daily_rate: 50, image: '', passengers: 5, fuel_type: 'Petrol', transmission: 'Automatic' };
            this.modal = { show: true, editing: false, saving: false, error: '' };
        },
        openEdit(item) {
            this.form  = { ...item, daily_rate: Number(item.daily_rate || 50), passengers: Number(item.passengers || 5) };
            this.modal = { show: true, editing: true, saving: false, error: '' };
        },
        saveEquipment() {
            if (!this.form.name.trim() || !this.form.category.trim() || !this.form.serial_number.trim()) {
                this.modal.error = 'Name, category and plate number are required.';
                return;
            }
            this.modal.saving = true;
            this.modal.error  = '';
            const method = this.modal.editing ? 'PUT' : 'POST';
            $.ajax({
                url: window.BASE + '/api/equipment.php',
                method,
                contentType: 'application/json',
                data: JSON.stringify(this.form),
                success: (res) => {
                    if (res.success) {
                        this.modal.show = false;
                        this.showToast(res.message, true);
                        this.fetchEquipment();
                    } else {
                        this.modal.error = res.message;
                    }
                },
                error: (xhr) => { this.modal.error = xhr.responseJSON?.message ?? 'Error saving.'; },
                complete: () => { this.modal.saving = false; }
            });
        },
        confirmDelete(item) {
            this.delModal = { show: true, id: item.id, name: item.name };
        },
        deleteEquipment() {
            $.ajax({
                url: `${window.BASE}/api/equipment.php?id=${this.delModal.id}`,
                method: 'DELETE',
                success: (res) => {
                    this.delModal.show = false;
                    if (res.success) {
                        this.showToast(res.message, true);
                        this.fetchEquipment();
                    } else {
                        this.showToast(res.message, false);
                    }
                },
                error: (xhr) => { this.showToast(xhr.responseJSON?.message ?? 'Delete failed.', false); }
            });
        },
        showToast(msg, ok) {
            this.toast = { msg, ok };
            setTimeout(() => { this.toast.msg = ''; }, 3500);
        },
        uploadImage(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                this.modal.error = 'Image must be under 2MB.';
                return;
            }
            const fd = new FormData();
            fd.append('image', file);
            $.ajax({
                url: window.BASE + '/api/upload.php',
                method: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: (res) => {
                    if (res.success) this.form.image = res.path;
                    else this.modal.error = res.message;
                },
                error: () => { this.modal.error = 'Upload failed.'; }
            });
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
