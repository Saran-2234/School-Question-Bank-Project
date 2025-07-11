<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SchoolAdmin Login - QuestionBank Pro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center p-6 font-['Inter']">

  <div class="max-w-md w-full bg-white bg-opacity-90 backdrop-blur-sm border border-white border-opacity-30 rounded-xl shadow-xl p-8">
    <div class="text-center mb-6">
      <h2 class="text-xl font-bold text-gray-800">SchoolAdmin Login</h2>
    </div>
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
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" required placeholder="schooladmin@school.edu"
               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" name="password" required placeholder="••••••••"
               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500">
      </div>

      <button type="submit"
              class="w-full bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
        Sign In
      </button>
    </form>
  </div>

</body>
</html>
