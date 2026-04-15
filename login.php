<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_PATH . ($_SESSION['role'] === 'admin' ? '/admin/index.php' : '/user/index.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In – DriveRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>window.BASE = '<?= BASE_PATH ?>';</script>
    <style>[v-cloak]{display:none}</style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center px-4">

<div id="app" v-cloak class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl w-full max-w-sm p-8">
    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl mx-auto mb-4 flex items-center justify-center">
            <i class="ri-roadster-line text-white text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-white">DriveRent</h1>
        <p class="text-slate-400 text-sm mt-1">Car Rental System</p>
    </div>
    <p class="text-center mb-4"><a href="<?= BASE_PATH ?>/" class="text-amber-400 hover:text-amber-300 text-sm transition"><i class="ri-arrow-left-line"></i> Back to Home</a></p>

    <div v-if="error" class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-3 rounded-lg mb-5">{{ error }}</div>

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Username</label>
            <input v-model="form.username" type="text" placeholder="Enter your username"
                @keyup.enter="doLogin"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
            <div class="relative">
                <input v-model="form.password" :type="showPass ? 'text' : 'password'" placeholder="Enter your password"
                    @keyup.enter="doLogin"
                    class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
                <button type="button" @click="showPass = !showPass" tabindex="-1"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition">
                    <i :class="showPass ? 'ri-eye-off-line' : 'ri-eye-line'"></i>
                </button>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Login as</label>
            <select v-model="form.role"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                <option value="user">User</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
        <button @click="doLogin" :disabled="loading"
            class="w-full bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 font-semibold py-2.5 rounded-lg text-sm transition-colors mt-1">
            <span v-if="loading">Signing in…</span>
            <span v-else>Sign In</span>
        </button>
    </div>

    <p class="text-center text-sm text-slate-500 mt-6">
        Don't have an account?
        <a href="<?= BASE_PATH ?>/register.php" class="text-amber-400 hover:text-amber-300 font-medium">Create one</a>
    </p>
</div>

<script>
const { createApp } = Vue;
createApp({
    data() {
        return { form: { username: '', password: '', role: 'user' }, loading: false, error: '', showPass: false };
    },
    methods: {
        doLogin() {
            if (!this.form.username.trim() || !this.form.password) {
                this.error = 'Please fill in all fields.'; return;
            }
            this.loading = true; this.error = '';
            $.ajax({
                url: window.BASE + '/api/auth.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(this.form),
                success: (res) => {
                    if (res.success) { window.location.href = res.redirect; }
                    else { this.error = res.message; }
                },
                error: (xhr) => { this.error = xhr.responseJSON?.message ?? 'Login failed.'; },
                complete: () => { this.loading = false; }
            });
        }
    }
}).mount('#app');
</script>
</body>
</html>
