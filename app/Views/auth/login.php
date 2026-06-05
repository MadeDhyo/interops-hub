<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InterOps Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { 
                extend: { 
                    colors: { 
                        'cyber-900': '#09090b', 
                        'cyber-800': '#18181b', 
                        'cyber-accent': '#06b6d4',
                        'cyber-magenta': '#d946ef'
                    },
                    fontFamily: {
                        sans: ['"Space Grotesk"', 'sans-serif'],
                    }
                } 
            }
        }
    </script>
</head>
<body class="bg-cyber-900 h-screen flex items-center justify-center font-sans text-gray-300 antialiased">
    <div class="bg-cyber-800 p-8 rounded-xl shadow-[0_0_30px_rgba(6,182,212,0.1)] border border-gray-800 w-96 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyber-accent to-cyber-magenta shadow-[0_0_15px_#06b6d4]"></div>
        
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-1 tracking-tight">InterOps Hub</h2>
            <p class="text-xs text-cyber-accent uppercase tracking-[0.2em] font-medium">Secure Gateway</p>
        </div>

        <?php if(session()->getFlashdata('msg')): ?>
            <div class="bg-red-950/50 border border-red-500/50 text-red-400 text-sm p-3 rounded mb-6 text-center font-medium animate-pulse">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

            <form action="<?= base_url('login/attempt') ?>" method="post" class="space-y-5">            
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1.5 tracking-wider">Username</label>
                <input type="text" name="username" required autocomplete="off" class="w-full bg-cyber-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:border-cyber-accent focus:ring-1 focus:ring-cyber-accent focus:outline-none transition-all shadow-inner">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1.5 tracking-wider">Password</label>
                <input type="password" name="password" required class="w-full bg-cyber-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:border-cyber-accent focus:ring-1 focus:ring-cyber-accent focus:outline-none transition-all shadow-inner">
            </div>
            <button type="submit" class="w-full bg-cyber-accent hover:bg-cyan-400 text-cyber-900 font-bold py-3 px-4 rounded-lg transition-all mt-8 shadow-[0_0_20px_rgba(6,182,212,0.4)] hover:shadow-[0_0_30px_rgba(6,182,212,0.6)]">
                AUTHORIZE_
            </button>
        </form>
    </div>
</body>
</html>