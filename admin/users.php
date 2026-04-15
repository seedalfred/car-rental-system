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
    <title>Customers – DriveRent Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>[v-cloak]{display:none} .modal-bg{background:rgba(0,0,0,.6)}</style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
    <script>window.BASE = '<?= BASE_PATH ?>';</script>
</head>
<body class="bg-slate-950 min-h-screen text-white">

<?php include '../includes/nav.php'; ?>

<div id="app" v-cloak class="lg:ml-64 p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-white">Customers</h1>
            <p class="text-slate-400 text-sm">Manage customer accounts</p>
        </div>
        <button @click="openAdd"
            class="bg-amber-500 hover:bg-amber-400 text-slate-900 text-sm font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2">
            <i class="ri-add-line"></i> Add Customer
        </button>
    </div>

    <!-- Toast -->
    <div v-if="toast.msg" :class="toast.ok ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400'"
        class="border text-sm px-4 py-3 rounded-lg mb-4">{{ toast.msg }}</div>

    <!-- Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Name</th>
                    <th class="px-5 py-3 text-left">Username</th>
                    <th class="px-5 py-3 text-left">Email</th>
                    <th class="px-5 py-3 text-left">Role</th>
                    <th class="px-5 py-3 text-left">Joined</th>
                    <th class="px-5 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <tr v-if="loading">
                    <td colspan="6" class="text-center text-slate-500 py-10">Loading…</td>
                </tr>
                <tr v-else-if="!users.length">
                    <td colspan="6" class="text-center text-slate-500 py-10">No customers found.</td>
                </tr>
                <tr v-for="u in users" :key="u.id" class="hover:bg-slate-800/50 transition">
                    <td class="px-5 py-3 font-medium text-white">{{ u.name }}</td>
                    <td class="px-5 py-3 text-slate-400 font-mono text-xs">{{ u.username }}</td>
                    <td class="px-5 py-3 text-slate-300">{{ u.email }}</td>
                    <td class="px-5 py-3">
                        <span :class="u.role === 'admin' ? 'bg-amber-500/10 text-amber-400' : 'bg-slate-500/10 text-slate-400'"
                            class="px-2.5 py-1 rounded-full text-xs font-medium capitalize">{{ u.role }}</span>
                    </td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ u.created_at.substring(0,10) }}</td>
                    <td class="px-5 py-3 text-center">
                        <button @click="openEdit(u)" class="text-amber-400 hover:text-amber-300 text-xs font-medium mr-3">Edit</button>
                        <button @click="confirmDelete(u)" :disabled="u.id == currentUserId"
                            class="text-red-400 hover:text-red-300 text-xs font-medium disabled:opacity-30 disabled:cursor-not-allowed">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Add / Edit Modal -->
    <div v-if="modal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-md p-7">
            <h2 class="text-lg font-bold text-white mb-5">{{ modal.editing ? 'Edit Customer' : 'Add Customer' }}</h2>

            <div v-if="modal.error" class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-2 rounded-lg mb-4">
                {{ modal.error }}
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-400 mb-1">Full Name *</label>
                    <input v-model="form.name" type="text"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Username *</label>
                    <input v-model="form.username" type="text"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">Role</label>
                    <select v-model="form.role"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-400 mb-1">Email *</label>
                    <input v-model="form.email" type="email"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-400 mb-1">
                        Password {{ modal.editing ? '(leave blank to keep current)' : '*' }}
                    </label>
                    <input v-model="form.password" type="password"
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button @click="modal.show = false"
                    class="px-4 py-2 text-sm text-slate-400 hover:text-white border border-slate-700 rounded-lg transition">Cancel</button>
                <button @click="saveUser" :disabled="modal.saving"
                    class="px-5 py-2 bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 text-sm font-semibold rounded-lg transition">
                    {{ modal.saving ? 'Saving…' : (modal.editing ? 'Update Customer' : 'Create Customer') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Delete confirm -->
    <div v-if="delModal.show" class="fixed inset-0 modal-bg flex items-center justify-center z-50 px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-sm p-7 text-center">
            <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ri-delete-bin-line text-red-400 text-xl"></i>
            </div>
            <h3 class="font-bold text-white mb-2">Delete Customer?</h3>
            <p class="text-slate-400 text-sm mb-6">Delete <strong class="text-white">{{ delModal.name }}</strong>? Their rental history will also be removed.</p>
            <div class="flex gap-3 justify-center">
                <button @click="delModal.show = false" class="px-4 py-2 border border-slate-700 rounded-lg text-sm text-slate-400 hover:text-white transition">Cancel</button>
                <button @click="deleteUser" class="px-4 py-2 bg-red-500 hover:bg-red-400 text-white rounded-lg text-sm font-medium">Delete</button>
            </div>
        </div>
    </div>

</div>

<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            users:  [],
            loading: true,
            currentUserId: <?= intval($_SESSION['user_id']) ?>,
            toast:    { msg: '', ok: true },
            modal:    { show: false, editing: false, saving: false, error: '' },
            delModal: { show: false, id: null, name: '' },
            form: { id: null, name: '', username: '', email: '', password: '', role: 'user' }
        };
    },
    mounted() { this.fetchUsers(); },
    methods: {
        fetchUsers() {
            this.loading = true;
            $.get(window.BASE + '/api/users.php', (res) => {
                this.users   = res.data ?? [];
                this.loading = false;
            });
        },
        openAdd() {
            this.form  = { id: null, name: '', username: '', email: '', password: '', role: 'user' };
            this.modal = { show: true, editing: false, saving: false, error: '' };
        },
        openEdit(u) {
            this.form  = { ...u, password: '' };
            this.modal = { show: true, editing: true, saving: false, error: '' };
        },
        saveUser() {
            if (!this.form.name.trim() || !this.form.username.trim() || !this.form.email.trim()) {
                this.modal.error = 'Name, username and email are required.';
                return;
            }
            if (!this.modal.editing && !this.form.password) {
                this.modal.error = 'Password is required for new users.';
                return;
            }
            this.modal.saving = true;
            this.modal.error  = '';
            const method = this.modal.editing ? 'PUT' : 'POST';
            $.ajax({
                url: window.BASE + '/api/users.php',
                method,
                contentType: 'application/json',
                data: JSON.stringify(this.form),
                success: (res) => {
                    if (res.success) {
                        this.modal.show = false;
                        this.showToast(res.message, true);
                        this.fetchUsers();
                    } else {
                        this.modal.error = res.message;
                    }
                },
                error: (xhr) => { this.modal.error = xhr.responseJSON?.message ?? 'Save failed.'; },
                complete: () => { this.modal.saving = false; }
            });
        },
        confirmDelete(u) { this.delModal = { show: true, id: u.id, name: u.name }; },
        deleteUser() {
            $.ajax({
                url: `${window.BASE}/api/users.php?id=${this.delModal.id}`,
                method: 'DELETE',
                success: (res) => {
                    this.delModal.show = false;
                    this.showToast(res.message, res.success);
                    if (res.success) this.fetchUsers();
                },
                error: (xhr) => { this.showToast(xhr.responseJSON?.message ?? 'Delete failed.', false); }
            });
        },
        showToast(msg, ok) {
            this.toast = { msg, ok };
            setTimeout(() => { this.toast.msg = ''; }, 3500);
        }
    }
}).mount('#app');
</script>
</body>
</html>
