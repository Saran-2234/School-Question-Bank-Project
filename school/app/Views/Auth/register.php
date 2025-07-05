<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuestionBank Pro - School Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-50 px-6 py-5 border-b border-gray-200 text-center">
            <h1 class="text-2xl font-bold text-indigo-800">QuestionBank Pro</h1>
            <p class="text-gray-600 mt-1">Register your school account</p>
        </div>

        <!-- Form Container -->
        <div class="px-6 py-5">
        <form id="registrationForm" class="space-y-4" method="post" action="<?= site_url('school/register') ?>">
                <!-- School Name -->
                <div>
                    <label for="schoolName" class="block text-sm font-medium text-gray-700 mb-1">
                        School Name <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="schoolName" 
                        placeholder="Enter your school name"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p id="schoolNameError" class="mt-1 text-sm text-red-600 hidden">School name is required</p>
                </div>

                <!-- Email with OTP Verification -->
                <div class="relative">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        placeholder="school@example.com"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition pr-24">
                    <button 
                        type="button" 
                        id="sendOtpBtn"
                        class="absolute right-2 bottom-2 px-3 py-1 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition disabled:bg-gray-400">
                        Send OTP
                    </button>
                    <p id="emailError" class="mt-1 text-sm text-red-600 hidden">Valid email is required</p>
                    <p id="emailSuccess" class="mt-1 text-sm text-green-600 hidden">OTP sent successfully!</p>
                </div>

                <!-- OTP Container -->
                <div id="otpContainer" class="hidden bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-3">Enter the 6-digit OTP sent to your email:</p>
                    <div class="flex space-x-2 justify-center">
                        <input type="text" maxlength="1" class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <input type="text" maxlength="1" class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <input type="text" maxlength="1" class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <input type="text" maxlength="1" class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <input type="text" maxlength="1" class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <input type="text" maxlength="1" class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <p id="otpError" class="mt-2 text-sm text-red-600 hidden">Invalid OTP code</p>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        placeholder="Create a strong password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p id="passwordError" class="mt-1 text-sm text-red-600 hidden">Password must be at least 8 characters</p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        id="confirmPassword" 
                        placeholder="Confirm your password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p id="confirmPasswordError" class="mt-1 text-sm text-red-600 hidden">Passwords must match</p>
                </div>

                <!-- Plan Selection -->
                <div>
                    <label for="plan" class="block text-sm font-medium text-gray-700 mb-1">
                        Select Plan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="plan"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <option value="">-- Select a plan --</option>
                        <option value="basic">Basic</option>
                        <option value="standard">Standard</option>
                        <option value="premium">Premium</option>
                    </select>
                    <p id="planError" class="mt-1 text-sm text-red-600 hidden">Please select a plan</p>
                </div>

                <!-- Phone Number -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Phone Number <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="tel" 
                        id="phone" 
                        placeholder="+91 98765 43210"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p id="phoneError" class="mt-1 text-sm text-red-600 hidden">Valid phone number is required</p>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                        School Address <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="address" 
                        rows="3"
                        placeholder="Enter your school's full address"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                    <p id="addressError" class="mt-1 text-sm text-red-600 hidden">Address is required</p>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="submitBtn"
                    disabled
                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Register School
                </button>

                <!-- Login Link -->
                <div class="text-center text-sm text-gray-600 mt-4">
                    Already have an account? 
                    <a href="#" class="text-indigo-600 font-medium hover:underline">Sign in here</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Basic form validation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple validation - in real app you would validate all fields
            if (document.getElementById('email').value === '') {
                document.getElementById('emailError').classList.remove('hidden');
                return;
            }
            
            // Form is valid - proceed with registration
            alert('School registration successful! (This is a demo)');
        });

        // OTP button functionality
        document.getElementById('sendOtpBtn').addEventListener('click', function() {
            const email = document.getElementById('email').value;
            
            if (!email.includes('@')) {
                document.getElementById('emailError').classList.remove('hidden');
                return;
            }
            
            // Disable button temporarily
            this.disabled = true;
            setTimeout(() => {
                this.disabled = false;
            }, 30000); // 30 seconds
            
            // Show OTP container
            document.getElementById('otpContainer').classList.remove('hidden');
            document.getElementById('emailError').classList.add('hidden');
            document.getElementById('emailSuccess').classList.remove('hidden');
            
            // In a real app, you would send the OTP via PHP here
            console.log('OTP would be sent to:', email);
        });

        // Auto-tab between OTP inputs
        document.querySelectorAll('#otpContainer input').forEach((input, index, inputs) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });
            
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    </script>
</body>
</html>