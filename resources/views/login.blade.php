<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">TaskFlow</h1>
                <p class="text-gray-600 mt-2">Modern Task Management</p>
            </div>

            <div x-data="authManager()" x-init="checkAuth()">
                <!-- Login Form -->
                <form x-show="!showRegister" @submit.prevent="login()">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input x-model="loginForm.email" type="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input x-model="loginForm.password" type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                        Sign In
                    </button>
                    <p class="text-center mt-4 text-sm text-gray-600">
                        Don't have an account? 
                        <button @click="showRegister = true" type="button" class="text-blue-600 hover:text-blue-800">Sign up</button>
                    </p>
                </form>

                <!-- Register Form -->
                <form x-show="showRegister" @submit.prevent="register()">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <input x-model="registerForm.name" type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input x-model="registerForm.email" type="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input x-model="registerForm.password" type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input x-model="registerForm.password_confirmation" type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                        Sign Up
                    </button>
                    <p class="text-center mt-4 text-sm text-gray-600">
                        Already have an account? 
                        <button @click="showRegister = false" type="button" class="text-blue-600 hover:text-blue-800">Sign in</button>
                    </p>
                </form>

                <!-- Error Message -->
                <div x-show="error" x-text="error" class="mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded"></div>
            </div>
        </div>
    </div>

    <script>
        function authManager() {
            return {
                showRegister: false,
                error: '',
                loginForm: {
                    email: '',
                    password: ''
                },
                registerForm: {
                    name: '',
                    email: '',
                    password: '',
                    password_confirmation: ''
                },

                checkAuth() {
                    const token = localStorage.getItem('token');
                    if (token) {
                        window.location.href = '/app';
                    }
                },

                async login() {
                    try {
                        const response = await fetch('/api/login', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.loginForm)
                        });

                        const data = await response.json();

                        if (response.ok) {
                            localStorage.setItem('token', data.token);
                            window.location.href = '/app';
                        } else {
                            this.error = data.message || 'Login failed';
                        }
                    } catch (error) {
                        this.error = 'Network error. Please try again.';
                    }
                },

                async register() {
                    try {
                        const response = await fetch('/api/register', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.registerForm)
                        });

                        const data = await response.json();

                        if (response.ok) {
                            localStorage.setItem('token', data.token);
                            window.location.href = '/app';
                        } else {
                            this.error = data.message || 'Registration failed';
                        }
                    } catch (error) {
                        this.error = 'Network error. Please try again.';
                    }
                }
            }
        }
    </script>
</body>
</html>