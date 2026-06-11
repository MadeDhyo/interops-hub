<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>InterOps-Hub - Command Center</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>
    
    <script>
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                "cyber-800": "#1B2B48",
                "cyber-900": "#000D1A",
                "cyber-accent": "#00FFFF",
                "surface-container": "#1d2021",
                "surface": "#111415",
                "tertiary": "#e9c176",
                "tertiary-container": "#231700",
                "on-tertiary-container": "#9e7d3a",
                "on-surface-variant": "#c4c6ce",
                "on-surface": "#e1e3e4",
                "on-secondary-fixed-variant": "#374765",
                "outline-variant": "#43474d"
              }
            }
          }
        }
    </script>
    
    <style>
        body { background-color: #001A33; color: #e1e3e4; font-family: 'Hanken Grotesk', sans-serif; }
        .gold-glow { box-shadow: inset 0 0 15px rgba(197, 160, 89, 0.2); }
        .neon-cyan-glow { box-shadow: 0 0 10px rgba(0, 255, 255, 0.4); }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body class="antialiased overflow-hidden flex h-screen">

    <nav class="fixed h-full left-0 top-0 w-64 border-r border-outline-variant bg-surface-container flex flex-col py-6 px-4 gap-6 z-50">
        <div class="flex items-center gap-3 mb-6">
            <span class="material-symbols-outlined text-tertiary text-4xl" style="font-variation-settings: 'FILL' 1;">shield</span>
            <div>
                <h1 class="text-xl font-bold text-tertiary tracking-tight">Divhubinter</h1>
                <p class="text-xs text-on-surface-variant">InterOps-Hub Command</p>
            </div>
        </div>
        
        <div class="flex flex-col gap-2">
            <?php 
                // Cek segmen URL saat ini
                $uri = service('request')->getUri()->getPath(); 
            ?>

            <a class="flex items-center gap-3 px-4 py-2.5 transition-all duration-200 <?= ($uri == 'dashboard' || $uri == '') ? 'bg-tertiary-container text-tertiary rounded-xl border-l-4 border-tertiary gold-glow font-bold scale-95' : 'text-on-surface-variant hover:text-on-surface hover:bg-on-secondary-fixed-variant rounded-lg' ?>" href="/dashboard">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-2.5 transition-all duration-200 <?= ($uri == 'surat-masuk') ? 'bg-tertiary-container text-tertiary rounded-xl border-l-4 border-tertiary gold-glow font-bold scale-95' : 'text-on-surface-variant hover:text-on-surface hover:bg-on-secondary-fixed-variant rounded-lg' ?>" href="/surat-masuk">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' <?= ($uri == 'surat-masuk') ? 1 : 0 ?>;">inbox</span>
                <span>Surat Masuk</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-2.5 transition-all duration-200 <?= ($uri == 'surat-keluar') ? 'bg-tertiary-container text-tertiary rounded-xl border-l-4 border-tertiary gold-glow font-bold scale-95' : 'text-on-surface-variant hover:text-on-surface hover:bg-on-secondary-fixed-variant rounded-lg' ?>" href="/surat-keluar">
                <span class="material-symbols-outlined">send</span>
                <span>Surat Keluar</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-2.5 transition-all duration-200 <?= ($uri == 'settings') ? 'bg-tertiary-container text-tertiary rounded-xl border-l-4 border-tertiary gold-glow font-bold scale-95' : 'text-on-surface-variant hover:text-on-surface hover:bg-on-secondary-fixed-variant rounded-lg' ?>" href="/settings">
                <span class="material-symbols-outlined">settings</span>
                <span>Settings</span>
            </a>
        </div>
    </nav>

    <div class="flex-1 ml-64 flex flex-col h-screen overflow-hidden">
        <main class="flex-1 overflow-y-auto p-8 bg-[#001A33]">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <?= $this->renderSection('modals') ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>