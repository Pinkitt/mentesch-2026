<!DOCTYPE html> 
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amarna:ital,wght@0,100..700;1,100..700&family=Nothing+You+Could+Do&display=swap" rel="stylesheet">
  <title>{{$title}}</title>
</head>

<body class="flex flex-col min-h-screen text-white bg-gradient-to-t from-green-500 to-cyan-500">
  <nav class="sticky top-0 z-50 backdrop-blur-md bg-[#49ab6d]/60 border-b border-white/10">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
      <div class="relative flex h-16 items-center justify-between">
        <div class="flex items-center">
          <img src="/logo_ver_2.png" alt="Mentesch logo" class="h-20 w-auto" />
          <div class="hidden sm:ml-6 sm:block">
            <div class="flex space-x-4 ml-4">
              <a href="/" aria-current="page" class="rounded-md px-3 py-2 text-sm font-medium text-white transition hover:bg-white/10">Kezdőlap</a>
              <a href="/allergens" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition hover:bg-white/10">Allergének</a>
              <a href="/restaurantsearch" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white transition hover:bg-white/10">Étterem kereső</a>
            </div>
          </div>
        </div>
        <div class="flex items-center space-x-4">
            <a href="/bejelentkezes" class="hover:text-indigo-400 hover:bg-white/5 hover:text-white transition hover:bg-white/10 rounded border p-2 bg-[#47c977]">Bejelentkezés</a>
        </div>
      </div>
    </div>
  </nav>
  <div class="mx-auto max-w-7xl bg-neutral-950 text-gray-200 shadow-xl flex-grow flex flex-col w-full">
    
    <header class="relative bg-white shadow-sm">
      <div class="relative w-full h-[60vh] flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <h1 class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-white text-7xl font-bold drop-shadow-lg text-center">
          {{$heading}}
        </h1>
      </div>
    </header>

    <main class="flex-grow">
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 text-gray-300">
          <h2 class="text-center">{{$slot}}</h2>
          </div>
    </main>

  </div>

  
  <footer class="bg-[#40694f] text-gray-300 px-8 py-6">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
      <div>
        <h2 class="text-xl font-semibold text-white">Mentesch</h2>
        <p class="text-sm mt-1">© 2025 Mentesch, Inc. Minden jog fenntartva.</p>
        <p class="text-sm">Ez az oldal iskolai vizsgamunka részeként készült, nem kereskedelmi célból.</p>
      </div>
      <div class="flex space-x-6">
        <a href="/allergens" class="hover:text-indigo-400 hover:bg-white/5 hover:text-white transition hover:bg-white/10">Allergének</a>
        <a href="/restaurantsearch" class="hover:text-indigo-400 hover:bg-white/5 hover:text-white transition hover:bg-white/10">Étterem kereső</a>
        <a href="/about" class="hover:text-indigo-400 hover:bg-white/5 hover:text-white transition hover:bg-white/10">Rólunk</a>
      </div>
    </div>
  </footer>
</body>
</html>