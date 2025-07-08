<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuestionBank Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes underline {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        .role.selected::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #6366f1 0%, #4338ca 100%);
            animation: underline 0.3s ease;
            border-radius: 2px;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center p-4 font-['Inter']">
    <div class="w-full max-w-md bg-white rounded-xl shadow-xl overflow-hidden backdrop-blur-sm bg-opacity-90 border border-white border-opacity-30">
        <!-- Login Container -->
        <div class="p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">QuestionBank Pro</h1>
                <p class="text-gray-500 mt-1">Sign in to your account</p>
            </div>
            
            <!-- Role Selector -->
            <div class="flex justify-center gap-6 mb-8">
                <div class="relative">
                    <button id="admin-tab" class="px-1 py-2 text-indigo-600 font-medium transition-colors duration-200 relative" onclick="switchForm('admin')">
                        Admin
                    </button>
                    <div class="role-indicator absolute bottom-0 left-0 w-full h-0.5 bg-indigo-600 rounded-full transition-all duration-300"></div>
                </div>
                <div class="relative">
                    <button id="staff-tab" class="px-1 py-2 text-gray-500 font-medium hover:text-gray-700 transition-colors duration-200" onclick="switchForm('staff')">
                        Staff
                    </button>
                    <div class="role-indicator absolute bottom-0 left-0 w-0 h-0.5 bg-indigo-600 rounded-full transition-all duration-300"></div>
                </div>
            </div>
            
            <!-- Admin Login Form -->
            <form id="admin-form" class="space-y-5 animate-fade-in" method="post" action="<?= site_url('auth/login') ?>">
                <div>
                    <label for="admin-email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <input type="email" id="admin-email" placeholder="admin@school.edu" name="email"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label for="admin-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="admin-password" name="password" placeholder="Enter your password" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-admin" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="remember-admin" class="ml-2 block text-sm text-gray-700">Remember me</label>
                    </div>
                    <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                </div>
                
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:-translate-y-0.5">
                    Sign In
                </button>
                
            </form>
            
            <!-- Staff Login Form -->
            <form id="staff-form" class="space-y-5 hidden animate-fade-in">
                <div>
                    <label for="staff-email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <input type="email" id="staff-email" placeholder="staff@school.edu" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label for="staff-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="staff-password" placeholder="Enter your password" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-staff" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="remember-staff" class="ml-2 block text-sm text-gray-700">Remember me</label>
                    </div>
                    <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                </div>
                
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:-translate-y-0.5">
                    Sign In
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <a href="<?= base_url('register')?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Don't have an account? Request Access</a>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-200 text-center">
            <p class="text-xs text-gray-500">&copy; 2024 QuestionBank Pro. All rights reserved.</p>
        </div>
    </div>

    <script>
        function switchForm(formType) {
            // Update tab styling
            const adminTab = document.getElementById('admin-tab');
            const staffTab = document.getElementById('staff-tab');
            const adminIndicator = adminTab.nextElementSibling;
            const staffIndicator = staffTab.nextElementSibling;
            
            if (formType === 'admin') {
                adminTab.classList.remove('text-gray-500', 'hover:text-gray-700');
                adminTab.classList.add('text-indigo-600');
                staffTab.classList.remove('text-indigo-600');
                staffTab.classList.add('text-gray-500', 'hover:text-gray-700');
                
                // Animate indicators
                adminIndicator.classList.remove('w-0');
                adminIndicator.classList.add('w-full');
                staffIndicator.classList.remove('w-full');
                staffIndicator.classList.add('w-0');
                
                // Switch forms
                document.getElementById('staff-form').classList.add('hidden');
                document.getElementById('admin-form').classList.remove('hidden');
                document.getElementById('admin-form').classList.add('animate-fade-in');
            } else {
                staffTab.classList.remove('text-gray-500', 'hover:text-gray-700');
                staffTab.classList.add('text-indigo-600');
                adminTab.classList.remove('text-indigo-600');
                adminTab.classList.add('text-gray-500', 'hover:text-gray-700');
                
                // Animate indicators
                staffIndicator.classList.remove('w-0');
                staffIndicator.classList.add('w-full');
                adminIndicator.classList.remove('w-full');
                adminIndicator.classList.add('w-0');
                
                // Switch forms
                document.getElementById('admin-form').classList.add('hidden');
                document.getElementById('staff-form').classList.remove('hidden');
                document.getElementById('staff-form').classList.add('animate-fade-in');
            }
        }
    </script>
</body>
</html>