<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InterOps-Hub | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: { cyber: { 900: '#0f172a', 800: '#1e293b', accent: '#06b6d4' } }
                }
            }
        }
    </script>
</head>
<body class="bg-cyber-900 text-gray-200 font-sans antialiased p-8 relative">
    <div class="max-w-[95%] mx-auto space-y-6">
        <header class="border-b border-gray-700 pb-4 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">InterOps<span class="text-cyber-accent">-Hub</span></h1>
                <p class="text-sm text-gray-400 mt-1">Command Center & Dokumentasi Operasional Bagjatranin Divhubinter</p>
            </div>
        </header>

        <?= $this->renderSection('content') ?>
    </div>

    <?= $this->renderSection('modals') ?>

    <?= $this->renderSection('scripts') ?>
</body>
</html>