<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IoT Monitoring | Dashboard</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-indigo-50 text-indigo-950 min-h-screen">

    <header class="bg-indigo-950 text-white px-6 pt-4 pb-24">
        <div class="max-w-5xl mx-auto">
            <nav class="flex flex-wrap items-center gap-5 text-sm text-indigo-200">
                <strong class="text-lg text-white mr-auto">IoT Monitor</strong>
                <a href="ind.php" class="text-white border-b-2 border-teal-400">Dashboard</a>
                <a href="" class="hover:text-white">Lieux</a>
                <a href="#" class="hover:text-white">Équipements</a>
                <a href="#" class="hover:text-white">Groupes</a>
                <a href="#" class="text-rose-300">Déconnexion</a>
            </nav>
            <h1 class="text-4xl font-bold mt-10">Dashboard</h1>
            <p class="text-indigo-300 mt-1">Bienvenue, Administrateur. Vue globale de votre plateforme IoT.</p>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 -mt-14 pb-10 space-y-6">

        <section class="grid grid-cols-2 md:grid-cols-4 bg-white rounded-3xl shadow-lg p-3">
            <div class="p-4"><p class="text-4xl font-bold">4</p><p class="text-sm text-slate-500">Total des lieux</p></div>
            <div class="p-4"><p class="text-4xl font-bold">18</p><p class="text-sm text-slate-500">Équipements</p></div>
            <div class="p-4"><p class="text-4xl font-bold">12</p><p class="text-sm text-slate-500">En ligne</p></div>
            <div class="p-4"><p class="text-4xl font-bold">3</p><p class="text-sm text-slate-500">Groupes</p></div>
        </section>

        <section class="bg-white rounded-3xl p-6">
            <h2 class="font-bold text-lg mb-4">État des équipements</h2>
            <!-- Un carré = un équipement -->
            <div class="flex flex-wrap gap-2">
                <span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span><span class="w-8 h-8 rounded-lg bg-teal-500" title="En ligne"></span>
                <span class="w-8 h-8 rounded-lg bg-rose-500" title="Hors ligne"></span><span class="w-8 h-8 rounded-lg bg-rose-500" title="Hors ligne"></span><span class="w-8 h-8 rounded-lg bg-rose-500" title="Hors ligne"></span><span class="w-8 h-8 rounded-lg bg-rose-500" title="Hors ligne"></span>
                <span class="w-8 h-8 rounded-lg bg-amber-400" title="En maintenance"></span><span class="w-8 h-8 rounded-lg bg-amber-400" title="En maintenance"></span>
            </div>
            <div class="flex flex-wrap gap-6 mt-4 text-sm">
                <p><span class="inline-block w-3 h-3 rounded-full bg-teal-500"></span> En ligne : <strong>12</strong></p>
                <p><span class="inline-block w-3 h-3 rounded-full bg-rose-500"></span> Hors ligne : <strong>4</strong></p>
                <p><span class="inline-block w-3 h-3 rounded-full bg-amber-400"></span> En maintenance : <strong>2</strong></p>
            </div>
        </section>

        <section class="bg-white rounded-3xl p-6">
            <div class="flex justify-between items-center mb-2">
                <h2 class="font-bold text-lg">Équipements récents</h2>
                <a href="#" class="text-sm text-indigo-600 hover:underline">Voir tout</a>
            </div>
            <div class="flex justify-between items-center gap-3 py-4 border-t border-indigo-50">
                <div><p class="font-semibold">Capteur température</p><p class="text-sm text-slate-500">SN-2026-001, Bâtiment A</p></div>
                <span class="text-xs font-semibold rounded-full px-3 py-1 bg-teal-100 text-teal-800">En ligne</span>
            </div>
            <div class="flex justify-between items-center gap-3 py-4 border-t border-indigo-50">
                <div><p class="font-semibold">Capteur humidité</p><p class="text-sm text-slate-500">SN-2026-002, Bâtiment B</p></div>
                <span class="text-xs font-semibold rounded-full px-3 py-1 bg-rose-100 text-rose-800">Hors ligne</span>
            </div>
            <div class="flex justify-between items-center gap-3 py-4 border-t border-indigo-50">
                <div><p class="font-semibold">Capteur pression</p><p class="text-sm text-slate-500">SN-2026-003, Bâtiment C</p></div>
                <span class="text-xs font-semibold rounded-full px-3 py-1 bg-amber-100 text-amber-800">En maintenance</span>
            </div>
        </section>

    </main>
</body>
</html>