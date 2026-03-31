<nav class="fixed top-0 left-0 w-full z-50 bg-[#F8F6F6]/95 backdrop-blur-md border-b border-[#AEA1A1]/30">

    <!-- Top Bar -->
    <div class="bg-gradient-to-r from-[#190503] via-[#4C0907] to-[#BB1A27] text-white py-2">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4 md:px-6">

            <div class="hidden md:block text-[9px] md:text-[10px] font-black uppercase tracking-[0.3em] opacity-90">
                Location de véhicules haut de gamme — Service VIP 24/7
            </div>

            <div class="flex items-center gap-4 md:gap-5 text-sm">
                <a 
                {{-- href="https://www.instagram.com/moumoufrerecar/" --}}
                 target="_blank" class="hover:scale-110 transition">
                    <i class="fab fa-instagram"></i>
                </a>

                <a 
                {{-- href="https://www.tiktok.com/@azizmoumouaziz" --}}
                 target="_blank" class="hover:scale-110 transition">
                    <i class="fab fa-tiktok"></i>
                </a>

                <a href="#" class="hover:scale-110 transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>

        </div>
    </div>


    <!-- Main Navbar -->
    <div class="max-w-7xl mx-auto flex items-center justify-between px-4 md:px-6 py-2">

        <!-- Logo -->
        <a href="/" class="transition-all duration-500 hover:brightness-110">
            <img src="/images/Image 3.png" class="h-14 sm:h-16 md:h-20 w-auto object-contain" alt="Elite Rent Logo">
        </a>


        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center gap-8 xl:gap-10 text-[#190503] text-[12px] xl:text-[13px] font-black uppercase tracking-widest">

            <a href="/" class="relative group py-2">
                Accueil
                <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-[#BB1A27] transition-all duration-500 group-hover:w-full"></span>
            </a>

            <a href="/reservation" class="relative group py-2">
                Nos Voitures
                <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-[#BB1A27] transition-all duration-500 group-hover:w-full"></span>
            </a>

            <a href="/services" class="relative group py-2">
                Services
                <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-[#BB1A27] transition-all duration-500 group-hover:w-full"></span>
            </a>

            <a href="/about" class="relative group py-2">
                À Propos
                <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-[#BB1A27] transition-all duration-500 group-hover:w-full"></span>
            </a>

            <a href="/contact" class="relative group py-2">
                Contact
                <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-[#BB1A27] transition-all duration-500 group-hover:w-full"></span>
            </a>

        </div>


        <!-- CTA Button -->
        <div class="hidden lg:block">
            <a href="/reservation" class="btn-elite text-white font-black px-6 xl:px-8 py-3 xl:py-4 rounded-full text-[10px] xl:text-[11px] uppercase tracking-[0.2em] group">

                <span class="relative z-10 flex items-center gap-2 xl:gap-3">
                    Réserver
                    <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                </span>

            </a>
        </div>


        <!-- Mobile Button -->
        <button id="mobileMenuBtn" class="lg:hidden text-[#190503] text-2xl p-2">
            <i class="fas fa-bars-staggered"></i>
        </button>

    </div>

</nav>


<!-- Mobile Menu -->
<div id="mobileMenu" class="fixed inset-0 bg-[#190503] z-[60] flex flex-col items-center justify-center gap-8 transition-all duration-700 translate-x-full opacity-0">

    <button id="closeMenuBtn"
        class="absolute top-10 right-8 text-white text-5xl font-light hover:text-[#BB1A27] transition">
        &times;
    </button>

    <div class="flex flex-col items-center gap-6">

        <a href="/" class="mobile-link">Accueil</a>
        <a href="/reservation" class="mobile-link">Nos Voitures</a>
        <a href="/services" class="mobile-link">Services</a>
        <a href="/about" class="mobile-link">À Propos</a>
        <a href="/contact" class="mobile-link">Contact</a>

    </div>

    <a href="/reservation"
        class="mt-8 bg-[#BB1A27] text-white px-10 py-4 rounded-full font-black uppercase tracking-[0.3em] text-xs shadow-[0_15px_30px_rgba(187,26,39,0.3)]">
        Réserver
    </a>

</div>


<style>

.btn-elite{
background:#BB1A27;
position:relative;
overflow:hidden;
transition:all .4s ease;
z-index:1;
display:inline-flex;
}

.btn-elite::before{
content:'';
position:absolute;
top:0;
left:-100%;
width:100%;
height:100%;
background:#190503;
transition:all .5s cubic-bezier(.4,0,.2,1);
z-index:-1;
}

.btn-elite:hover::before{
left:0;
}

.btn-elite:hover{
box-shadow:0 12px 30px rgba(0,0,0,.25);
transform:translateY(-3px);
}

.mobile-link{
color:white;
font-size:1.5rem;
font-weight:900;
text-transform:uppercase;
letter-spacing:.2em;
transition:color .3s;
}

.mobile-link:hover{
color:#BB1A27;
}

#mobileMenu.active{
transform:translateX(0);
opacity:1;
}

</style>


<script>

const menuBtn = document.getElementById('mobileMenuBtn');
const closeBtn = document.getElementById('closeMenuBtn');
const mobileMenu = document.getElementById('mobileMenu');

menuBtn.addEventListener("click", () => {

    mobileMenu.classList.remove("translate-x-full","opacity-0");
    mobileMenu.classList.add("translate-x-0","opacity-100");

    document.body.style.overflow = "hidden";
});

closeBtn.addEventListener("click", () => {

    mobileMenu.classList.add("translate-x-full","opacity-0");
    mobileMenu.classList.remove("translate-x-0","opacity-100");

    document.body.style.overflow = "auto";
});

document.querySelectorAll('.mobile-link').forEach(link => {
    link.addEventListener("click", () => {

        mobileMenu.classList.add("translate-x-full","opacity-0");
        mobileMenu.classList.remove("translate-x-0","opacity-100");

        document.body.style.overflow = "auto";
    });
});

</script>