<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nos Vidéos - MoumouFrereCar</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/png" href="{{ asset('images/2.png') }}">
</head>
<body class="bg-gray-900 text-white font-sans">

<section class="py-16 px-4 bg-gradient-to-b from-gray-900 to-gray-800">
  <div class="max-w-7xl mx-auto">
    <h2 class="text-5xl font-extrabold text-yellow-400 mb-12 text-center tracking-wide">Nos Vidéos Exclusives</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
      @foreach($videos as $video)
      <div class="relative rounded-3xl overflow-hidden shadow-2xl group border border-gray-700">

        <!-- VIDEO -->
        <video class="w-full h-full object-cover rounded-3xl transition-transform duration-500 group-hover:scale-105"
               autoplay loop playsinline muted preload="metadata">
          <source src="{{ asset('uploads/videos/'.$video->video) }}" type="video/mp4">
          Votre navigateur ne supporte pas les vidéos.
        </video>

        
        

      </div>
      @endforeach
    </div>
  </div>
</section>

<script>
// FUNCTIONAL CONTROLS
document.querySelectorAll('.group').forEach(container => {
  const video = container.querySelector('video');
  const playBtn = container.querySelector('.play-btn');
  const muteBtn = container.querySelector('.mute-btn');
  const progressBar = container.querySelector('.progress-bar');

  // AUTOPLAY MUTED (browser rules)
  video.muted = true;
  video.play().catch(() => {});

  // PLAY / PAUSE BUTTON
  playBtn.addEventListener('click', () => {
    if(video.paused){
      video.play();
      playBtn.textContent = '⏸';
    } else {
      video.pause();
      playBtn.textContent = '▶';
    }
  });

  // MUTE / UNMUTE BUTTON
  muteBtn.addEventListener('click', () => {
    video.muted = !video.muted;
    muteBtn.textContent = video.muted ? '🔇' : '🔊';

    // Play video if user unmutes and paused
    if(!video.paused && !video.muted) return;
    if(video.paused) video.play();
  });

  // PROGRESS BAR UPDATE
  video.addEventListener('timeupdate', () => {
    const percent = (video.currentTime / video.duration) * 100 || 0;
    progressBar.style.width = percent + '%';
  });
});
</script>

</body>
</html>
