<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VPOS - Modern Landing Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-blue-600 text-white font-sans">

  <!-- 🔹 Navbar -->
  <nav class="w-full bg-blue-600/80 backdrop-blur-md border-b border-blue-500/40 fixed top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
      <h1 class="text-2xl font-extrabold tracking-wide flex items-center gap-2">
        <i data-lucide="play-circle" class="w-6 h-6"></i> PLAY
      </h1>
      <ul class="hidden md:flex items-center gap-8 text-sm font-medium">
        <li><a href="#" class="hover:text-gray-200 transition">Home</a></li>
        <li><a href="#" class="hover:text-gray-200 transition">About</a></li>
        <li><a href="#" class="hover:text-gray-200 transition">Pricing</a></li>
        <li><a href="#" class="hover:text-gray-200 transition">Team</a></li>
        <li><a href="#" class="hover:text-gray-200 transition">Contact</a></li>
        <li><a href="#" class="hover:text-gray-200 transition">Blog</a></li>
        <li><a href="#" class="hover:text-gray-200 transition">Pages</a></li>
      </ul>
      <div class="flex items-center gap-3">
        <a href="{{ route('login') }}" class="text-sm font-medium hover:text-gray-200">Sign In</a>
        <a href="{{ route('register') }}" class="bg-white text-blue-700 px-4 py-2 rounded-md font-semibold hover:bg-gray-100 transition">Sign Up</a>
      </div>
    </div>
  </nav>

  <!-- 🔹 Hero Section -->
  <section class="pt-32 pb-20 text-center px-6">
    <div class="max-w-3xl mx-auto">
      <h2 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-6">
        Open-Source Web Template for <span class="text-yellow-300">SaaS</span>, Startup, Apps, and More
      </h2>
      <p class="text-blue-100 text-lg mb-8">
        Multidisciplinary Web Template Built with Your Favourite Technology <br>
        <span class="font-semibold">HTML, Tailwind, and React.</span>
      </p>
      <div class="flex justify-center gap-4">
        <a href="#" class="bg-white text-blue-700 px-6 py-3 rounded-md font-semibold hover:bg-gray-100 transition">Download Now</a>
        <a href="#" class="border border-white/70 text-white px-6 py-3 rounded-md font-semibold hover:bg-white hover:text-blue-700 transition">Star on GitHub</a>
      </div>
      <p class="mt-10 text-sm text-blue-100">Built with latest technology</p>

      <!-- Icons -->
      <div class="flex justify-center gap-10 mt-6 opacity-90">
        <i data-lucide="box" class="w-8 h-8"></i>
        <i data-lucide="wind" class="w-8 h-8"></i>
        <i data-lucide="atom" class="w-8 h-8"></i>
        <i data-lucide="globe" class="w-8 h-8"></i>
      </div>
    </div>
  </section>

  <!-- 🔹 Image Preview -->
  <section class="flex justify-center">
    <img src="https://cdn.tailgrids.com/tailadmin/images/dashboard-preview.png" 
         alt="Dashboard Preview"
         class="rounded-xl shadow-2xl w-3/4 max-w-5xl border border-white/20">
  </section>

  <!-- 🔹 Footer -->
  <footer class="mt-20 py-6 border-t border-blue-500/40 text-center text-blue-100 text-sm">
    Made with ❤️ using <a href="https://tailwindcss.com" target="_blank" class="text-white font-medium hover:underline">Tailwind CSS</a>
  </footer>

  <script>lucide.createIcons();</script>
</body>
</html>
