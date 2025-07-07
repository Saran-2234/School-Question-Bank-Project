<!-- Save this as: app/Views/auth/register.php -->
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
        <form id="registrationForm" method="post" action="<?= base_url('school/register') ?>" class="space-y-4">
                <?php if (session()->getFlashdata('error')): ?>
    <div class="text-green-600 text-center mb-4 font-medium">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>


                <!-- School Name -->
                <div>
                    <label for="schoolName" class="block text-sm font-medium text-gray-700 mb-1">School Name <span class="text-red-500">*</span></label>
                    <input type="text" id="schoolName" name="name" placeholder="Enter your school name"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p id="schoolNameError" class="mt-1 text-sm text-red-600 hidden">School name is required</p>
                </div>

                <!-- Email with OTP Verification -->
                <div class="relative">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" placeholder="school@example.com"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition pr-24 bg-white">
                    <button type="button" id="sendOtpBtn"
                        class="absolute right-2 bottom-2 px-3 py-1 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition disabled:bg-gray-400">
                        Send OTP
                    </button>
                    <p id="emailError" class="mt-1 text-sm text-red-600 hidden">Valid email is required</p>
                    <p id="emailSuccess" class="mt-1 text-sm text-green-600 hidden">OTP sent successfully!</p>
                    <p id="emailFail" class="mt-1 text-sm text-red-600 hidden">Failed to send OTP.</p>
                </div>

                <!-- OTP Container -->
                <div id="otpContainer" class="hidden bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-3">Enter the 6-digit OTP sent to your email:</p>
                    <div class="flex space-x-2 justify-center">
                        <?php for ($i = 0; $i < 6; $i++): ?>
                            <input type="text" name="otp[]" maxlength="1"
                                class="w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <?php endfor; ?>
                    </div>
                    <p id="otpError" class="mt-2 text-sm text-red-600 hidden">Invalid OTP code</p>
                </div>

                <!-- OTP Verify Button -->
                <div id="verifyOtpSection" class="mt-3 flex justify-center hidden">
                    <button type="button" id="verifyOtpBtn"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                        Verify OTP
                    </button>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password" placeholder="Create a strong password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm your password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>

                <!-- Plan Selection -->
                <div>
                    <label for="plan" class="block text-sm font-medium text-gray-700 mb-1">Select Plan <span class="text-red-500">*</span></label>
                    <select id="plan" name="plan_id"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <option value="">-- Select a plan --</option>
                        <option value="1">Basic</option>
                        <option value="2">Standard</option>
                        <option value="3">Premium</option>
                    </select>
                </div>

                <!-- Phone Number -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="+91 98765 43210"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">School Address <span class="text-red-500">*</span></label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your school's full address"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    Register School
                </button>

                <!-- Login Link -->
                <div class="text-center text-sm text-gray-600 mt-4">
                    Already have an account? 
                    <a href="<?= base_url('login')?>" class="text-indigo-600 font-medium hover:underline">Sign in here</a>
                </div>
            </form>
        </div>
    </div>

<script>
document.getElementById('sendOtpBtn').addEventListener('click', function () {
    const email = document.getElementById('email').value;
    if (!email.includes('@')) {
        document.getElementById('emailError').classList.remove('hidden');
        return;
    }

    this.disabled = true;
    fetch('/register/send-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Hide the Send OTP button
            this.classList.add('hidden');
            // Show OTP container and verification button
            document.getElementById('otpContainer').classList.remove('hidden');
            document.getElementById('verifyOtpSection').classList.remove('hidden');
            // Update success message
            document.getElementById('emailError').classList.add('hidden');
            document.getElementById('emailSuccess').textContent = 'OTP sent successfully!';
            document.getElementById('emailSuccess').classList.remove('hidden');
        } else {
            alert(data.message);
            this.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        this.disabled = false;
    });
});

document.getElementById('verifyOtpBtn').addEventListener('click', function () {
    const email = document.getElementById('email').value;
    const otpInputs = document.querySelectorAll('#otpContainer input');
    let enteredOtp = '';
    otpInputs.forEach(input => enteredOtp += input.value);

    if (enteredOtp.length !== 6) {
        alert("Please enter the full 6-digit OTP.");
        return;
    }

    fetch('/register/verify-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ email: email, otp: enteredOtp })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            // Change success message to "OTP verified!"
            document.getElementById('emailSuccess').textContent = 'OTP verified!';
            
            // Lock the email field after verification
            const emailInput = document.getElementById('email');
            emailInput.readOnly = true;
            emailInput.classList.add('bg-gray-100');
            
            // Hide OTP-related elements
            document.getElementById('otpContainer').classList.add('hidden');
            document.getElementById('verifyOtpSection').classList.add('hidden');
            
            // Enable submit button
            document.getElementById('submitBtn').disabled = false;
        } else {
            document.getElementById('otpError').textContent = data.message || 'Invalid OTP code';
            document.getElementById('otpError').classList.remove('hidden');
            otpInputs.forEach(input => input.value = '');
        }
    });
});

// Auto-tab OTP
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