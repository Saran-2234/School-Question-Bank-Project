<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SchoolAdmin Login - QuestionBank Pro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-md bg-white rounded-xl shadow-2xl overflow-hidden">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 text-center">
      <h1 class="text-3xl font-bold text-white">QuestionBank Pro</h1>
      <p class="text-indigo-100 mt-1">Sign in to your school account</p>
    </div>

    <div class="px-8 py-6">
    <?php if (session()->getFlashdata('success')): ?>
  <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

      <form method="post" action="<?= site_url('auth/login') ?>" class="space-y-5">
        <input type="hidden" name="role" value="schooladmin">

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
          <input type="email" name="email" required placeholder="Enter your school email"
                 class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
          <input type="password" name="password" required placeholder="Enter your password"
                 class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
        </div>

        <button type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition flex items-center justify-center">
          <i class="fas fa-sign-in-alt mr-2"></i>Sign In
        </button>
    </form>

    <div class="text-center text-sm text-gray-600 mt-6 pt-4 border-t border-gray-200">
      Don't have an account? <a href="<?= base_url('register') ?>" class="text-indigo-600 font-medium hover:underline">Register here</a>
    </div>
    </div>
  </div>

</body>
</html>
