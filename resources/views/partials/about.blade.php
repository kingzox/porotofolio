<section id="about" class="mx-auto max-w-7xl px-6 py-24 scroll-mt-20 border-t border-gray-100 dark:border-white/5 transition-colors duration-500">
  {{-- Label "About" --}}
  <p data-aos="fade-right" class="text-[10px] tracking-[0.4em] font-bold text-pinkCreamy dark:text-gold uppercase mb-12">About</p>

  <div class="grid grid-cols-1 gap-16 lg:grid-cols-2 lg:items-center">
    {{-- Foto Profil --}}
    <div data-aos="zoom-in" class="aspect-[4/5] overflow-hidden rounded-[2.5rem] bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10">
        <img src="{{ asset('storage/Satrio.jpeg') }}" 
             alt="Portrait Satrio" 
             class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700">
    </div>

    <div data-aos="fade-left">
      {{-- Heading dengan aksen PinkCreamy --}}
      <h2 class="text-4xl md:text-6xl font-bold tracking-tight text-gray-900 dark:text-white leading-[1.1]">
        Crafting meaning from <br> <span class="text-pinkCreamy dark:text-gold">visual chaos.</span>
      </h2>
      
      <div class="mt-8 space-y-6 text-gray-600 dark:text-white/60 text-lg leading-relaxed">
        <p>Halo, aku Satrio Wibowo! Saat ini aku adalah mahasiswa Teknik Informatika (TUP) di Telkom University Purwokerto dengan pengalaman lebih dari 3 tahun di industri kreatif.
          Proses kreatifku berakar pada rasa ingin tahu. Aku memulai dengan riset mendalam untuk menghasilkan karya yang tidak hanya estetik, tetapi juga fungsional—mulai dari identitas visual (branding) hingga ilustrasi digital yang kompleks.
        </p>

        {{-- Button Instagram --}}
        <div class="mt-8 flex flex-wrap gap-3">
          <a href="https://instagram.com/str.oow" target="_blank" 
             class="group flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-white dark:bg-white/[0.03] border border-gray-200 dark:border-white/10 text-gray-500 dark:text-white/60 text-xs font-bold uppercase tracking-widest transition-all duration-300 hover:border-pinkCreamy dark:hover:border-gold/50 hover:bg-pinkCreamy/10 dark:hover:bg-gold/10 hover:text-pinkCreamy dark:hover:text-gold hover:shadow-[0_0_20px_rgba(233,199,199,0.3)] dark:hover:shadow-[0_0_20px_rgba(216,178,92,0.2)]">
              <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
              </svg>
              <span>Instagram</span>
          </a>
        </div>
      </div>

      {{-- Skills Section --}}
      <div class="mt-12">
        <p class="text-[10px] tracking-[0.3em] font-bold text-pinkCreamy dark:text-gold uppercase mb-6">Skills & Services</p>
        <div class="flex flex-wrap gap-2 text-gray-500 dark:text-white/50 text-xs font-bold uppercase">
             @foreach(['Branding & Logo Design', 'Digital Illustration', 'UI/UX', 'Photography & Videography'] as $s)
                <span class="rounded-full px-5 py-2 border border-gray-100 dark:border-white/5 bg-white dark:bg-white/[0.03] shadow-sm">{{ $s }}</span>
             @endforeach
        </div>
      </div>
    </div>
  </div>
</section>