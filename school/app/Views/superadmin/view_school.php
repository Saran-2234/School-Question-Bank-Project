<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">
        <h2 class="text-2xl font-bold text-indigo-700 mb-6">School Details</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
            <div><strong>School Name:</strong> <?= esc($school['name']) ?></div>
            <div><strong>Email:</strong> <?= esc($school['email']) ?></div>
            <div><strong>Phone:</strong> <?= esc($school['phone']) ?></div>
            <div><strong>Address:</strong> <?= esc($school['address']) ?></div>
            <div>
                  <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold
            <?= $school['status'] === 'active' ? 'bg-green-100 text-green-800' :
              'bg-red-100 text-red-800' ?>">
            <?= esc($school['status']) ?>
            </span>
            <strong>Status:</strong> <?= esc($school['status']) ?></div>
            <div><strong>Plan ID:</strong> <?= esc($school['plan_id']) ?></div>
            <div><strong>Created At:</strong> <?= esc($school['created_at']) ?></div>
            <div><strong>Updated At:</strong> <?= esc($school['updated_at']) ?></div>
            <?php if ($school['status'] == 'rejected' && $school['rejection_reason']): ?>
                <div class="col-span-2 text-red-600"><strong>Rejection Reason:</strong> <?= esc($school['rejection_reason']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="<?= site_url('superadmin/dashboard') ?>" class="text-indigo-600 hover:underline">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
