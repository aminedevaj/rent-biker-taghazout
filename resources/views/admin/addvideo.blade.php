<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MoumouFrereCar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/2.png') }}">
    @vite('resources/css/app.css')
</head>
<body class="text-gray-100 font-sans flex h-screen">

    <!-- Sidebar -->
    <aside id="sidebar" class="bg-[#18181b] w-64 p-6 flex flex-col shadow-2xl border-r border-gray-800 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-2xl font-bold text-yellow-400 tracking-wide">Moumou Admin</h2>
            <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-yellow-400 text-xl">✖️</button>
        </div>
        <nav class="flex flex-col gap-2 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">📊 Dashboard</a>
            <a href="{{ route('admin.addvideo') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">📹 Ajouter Video</a>
            <a href="{{ route('admin.cars') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">🚗 Voitures Disponibles</a>
            <a href="{{ route('admin.addcars') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">➕ Ajouter Voiture</a>
            <a href="{{ route('admin.gestion') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">⚙️ Gestion Voitures</a>
            <a href="{{ route('admin.reservations') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">📅 Réservations</a>
            <a href="{{ route('admin.messages') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">💬 Messages</a>
            <a href="{{ route('admin.gestionlocation') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-[#222227] transition-all">🚗 Suivi des locations</a>
        </nav>
        <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-red-500 px-3 py-2 rounded-xl mt-6 font-semibold hover:from-red-700 hover:to-red-600 transition-all">🚪 Déconnexion</button>
        </form>
    </aside>

    <!-- Mobile toggle button -->
    <button id="openSidebar" class="md:hidden fixed top-4 right-4 z-50 bg-yellow-400 text-black p-2 rounded-lg shadow-lg">☰</button>

    <!-- Main content -->
    <main class="flex-1 p-4 sm:p-10 ml-0 md:ml-64 flex flex-col sm:flex-row gap-4 overflow-auto">

        <!-- Left column: Ajouter Video Form -->
        <div class="w-full sm:w-2/3">
            @if(session('success'))
                <div id="success-alert" class="mb-4 p-3 rounded bg-green-600 text-white font-semibold flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button onclick="document.getElementById('success-alert').remove()" class="ml-4 font-bold text-white hover:text-gray-200">&times;</button>
                </div>
                <script>
                    setTimeout(() => { const alert = document.getElementById('success-alert'); if(alert) alert.remove(); }, 5000);
                </script>
            @endif

            <header class="flex justify-between items-center mb-4">
                <h1 class="text-2xl sm:text-3xl font-bold text-yellow-400">Ajouter Une Vidéo</h1>
            </header>

            <!-- Progress bar -->
            <div id="upload-progress-container" class="mb-4 hidden">
                <label class="block text-gray-300 font-semibold mb-1">Progress</label>
                <div class="w-full bg-gray-700 rounded h-4 overflow-hidden">
                    <div id="progress-bar" class="bg-yellow-400 h-4 w-0 transition-all duration-300"></div>
                </div>
                <span id="progress-text" class="text-gray-300 text-sm mt-1 block">0%</span>
            </div>

            <!-- Video upload form -->
            <form id="video-upload-form" action="{{ route('admin.storevideo') }}" method="POST" enctype="multipart/form-data" class="bg-[#1c1c22] p-4 sm:p-6 rounded-2xl shadow-lg space-y-4">
                @csrf
                <div>
                    <label for="video" class="block mb-1 font-semibold text-gray-300">Fichier Vidéo (MP4, MOV, AVI)</label>
                    <input type="file" name="video" id="video" accept="video/*" class="w-full p-2 rounded bg-[#18181b] border border-gray-700 focus:outline-none focus:border-[#DAA964]" required>
                </div>

                <button type="submit" class="mt-4 bg-[#DAA964] text-[#1a1c24] px-4 py-2 rounded-2xl font-semibold hover:bg-yellow-500 transition-all">
                    Ajouter la Vidéo
                </button>
            </form>
        </div>

        <!-- Right column: Video Catalogue -->
        <div class="w-full sm:w-1/3 p-4 rounded-2xl overflow-y-auto max-h-screen bg-[#1c1c22] shadow-lg">
            <h2 class="text-xl font-bold text-yellow-400 mb-4">Catalogue des Vidéos</h2>
            <div class="space-y-4">
                @foreach($videos as $video)
                    <div class="bg-[#2a2c34] p-3 rounded-xl shadow hover:shadow-yellow-500/10 transition-all relative">
                        <video controls class="w-full rounded">
                            <source src="{{ asset('uploads/videos/'.$video->video) }}" type="video/mp4">
                            Votre navigateur ne supporte pas la vidéo.
                        </video>
                        <!-- Delete button -->
                        <form action="{{ route('admin.deletevideo', $video->id) }}" method="POST" class="absolute top-2 right-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 text-sm">
                                Supprimer
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

    <script>
        const form = document.getElementById('video-upload-form');
        const progressContainer = document.getElementById('upload-progress-container');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');

        form.addEventListener('submit', function(e){
            e.preventDefault();

            progressContainer.classList.remove('hidden');

            const formData = new FormData(form);
            const xhr = new XMLHttpRequest();

            xhr.open('POST', form.action, true);

            xhr.upload.addEventListener('progress', function(e){
                if(e.lengthComputable){
                    const percent = Math.round((e.loaded / e.total) * 100);
                    progressBar.style.width = percent + '%';
                    progressText.textContent = percent + '%';
                }
            });

            xhr.onload = function(){
                if(xhr.status === 200){
                    progressBar.style.width = '100%';
                    progressText.textContent = 'Upload terminé!';
                    form.reset();
                    setTimeout(() => {
                        progressContainer.classList.add('hidden');
                        progressBar.style.width = '0%';
                        progressText.textContent = '0%';
                        location.reload();
                    }, 2000);
                } else {
                    progressText.textContent = 'Erreur lors de l\'upload';
                }
            };

            xhr.send(formData);
        });

        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        openBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
        });
        closeBtn.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
        });
    </script>

</body>
</html>
