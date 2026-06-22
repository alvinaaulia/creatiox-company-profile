    <header class="fixed inset-x-0 top-0 z-[9999] bg-black/70 backdrop-blur-md pointer-events-auto">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-2 sm:py-3">
            <a href="#home" class="flex items-center gap-3 text-lg font-semibold tracking-wide text-white">
                <img src="{{ asset('images/logo.png') }}" alt="CreatioX" class="h-11 w-auto" />
                {{-- <span class="hidden sm:inline">CreatioX IT</span> --}}
            </a>

            <nav class="hidden items-center justify-center gap-4 text-sm font-medium text-white lg:flex">
                <a href="#home" class="hover:text-sky-200">Home</a>
                <a href="#tentang-kami" class="hover:text-sky-200">Tentang Kami</a>
                <a href="#layanan" class="hover:text-sky-200">Layanan</a>
                <a href="#event" class="hover:text-sky-200">Testimoni</a>
                <a href="#kontak" class="hover:text-sky-200">Kontak</a>
            </nav>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-md bg-sky-500 px-4 py-2 text-sm font-semibold text-black shadow-lg shadow-sky-500/25 transition hover:bg-sky-400 lg:hidden pointer-events-auto z-50"
                id="mobile-menu-toggle"
            >
                <span>Menu</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 5h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div class="hidden border-t border-white/10 bg-black/80 lg:hidden z-50" id="mobile-menu">
            <div class="mx-auto max-w-6xl px-4 py-4 flex flex-col gap-3">
                <a href="#home" class="text-sm font-medium text-white hover:text-sky-200">Home</a>
                <a href="#tentang-kami" class="text-sm font-medium text-white hover:text-sky-200">Tentang Kami</a>
                <a href="#layanan" class="text-sm font-medium text-white hover:text-sky-200">Layanan</a>
                <a href="#event" class="text-sm font-medium text-white hover:text-sky-200">Testimoni</a>
                <a href="#kontak" class="text-sm font-medium text-white hover:text-sky-200">Kontak</a>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const menuToggle = document.getElementById('mobile-menu-toggle');
                const mobileMenu = document.getElementById('mobile-menu');

                console.log('mobile menu init', { menuToggle, mobileMenu });

                if (!menuToggle || !mobileMenu) return;

                const toggleMenu = () => {
                    console.log('mobile menu toggled', { hidden: mobileMenu.classList.contains('hidden') });
                    mobileMenu.classList.toggle('hidden');
                };

                menuToggle.addEventListener('click', toggleMenu);
                menuToggle.addEventListener('touchstart', (e) => {
                    e.preventDefault();
                    toggleMenu();
                });
            });
        </script>
    </header>
