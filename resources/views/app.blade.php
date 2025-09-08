<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Modern Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'bounce-in': 'bounceIn 0.6s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        bounceIn: {
                            '0%': { transform: 'scale(0.3)', opacity: '0' },
                            '50%': { transform: 'scale(1.05)' },
                            '70%': { transform: 'scale(0.9)' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        @media (max-width: 768px) {
            .glass-effect {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(8px);
            }
            .card-hover:hover {
                transform: translateY(-4px);
            }
        }
        @media (max-width: 640px) {
            .modal-content {
                margin: 1rem;
                max-height: 90vh;
                overflow-y: auto;
            }
        }
        /* Loading animation */
        .loading-dots {
            display: inline-block;
        }
        .loading-dots::after {
            content: '';
            animation: dots 1.5s steps(5, end) infinite;
        }
        @keyframes dots {
            0%, 20% { content: ''; }
            40% { content: '.'; }
            60% { content: '..'; }
            80%, 100% { content: '...'; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
    <div id="app" x-data="taskManager()" x-init="init()">
        <!-- Header -->
        <header class="glass-effect backdrop-blur-xl border-b border-white/20 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 sm:h-20">
                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-primary-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-tasks text-white text-sm sm:text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-lg sm:text-2xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">TaskFlow</h1>
                            <p class="text-xs sm:text-sm text-gray-500 font-medium hidden sm:block">Modern Task Management</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <button @click="showCreateModal = true" class="group bg-gradient-to-r from-primary-500 to-primary-600 text-white px-3 py-2 sm:px-6 sm:py-3 rounded-xl hover:from-primary-600 hover:to-primary-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center space-x-1 sm:space-x-2">
                            <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300 text-sm sm:text-base"></i>
                            <span class="font-medium text-sm sm:text-base hidden sm:inline">New Task</span>
                        </button>
                        <button @click="connectGoogleDrive()" class="group bg-gradient-to-r from-green-500 to-emerald-600 text-white px-3 py-2 sm:px-6 sm:py-3 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center space-x-1 sm:space-x-2">
                            <i class="fab fa-google-drive group-hover:bounce text-sm sm:text-base"></i>
                            <span class="font-medium text-sm sm:text-base hidden sm:inline">Connect Drive</span>
                        </button>
                        <div class="relative" x-data="{ showProfile: false }">
                            <button @click="showProfile = !showProfile" class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-primary-500 to-purple-600 rounded-full flex items-center justify-center cursor-pointer hover:from-primary-600 hover:to-purple-700 transition-all duration-300 shadow-lg">
                                <i class="fas fa-user text-white text-sm sm:text-base"></i>
                            </button>
                            <div x-show="showProfile" @click.away="showProfile = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-56 sm:w-64 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 z-50">
                                <div class="p-4 sm:p-6">
                                    <div class="flex items-center space-x-3 mb-4">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-primary-500 to-purple-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white text-sm sm:text-lg"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold text-gray-900 text-sm sm:text-base truncate" x-text="user.name || 'User'"></p>
                                            <p class="text-xs sm:text-sm text-gray-500 truncate" x-text="user.email || 'user@example.com'"></p>
                                        </div>
                                    </div>
                                    <div class="border-t border-gray-100 pt-4 space-y-1 sm:space-y-2">
                                        <button class="w-full flex items-center space-x-3 px-3 py-2 text-left text-gray-700 hover:bg-gray-50 rounded-xl transition-colors duration-200">
                                            <i class="fas fa-user-cog text-gray-400 text-sm"></i>
                                            <span class="text-sm sm:text-base">Profile Settings</span>
                                        </button>
                                        <button class="w-full flex items-center space-x-3 px-3 py-2 text-left text-gray-700 hover:bg-gray-50 rounded-xl transition-colors duration-200">
                                            <i class="fas fa-bell text-gray-400 text-sm"></i>
                                            <span class="text-sm sm:text-base">Notifications</span>
                                        </button>
                                        <button @click="logout()" class="w-full flex items-center space-x-3 px-3 py-2 text-left text-red-600 hover:bg-red-50 rounded-xl transition-colors duration-200">
                                            <i class="fas fa-sign-out-alt text-red-500 text-sm"></i>
                                            <span class="text-sm sm:text-base">Logout</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12">
            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-white/70 backdrop-blur-sm rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-white/20 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs sm:text-sm font-medium text-gray-600">Total Tasks</p>
                            <p class="text-xl sm:text-3xl font-bold text-gray-900" x-text="tasks.length">0</p>
                        </div>
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center">
                            <i class="fas fa-tasks text-white text-sm sm:text-base"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">In Progress</p>
                            <p class="text-3xl font-bold text-blue-600" x-text="tasks.filter(t => t.status === 'in_progress').length">0</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Completed</p>
                            <p class="text-3xl font-bold text-green-600" x-text="tasks.filter(t => t.status === 'completed').length">0</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">High Priority</p>
                            <p class="text-3xl font-bold text-red-600" x-text="tasks.filter(t => t.priority === 'high').length">0</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <select x-model="filters.status" @change="loadTasks()" class="appearance-none bg-white/70 backdrop-blur-sm border border-white/20 rounded-xl px-3 py-2 sm:px-4 sm:py-3 pr-8 sm:pr-10 text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-300 text-sm sm:text-base w-full sm:w-auto">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-2 sm:right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs sm:text-sm"></i>
                    </div>
                    <div class="relative">
                        <select x-model="filters.priority" @change="loadTasks()" class="appearance-none bg-white/70 backdrop-blur-sm border border-white/20 rounded-xl px-3 py-2 sm:px-4 sm:py-3 pr-8 sm:pr-10 text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-300 text-sm sm:text-base w-full sm:w-auto">
                            <option value="">All Priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-2 sm:right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs sm:text-sm"></i>
                    </div>
                </div>
                <div class="flex items-center space-x-3 justify-end sm:justify-start">
                    <button class="p-2 sm:p-3 bg-white/70 backdrop-blur-sm border border-white/20 rounded-xl hover:bg-white/90 transition-all duration-300">
                        <i class="fas fa-search text-gray-600 text-sm sm:text-base"></i>
                    </button>
                    <button class="p-2 sm:p-3 bg-white/70 backdrop-blur-sm border border-white/20 rounded-xl hover:bg-white/90 transition-all duration-300">
                        <i class="fas fa-filter text-gray-600 text-sm sm:text-base"></i>
                    </button>
                </div>
            </div>

            <!-- Tasks Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                <template x-for="task in tasks" :key="task.id">
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl shadow-lg border border-white/20 card-hover animate-fade-in">
                        <div class="p-4 sm:p-6 lg:p-8">
                            <div class="flex justify-between items-start mb-4 sm:mb-6">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 line-clamp-2" x-text="task.title"></h3>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span :class="getPriorityClass(task.priority)" class="px-2 sm:px-3 py-1 text-xs font-semibold rounded-full" x-text="task.priority.toUpperCase()"></span>
                                        <span :class="getStatusClass(task.status)" class="px-2 sm:px-3 py-1 text-xs font-semibold rounded-full" x-text="task.status.replace('_', ' ').toUpperCase()"></span>
                                    </div>
                                </div>
                                <div class="ml-2 sm:ml-4">
                                    <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full" :class="task.priority === 'high' ? 'bg-red-500' : task.priority === 'medium' ? 'bg-yellow-500' : 'bg-green-500'"></div>
                                </div>
                            </div>
                            <p class="text-gray-600 mb-6 line-clamp-3 leading-relaxed" x-text="task.description || 'No description provided'"></p>
                            <div class="flex items-center justify-between mb-6 text-sm">
                                <div class="flex items-center space-x-2 text-gray-500">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span x-text="formatDate(task.due_date)"></span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-500">
                                    <i class="fas fa-clock"></i>
                                    <span x-text="formatDate(task.created_at)"></span>
                                </div>
                            </div>
                            
                            <!-- Documents -->
                            <div x-show="task.documents && task.documents.length > 0" class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-paperclip mr-2 text-gray-400"></i>
                                    Documents (<span x-text="task.documents.length"></span>)
                                </h4>
                                <div class="space-y-2">
                                    <template x-for="doc in task.documents" :key="doc.id">
                                        <div class="flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 p-3 rounded-xl border border-gray-200 hover:from-gray-100 hover:to-gray-200 transition-all duration-300">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <i class="fas fa-file text-primary-500"></i>
                                                    <span class="text-sm font-medium text-gray-900" x-text="doc.name"></span>
                                                </div>
                                                <p class="text-xs text-gray-600 line-clamp-2" x-text="doc.ai_description"></p>
                                            </div>
                                            <a :href="doc.google_drive_url" target="_blank" class="ml-3 p-2 text-primary-600 hover:text-primary-800 hover:bg-primary-50 rounded-lg transition-all duration-300">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-4 border-t border-gray-100 gap-3 sm:gap-0">
                                <div class="flex space-x-2">
                                    <button @click="uploadDocument(task)" class="group flex items-center justify-center sm:justify-start space-x-1 sm:space-x-2 px-3 sm:px-4 py-2 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-all duration-300 text-xs sm:text-sm font-medium flex-1 sm:flex-none">
                                        <i class="fas fa-upload group-hover:scale-110 transition-transform duration-300"></i>
                                        <span class="hidden sm:inline">Upload</span>
                                    </button>
                                    <button @click="editTask(task)" class="group flex items-center justify-center sm:justify-start space-x-1 sm:space-x-2 px-3 sm:px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-all duration-300 text-xs sm:text-sm font-medium flex-1 sm:flex-none">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform duration-300"></i>
                                        <span class="hidden sm:inline">Edit</span>
                                    </button>
                                    <button @click="deleteTask(task.id)" class="group flex items-center justify-center sm:justify-start space-x-1 sm:space-x-2 px-3 sm:px-4 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all duration-300 text-xs sm:text-sm font-medium flex-1 sm:flex-none">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform duration-300"></i>
                                        <span class="hidden sm:inline">Delete</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty State -->
            <div x-show="tasks.length === 0" class="text-center py-16 animate-fade-in">
                <div class="w-24 h-24 bg-gradient-to-r from-primary-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-tasks text-3xl text-primary-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">No tasks yet</h3>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">Get started by creating your first task. Stay organized and boost your productivity!</p>
                <button @click="showCreateModal = true" class="bg-gradient-to-r from-primary-500 to-primary-600 text-white px-8 py-4 rounded-xl hover:from-primary-600 hover:to-primary-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 font-medium">
                    <i class="fas fa-plus mr-2"></i>Create Your First Task
                </button>
            </div>
        </main>

        <!-- Floating Action Button (Mobile) -->
        <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 sm:hidden z-50">
            <button @click="showCreateModal = true" class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-110 transition-all duration-300 flex items-center justify-center">
                <i class="fas fa-plus text-lg sm:text-xl"></i>
            </button>
        </div>

        <!-- Create Task Modal -->
        <div x-show="showCreateModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 w-full max-w-lg mx-4 shadow-2xl border border-white/20">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Create New Task</h2>
                    </div>
                    <button @click="showCreateModal = false" class="p-2 hover:bg-gray-100 rounded-xl transition-colors duration-200">
                        <i class="fas fa-times text-gray-400 hover:text-gray-600"></i>
                    </button>
                </div>
                <form @submit.prevent="createTask()" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Task Title</label>
                        <input x-model="newTask.title" type="text" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm" placeholder="Enter a descriptive task title...">
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <label class="block text-sm font-semibold text-gray-700">Description</label>
                            <button @click="generateDescription()" type="button" class="group flex items-center space-x-2 text-sm bg-gradient-to-r from-purple-500 to-pink-600 text-white px-4 py-2 rounded-xl hover:from-purple-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none" :disabled="!newTask.title || generatingDescription">
                                <i class="fas fa-magic group-hover:rotate-12 transition-transform duration-300" :class="generatingDescription ? 'animate-spin fas fa-spinner' : 'fas fa-magic'"></i>
                                <span x-show="!generatingDescription">AI Generate</span>
                                <span x-show="generatingDescription" class="loading-dots">Generating</span>
                            </button>
                        </div>
                        <textarea x-model="newTask.description" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm resize-none" rows="4" placeholder="Describe your task or use AI to generate a description..."></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Priority Level</label>
                            <div class="relative">
                                <select x-model="newTask.priority" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm appearance-none">
                                    <option value="low">🟢 Low Priority</option>
                                    <option value="medium">🟡 Medium Priority</option>
                                    <option value="high">🔴 High Priority</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Due Date</label>
                            <input x-model="newTask.due_date" type="date" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm">
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-100">
                        <button @click="showCreateModal = false" type="button" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-medium rounded-xl hover:bg-gray-100 transition-all duration-300">Cancel</button>
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl hover:from-primary-600 hover:to-primary-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 font-medium">
                            <i class="fas fa-plus mr-2"></i>Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Task Modal -->
        <div x-show="showEditModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 w-full max-w-lg mx-4 shadow-2xl border border-white/20">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Edit Task</h2>
                    </div>
                    <button @click="showEditModal = false" class="p-2 hover:bg-gray-100 rounded-xl transition-colors duration-200">
                        <i class="fas fa-times text-gray-400 hover:text-gray-600"></i>
                    </button>
                </div>
                <form @submit.prevent="updateTask()" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Task Title</label>
                        <input x-model="editingTask.title" type="text" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm" placeholder="Enter a descriptive task title...">
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <label class="block text-sm font-semibold text-gray-700">Description</label>
                            <button @click="generateEditDescription()" type="button" class="group flex items-center space-x-2 text-sm bg-gradient-to-r from-purple-500 to-pink-600 text-white px-4 py-2 rounded-xl hover:from-purple-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none" :disabled="!editingTask.title || generatingEditDescription">
                                <i class="fas fa-magic group-hover:rotate-12 transition-transform duration-300" :class="generatingEditDescription ? 'animate-spin fas fa-spinner' : 'fas fa-magic'"></i>
                                <span x-show="!generatingEditDescription">AI Generate</span>
                                <span x-show="generatingEditDescription" class="loading-dots">Generating</span>
                            </button>
                        </div>
                        <textarea x-model="editingTask.description" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm resize-none" rows="4" placeholder="Describe your task or use AI to generate a description..."></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Task Status</label>
                            <div class="relative">
                                <select x-model="editingTask.status" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm appearance-none">
                                    <option value="pending">🕰️ Pending</option>
                                    <option value="in_progress">🟡 In Progress</option>
                                    <option value="completed">✅ Completed</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Priority Level</label>
                            <div class="relative">
                                <select x-model="editingTask.priority" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm appearance-none">
                                    <option value="low">🟢 Low Priority</option>
                                    <option value="medium">🟡 Medium Priority</option>
                                    <option value="high">🔴 High Priority</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Due Date</label>
                        <input x-model="editingTask.due_date" type="date" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 bg-white/50 backdrop-blur-sm">
                    </div>
                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-100">
                        <button @click="showEditModal = false" type="button" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-medium rounded-xl hover:bg-gray-100 transition-all duration-300">Cancel</button>
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 font-medium">
                            <i class="fas fa-save mr-2"></i>Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- File Upload Modal -->
        <div x-show="showUploadModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 w-full max-w-lg mx-4 shadow-2xl border border-white/20">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-upload text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Upload Documents</h2>
                    </div>
                    <button @click="showUploadModal = false" class="p-2 hover:bg-gray-100 rounded-xl transition-colors duration-200">
                        <i class="fas fa-times text-gray-400 hover:text-gray-600"></i>
                    </button>
                </div>
                <form @submit.prevent="submitUpload()" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-4">Select Files to Upload</label>
                        <div class="relative">
                            <input @change="handleFileSelect" type="file" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="file-upload">
                            <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center hover:border-primary-400 hover:bg-primary-50/50 transition-all duration-300">
                                <div class="w-16 h-16 bg-gradient-to-r from-primary-100 to-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-primary-600"></i>
                                </div>
                                <p class="text-lg font-medium text-gray-700 mb-2">Drop files here or click to browse</p>
                                <p class="text-sm text-gray-500">Support for multiple file formats (PDF, DOC, Images, etc.)</p>
                                <div x-show="selectedFiles && selectedFiles.length > 0" class="mt-4 p-4 bg-green-50 rounded-xl border border-green-200">
                                    <p class="text-sm font-medium text-green-800">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span x-text="selectedFiles ? selectedFiles.length : 0"></span> file(s) selected
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-100">
                        <button @click="showUploadModal = false" type="button" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-medium rounded-xl hover:bg-gray-100 transition-all duration-300">Cancel</button>
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 font-medium" :disabled="!selectedFiles || selectedFiles.length === 0">
                            <i class="fas fa-upload mr-2"></i>Upload Files
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function taskManager() {
            return {
                tasks: [],
                user: {},
                showCreateModal: false,
                showEditModal: false,
                showUploadModal: false,
                currentTask: null,
                editingTask: {},
                selectedFiles: null,
                generatingDescription: false,
                generatingEditDescription: false,
                filters: {
                    status: '',
                    priority: ''
                },
                newTask: {
                    title: '',
                    description: '',
                    priority: 'medium',
                    due_date: ''
                },

                async init() {
                    // Check if user is authenticated
                    const token = localStorage.getItem('token');
                    if (!token) {
                        window.location.href = '/login';
                        return;
                    }
                    
                    // Load user data
                    await this.loadUser();
                    
                    // Check for Google connection status
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.get('google_connected')) {
                        await this.saveGoogleTokens();
                        window.history.replaceState({}, document.title, '/app');
                    } else if (urlParams.get('error')) {
                        alert('Failed to connect Google Drive. Please try again.');
                        window.history.replaceState({}, document.title, '/app');
                    }
                    
                    await this.loadTasks();
                },

                async loadUser() {
                    try {
                        const response = await fetch('/api/user', {
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            }
                        });
                        if (response.ok) {
                            this.user = await response.json();
                        }
                    } catch (error) {
                        console.error('Error loading user:', error);
                    }
                },

                async logout() {
                    try {
                        await fetch('/api/logout', {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            }
                        });
                    } catch (error) {
                        console.error('Logout error:', error);
                    } finally {
                        localStorage.removeItem('token');
                        window.location.href = '/login';
                    }
                },

                async loadTasks() {
                    try {
                        const params = new URLSearchParams();
                        if (this.filters.status) params.append('status', this.filters.status);
                        if (this.filters.priority) params.append('priority', this.filters.priority);
                        
                        const response = await fetch(`/api/tasks?${params}`, {
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            }
                        });
                        const data = await response.json();
                        this.tasks = data.data || [];
                    } catch (error) {
                        console.error('Error loading tasks:', error);
                    }
                },

                async generateDescription() {
                    if (!this.newTask.title.trim()) {
                        alert('Please enter a task title first');
                        return;
                    }

                    this.generatingDescription = true;
                    try {
                        const response = await fetch('/api/generate-description', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                title: this.newTask.title,
                                context: this.newTask.description
                            })
                        });
                        
                        if (response.ok) {
                            const data = await response.json();
                            if (data.success && data.description) {
                                this.newTask.description = data.description;
                            } else {
                                alert(data.message || 'Failed to generate description. Please try again.');
                            }
                        } else {
                            const errorData = await response.json();
                            alert(errorData.message || 'Failed to generate description. Please try again.');
                        }
                    } catch (error) {
                        console.error('Error generating description:', error);
                        alert('Error generating description. Please check your connection.');
                    } finally {
                        this.generatingDescription = false;
                    }
                },

                async generateEditDescription() {
                    if (!this.editingTask.title.trim()) {
                        alert('Please enter a task title first');
                        return;
                    }

                    this.generatingEditDescription = true;
                    try {
                        const response = await fetch('/api/generate-description', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                title: this.editingTask.title,
                                context: this.editingTask.description
                            })
                        });
                        
                        if (response.ok) {
                            const data = await response.json();
                            if (data.success && data.description) {
                                this.editingTask.description = data.description;
                            } else {
                                alert(data.message || 'Failed to generate description. Please try again.');
                            }
                        } else {
                            const errorData = await response.json();
                            alert(errorData.message || 'Failed to generate description. Please try again.');
                        }
                    } catch (error) {
                        console.error('Error generating description:', error);
                        alert('Error generating description. Please check your connection.');
                    } finally {
                        this.generatingEditDescription = false;
                    }
                },

                async createTask() {
                    try {
                        const response = await fetch('/api/tasks', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.newTask)
                        });
                        
                        if (response.ok) {
                            this.showCreateModal = false;
                            this.newTask = { title: '', description: '', priority: 'medium', due_date: '' };
                            await this.loadTasks();
                        } else {
                            const errorData = await response.json();
                            console.error('Create task error:', errorData);
                            alert('Failed to create task: ' + (errorData.message || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error('Error creating task:', error);
                        alert('Network error. Please check your connection.');
                    }
                },

                editTask(task) {
                    this.editingTask = { ...task };
                    this.showEditModal = true;
                },

                async updateTask() {
                    try {
                        const response = await fetch(`/api/tasks/${this.editingTask.id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.editingTask)
                        });
                        
                        if (response.ok) {
                            this.showEditModal = false;
                            await this.loadTasks();
                        }
                    } catch (error) {
                        console.error('Error updating task:', error);
                    }
                },

                uploadDocument(task) {
                    this.currentTask = task;
                    this.showUploadModal = true;
                },

                handleFileSelect(event) {
                    this.selectedFiles = event.target.files;
                },

                async submitUpload() {
                    if (!this.selectedFiles || !this.currentTask) {
                        alert('Please select files to upload');
                        return;
                    }

                    const formData = new FormData();
                    for (let file of this.selectedFiles) {
                        formData.append('documents[]', file);
                    }

                    try {
                        const response = await fetch(`/api/tasks/${this.currentTask.id}/documents`, {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        if (response.ok) {
                            const result = await response.json();
                            alert(result.message || 'Files uploaded successfully!');
                            this.showUploadModal = false;
                            this.selectedFiles = null;
                            await this.loadTasks();
                        } else {
                            const errorData = await response.json();
                            alert('Upload failed: ' + (errorData.error || errorData.message || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error('Error uploading files:', error);
                        alert('Network error during upload. Please try again.');
                    }
                },

                async deleteTask(taskId) {
                    if (!confirm('Are you sure you want to delete this task?')) return;
                    
                    try {
                        const response = await fetch(`/api/tasks/${taskId}`, {
                            method: 'DELETE',
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            await this.loadTasks();
                        }
                    } catch (error) {
                        console.error('Error deleting task:', error);
                    }
                },

                async saveGoogleTokens() {
                    try {
                        const response = await fetch('/api/google/save-tokens', {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            }
                        });
                        
                        const data = await response.json();
                        
                        if (response.ok) {
                            alert('Google Drive connected successfully!');
                        } else {
                            console.error('Save tokens error:', data);
                            alert('Failed to save Google Drive connection: ' + (data.error || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error('Error saving Google tokens:', error);
                        alert('Network error while saving Google Drive connection');
                    }
                },

                async connectGoogleDrive() {
                    try {
                        const response = await fetch('/api/google/auth-url', {
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (!response.ok) {
                            console.error('Response not OK:', response.status, response.statusText);
                            alert('Failed to get Google auth URL');
                            return;
                        }
                        
                        const data = await response.json();
                        console.log('Auth URL response:', data);
                        
                        if (data.auth_url) {
                            console.log('Redirecting to:', data.auth_url);
                            window.location.href = data.auth_url;
                        } else {
                            alert('No auth URL received');
                        }
                    } catch (error) {
                        console.error('Error connecting Google Drive:', error);
                        alert('Failed to connect Google Drive: ' + error.message);
                    }
                },

                getPriorityClass(priority) {
                    const classes = {
                        low: 'bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 border border-green-200',
                        medium: 'bg-gradient-to-r from-yellow-100 to-orange-100 text-yellow-700 border border-yellow-200',
                        high: 'bg-gradient-to-r from-red-100 to-pink-100 text-red-700 border border-red-200'
                    };
                    return classes[priority] || 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 border border-gray-200';
                },

                getStatusClass(status) {
                    const classes = {
                        pending: 'bg-gradient-to-r from-gray-100 to-slate-100 text-gray-700 border border-gray-200',
                        in_progress: 'bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 border border-blue-200',
                        completed: 'bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 border border-green-200'
                    };
                    return classes[status] || 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 border border-gray-200';
                },

                formatDate(date) {
                    if (!date) return 'No date set';
                    const options = { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric'
                    };
                    return new Date(date).toLocaleDateString('en-US', options);
                }
            }
        }
    </script>
</body>
</html>