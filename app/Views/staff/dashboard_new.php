<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title>Staff Dashboard - <?= esc($school['name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stats-card { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stats-card-2 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stats-card-3 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .stats-card-4 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .nav-item { transition: all 0.3s ease; }
        .nav-item:hover { background: linear-gradient(90deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%); }
        .nav-item.active { background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.05) 100%); border-right: 4px solid #10b981; }
        .animate-fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .notification-badge { animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }

        /* Error styling for form inputs */
        .border-red-500 {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 1px #ef4444;
        }

        .error-message {
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        /* Modal animations */
        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .status-draft {
            background-color: #e5e7eb;
            color: #374151;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .question-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .question-card:hover {
            border-left-color: #10b981;
            transform: translateX(4px);
        }

        .modal {
            display: none;
        }
        
        .modal.show {
            display: flex;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Enhanced Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl sidebar-transition flex flex-col">
        <!-- Staff Header -->
        <div class="gradient-bg h-24 flex items-center justify-center relative flex-shrink-0 py-4">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="relative text-center px-4 w-full">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-user-tie text-white text-xl"></i>
                </div>
                <h1 class="text-white text-sm font-bold leading-tight"><?= esc($user['name']) ?></h1>
                <p class="text-white text-xs opacity-90 leading-tight mt-1">Staff Portal</p>
            </div>
        </div>
        <!-- Navigation Menu -->
        <nav class="mt-6 px-3 flex-grow overflow-y-auto">
            <div class="space-y-1">
                <a href="#" onclick="showSection('dashboard')"
                    class="nav-item active flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-tachometer-alt text-green-600 text-sm"></i>
                    </div>
                    <span>Dashboard</span>
                </a>
                <a href="#" onclick="showSection('questions')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-question-circle text-blue-600 text-sm"></i>
                    </div>
                    <span>My Questions</span>
                </a>
                <a href="#" onclick="showSection('create-question')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-plus-circle text-purple-600 text-sm"></i>
                    </div>
                    <span>Create Question</span>
                </a>
                <a href="#" onclick="showSection('question-papers')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-alt text-orange-600 text-sm"></i>
                    </div>
                    <span>Question Papers</span>
                </a>
                <a href="#" onclick="showSection('subjects')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-book text-indigo-600 text-sm"></i>
                    </div>
                    <span>Subjects</span>
                </a>
                <a href="#" onclick="showSection('reports')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-chart-bar text-yellow-600 text-sm"></i>
                    </div>
                    <span>Reports</span>
                </a>
                <a href="#" onclick="showSection('profile')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user text-pink-600 text-sm"></i>
                    </div>
                    <span>Profile</span>
                </a>
            </div>
        </nav>

        <!-- User Profile Section -->
        <div class="p-4 border-t border-gray-200 flex-shrink-0">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-sm"><?= strtoupper(substr($user['name'], 0, 2)) ?></span>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-800 truncate"><?= esc($user['name']) ?></p>
                    <p class="text-xs text-gray-600"><?= esc($user['designation'] ?? 'Staff Member') ?></p>
                </div>
            </div>
            <a href="<?= site_url('staff/logout') ?>" class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition duration-200 inline-block text-center text-sm">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Enhanced Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <button class="lg:hidden text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100" onclick="toggleSidebar()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="ml-4">
                        <h2 id="pageTitle" class="text-2xl font-bold text-gray-800">Staff Dashboard</h2>
                        <p id="pageSubtitle" class="text-sm text-gray-600 mt-1">Welcome back, <?= esc($user['name']) ?>!</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button id="notificationBtn" class="p-2 text-gray-400 hover:text-gray-600 relative rounded-lg hover:bg-gray-100 transition-colors" onclick="toggleNotifications()">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="notification-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center notification-badge" style="display: none;">0</span>
                        </button>

                        <!-- Notification Dropdown -->
                        <div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50" style="display: none;">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
                            </div>
                            <div id="notifications-list" class="max-h-96 overflow-y-auto">
                                <div class="p-4 text-center text-gray-500">
                                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                    <p>No new notifications</p>
                                </div>
                            </div>
                            <div class="p-3 border-t border-gray-200 text-center">
                                <button onclick="markAllAsRead()" class="text-blue-600 hover:text-blue-800 text-sm">Mark all as read</button>
                            </div>
                        </div>
                    </div>
                    <div class="w-8 h-8 gradient-bg rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-sm"><?= strtoupper(substr($user['name'], 0, 2)) ?></span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 border border-green-200">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-6 border border-red-200">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Dashboard Section -->
            <div id="dashboard-section" class="section active">
                <!-- Enhanced Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 animate-fade-in">
                    <div class="stats-card card-hover p-6 rounded-xl shadow-lg text-white relative overflow-hidden cursor-pointer transition-transform duration-200 hover:scale-105" onclick="showSection('questions')">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-white bg-opacity-10 rounded-full -mr-10 -mt-10"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-opacity-80 text-sm">Questions Created</p>
                                    <p class="text-3xl font-bold text-white"><?= $stats['total_questions'] ?? $stats['questions_created'] ?? 0 ?></p>
                                    <p class="text-white text-opacity-90 text-sm mt-1">
                                        <i class="fa fa-arrow-up mr-1"></i>Questions created
                                    </p>
                                </div>
                                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                                    <i class="fas fa-question-circle text-2xl text-white"></i>
                                </div>
                            </div>
                            <div class="mt-3 text-white text-opacity-70 text-xs">
                                <i class="fas fa-mouse-pointer mr-1"></i>Click to view questions
                            </div>
                        </div>
                    </div>
