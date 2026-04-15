<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_PATH . '/user/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up – DriveRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>window.BASE = '<?= BASE_PATH ?>';</script>
    <style>[v-cloak]{display:none}</style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center px-4 py-10">

<div id="app" v-cloak class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl w-full max-w-sm p-8">

    <!-- Logo -->
    <div class="text-center mb-7">
        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl mx-auto mb-4 flex items-center justify-center">
            <i class="ri-roadster-line text-white text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-white">Create Account</h1>
        <p class="text-slate-400 text-sm mt-1">Register to start renting cars</p>
    </div>
    <p class="text-center mb-4"><a href="<?= BASE_PATH ?>/" class="text-amber-400 hover:text-amber-300 text-sm transition"><i class="ri-arrow-left-line"></i> Back to Home</a></p>

    <!-- Success message -->
    <div v-if="success" class="bg-green-500/10 border border-green-500/20 text-green-400 text-sm px-4 py-3 rounded-lg mb-5">
        Account created! <a :href="loginUrl" class="font-semibold underline">Sign in now →</a>
    </div>

    <!-- Error message -->
    <div v-if="error && !success" class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-3 rounded-lg mb-5">
        {{ error }}
    </div>

    <div v-if="!success" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Full Name <span class="text-red-400">*</span></label>
            <input v-model="form.name" type="text" placeholder="Jane Smith"
                @keyup.enter="doRegister"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Email Address <span class="text-red-400">*</span></label>
            <input v-model="form.email" type="email" placeholder="jane@example.com"
                @keyup.enter="doRegister"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Username <span class="text-red-400">*</span></label>
            <input v-model="form.username" type="text" placeholder="janesmith"
                @keyup.enter="doRegister"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
            <p class="text-xs text-slate-400 mt-1">Letters and numbers only, no spaces</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Password <span class="text-red-400">*</span></label>
            <input v-model="form.password" type="password" placeholder="At least 6 characters"
                @keyup.enter="doRegister"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">Confirm Password <span class="text-red-400">*</span></label>
            <input v-model="form.confirm" type="password" placeholder="Repeat your password"
                @keyup.enter="doRegister"
                class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/50 placeholder-slate-500">
        </div>

        <!-- Password strength indicator -->
        <div v-if="form.password" class="space-y-1">
            <div class="flex gap-1">
                <div v-for="i in 4" :key="i"
                    class="h-1 flex-1 rounded-full transition-colors"
                    :class="i <= strength ? strengthColor : 'bg-slate-700'"></div>
            </div>
            <p class="text-xs" :class="strength >= 3 ? 'text-green-400' : 'text-slate-500'">
                {{ strengthLabel }}
            </p>
        </div>

        <button @click="doRegister" :disabled="loading"
            class="w-full bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-900 font-semibold py-2.5 rounded-lg text-sm transition-colors mt-1">
            <span v-if="loading">Creating account…</span>
            <span v-else>Create Account</span>
        </button>
    </div>

    <p class="text-center text-sm text-slate-500 mt-6">
        Already have an account?
        <a :href="loginUrl" class="text-amber-400 hover:text-amber-300 font-medium">Sign in</a>
    </p>

</div>

<script>
const { createApp } = Vue;
createApp({
    data() {
        return {
            form: { name: '', email: '', username: '', password: '', confirm: '' },
            loading: false,
            error:   '',
            success: false,
            loginUrl: window.BASE + '/login.php'
        };
    },
    computed: {
        strength() {
            const p = this.form.password;
            if (!p) return 0;
            let s = 0;
            if (p.length >= 6)  s++;
            if (p.length >= 10) s++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
            if (/[0-9!@#$%^&*]/.test(p)) s++;
            return s;
        },
        strengthColor() {
            return ['bg-red-400','bg-orange-400','bg-yellow-400','bg-green-500'][this.strength - 1] ?? 'bg-red-400';
        },
        strengthLabel() {
            return ['Weak','Fair','Good','Strong'][this.strength - 1] ?? '';
        }
    },
    methods: {
        doRegister() {
            this.error = '';
            const { name, email, username, password, confirm } = this.form;
            if (!name.trim() || !email.trim() || !username.trim() || !password) {
                this.error = 'All fields are required.'; return;
            }
            if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                this.error = 'Username may only contain letters, numbers and underscores.'; return;
            }
            if (password.length < 6) {
                this.error = 'Password must be at least 6 characters.'; return;
            }
            if (password !== confirm) {
                this.error = 'Passwords do not match.'; return;
            }

            this.loading = true;
            $.ajax({
                url: window.BASE + '/api/register.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ name, email, username, password }),
                success: (res) => {
                    if (res.success) { this.success = true; }
                    else { this.error = res.message; }
                },
                error: (xhr) => { this.error = xhr.responseJSON?.message ?? 'Registration failed.'; },
                complete: () => { this.loading = false; }
            });
        }
    }
}).mount('#app');
</script>
</body>
</html>
