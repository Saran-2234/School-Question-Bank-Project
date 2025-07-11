<!DOCTYPE html>
<html>
<head>
    <title>School Admin Dashboard</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <div class="p-6">
        <h1 class="text-2xl font-bold text-indigo-700">Welcome to the School Admin Dashboard</h1>
        <p class="mt-2">You're successfully logged in as <strong><?= session('email') ?></strong></p>
    </div>
</body>
</html>
