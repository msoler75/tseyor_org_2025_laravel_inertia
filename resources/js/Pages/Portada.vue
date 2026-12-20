<template>
    <!-- Hero -->
    <section id="hero" class="relative overflow-hidden w-full aspect-[3242/1216] min-h-[333px]">
        <div class="absolute inset-0" :style="estiloFondo(fondoA)"></div>
        <div class="absolute top right p-4 flex flex-col gap-2">
            <div class="flex gap-1">
            <span class="btn" @click="h1sel=(h1sel+1)%9">H1({{ h1sel }})</span>
            <span class="btn" @click="h1size+=1">+</span> <span>{{ h1size }}</span> <span class="btn" @click="h1size-=1">-</span>
            </div>
                <div class="flex gap-1">
            <span class="btn" @click="h2sel=(h2sel+1)%5">H2({{ h2sel }})</span>
           <span class="btn" @click="h2size+=1">+</span>  <span>{{ h2size }}</span> <span class="btn" @click="h2size-=1">-</span>
            </div>
        </div>
        <div class="absolute top-[13%] left-1/2 -translate-x-1/2 w-[65%] flex flex-col items-center text-center">
            <!--
                <h1 class="font-montserrat font-extrabold leading-[1.05] whitespace-nowrap mb-2

                text-[clamp(32px,4.3vw,88px)]
                bg-linear-to-b from-yellow-500 to-secondary bg-clip-text text-transparent
                "
                ">
                MUNDO ARMÓNICO
            </h1>
            -->




<!-- h1sel == 0: Oro Solar vibrante (reemplazo viable) -->
<GraffitiHeadline
  v-if="h1sel === 0"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#fde68a', '#ea580c', '#7c2d12']"
  bevel-color="#fffbeb"
  :bevel-opacity="0.22"
  :bevel-blur-factor="0.2"
  sheen-color="#ffffff"
  :sheen-opacity="0.22"
  :shadows="[
    { dyRatio: 0.04, blurRatio: 0, opacity: 0.72, color: '#082f49' },
    { dyRatio: 0.11, blurRatio: 0.08, opacity: 0.42, color: 'primary' },
  ]"
/>



<GraffitiHeadline
  v-if="h1sel === 1"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#fef08a', 'secondary', '#9a3412']"
  bevel-color="#ffffff"
  :bevel-opacity="0.28"
  :bevel-blur-factor="0.15"
  sheen-color="#fef9c3"
  :sheen-opacity="0.18"
  :shadows="[
    { dxRatio: 0.015, dyRatio: 0.045, blurRatio: 0, opacity: 0.85, color: '#431407' },
    { dxRatio: 0.03, dyRatio: 0.09, blurRatio: 0, opacity: 0.55, color: 'primary' },
    { dyRatio: 0.14, blurRatio: 0.11, opacity: 0.28, color: '#0c4a6e' },
  ]"
/>


<!-- h1sel == 1: Cobre / Terracota con escalón de 2 sombras -->
<GraffitiHeadline
  v-if="h1sel === 2"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#fffbeb', '#f59e0b', 'secondary']"
  bevel-color="#ffffff"
  :bevel-opacity="0.2"
  :sheen-opacity="0.12"
  :shadows="[
    { dyRatio: 0.02, blurRatio: 0.16, opacity: 0.52, color: '#0c4a6e' },
    { dyRatio: 0.08, blurRatio: 0.05, opacity: 0.65, color: '#1e3a8a' },
  ]"
/>


<!-- h1sel == 1: Cobre / Terracota con escalón de 2 sombras -->
<GraffitiHeadline
  v-if="h1sel === 3"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['secondary', 'yellow', '#fff']"
  bevel-color="#ffffff"
  :bevel-opacity="0.2"
  :sheen-opacity="0.12"
  :shadows="[
     { dxRatio: -0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.5, color: '#633' },
    { dxRatio:  0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.5, color: '#633' },
    { dxRatio: -0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.5, color: '#633' },
    { dxRatio:  0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.5, color: '#633' },
    { dxRatio: 0,      dyRatio:  0.075, blurRatio: 0.08, opacity: 0.15, color: '#633' }
  ]"
/>

<!-- h1sel == 3: Grafiti 3 escalones (dorado vivo + extrusión escalonada) -->
<GraffitiHeadline
  v-if="h1sel === 4"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#fef08a', '#f59e0b', 'secondary']"
  bevel-color="#ffffff"
  :bevel-opacity="0.42"
  :sheen-opacity="0.3"
  :shadows="[
    { dyRatio: 0.035, blurRatio: 0, opacity: 0.55, color: 'secondary' },
    { dyRatio: 0.075, blurRatio: 0, opacity: 0.38, color: 'primary' },
    { dyRatio: 0.14, blurRatio: 0.1, opacity: 0.24, color: 'neutral' },
  ]"
/>





<GraffitiHeadline
  v-if="h1sel === 5"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#ffffff', '#f1f5f9', '#cbd5e1']"
  bevel-color="#ffffff"
  :bevel-opacity="0.35"
  :bevel-blur-factor="0.2"
  sheen-color="#ffffff"
  :sheen-opacity="0.3"
  :shadows="[
    { dxRatio: -0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio:  0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio: -0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio:  0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio: 0,      dyRatio:  0.075, blurRatio: 0.08, opacity: 0.35, color: '#082f49' },
  ]"
/>



<GraffitiHeadline
  v-if="h1sel === 6"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#ffffff', '#cbd5e1', '#64748b']"
  bevel-color="#ffffff"
  :bevel-opacity="0.5"
  :bevel-blur-factor="0.15"
  sheen-color="#e0f2fe"
  :sheen-opacity="0.38"
  :shadows="[
    { dyRatio: 0.03, blurRatio: 0, opacity: 0.9, color: 'primary' },
    { dyRatio: 0.06, blurRatio: 0, opacity: 0.65, color: '#0c4a6e' },
    { dyRatio: 0.12, blurRatio: 0.1, opacity: 0.32, color: '#082f49' },
  ]"
/>


<GraffitiHeadline
  v-if="h1sel === 7"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#ffffff', '#fff7ed', '#e2e8f0']"
  bevel-color="#ffffff"
  :bevel-opacity="0.3"
  sheen-opacity="0.22"
  :shadows="[
    { dxRatio: -0.012, dyRatio: -0.012, blurRatio: 0, opacity: 0.75, color: '#7c2d12' },
    { dxRatio:  0.012, dyRatio: -0.012, blurRatio: 0, opacity: 0.75, color: '#7c2d12' },
    { dxRatio: -0.012, dyRatio:  0.012, blurRatio: 0, opacity: 0.75, color: '#7c2d12' },
    { dxRatio:  0.012, dyRatio:  0.012, blurRatio: 0, opacity: 0.75, color: '#7c2d12' },
    { dxRatio: 0,      dyRatio:  0.065, blurRatio: 0.09, opacity: 0.4, color: 'primary' },
  ]"
/>



<GraffitiHeadline
  v-if="h1sel === 8"
  text="MUNDO ARMÓNICO"
  as="h1"
  :font-size="h1size"
  :gradient-stops="['#ffffff', '#e2e8f0', '#94a3b8']"
  bevel-color="#ffffff"
  :bevel-opacity="0.4"
  :bevel-blur-factor="0.25"
  sheen-color="#ffffff"
  :sheen-opacity="0.35"
  :shadows="[
    { dyRatio: 0.01, blurRatio: 0.14, opacity: 0.6, color: '#0c4a6e' },
    { dyRatio: 0.05, blurRatio: 0.04, opacity: 0.55, color: '#1e3a8a' },
  ]"
/>


<!-- h2sel == 0: Subtítulo sobrio en primary -->
<GraffitiHeadline
  v-if="h2sel === 0"
  text="TSEYOR"
  as="span"
  :font-size="h2size"
  max-width-class="max-w-3xl"
  :gradient-stops="['#bae6fd', 'primary', '#1d4ed8']"
  bevel-color="#f0f9ff"
  :bevel-opacity="0.25"
  :sheen-opacity="0.25"
  :shadows="[
    { dyRatio: 0.06, blurRatio: 0.08, opacity: 0.28, color: 'neutral' },
  ]"
/>


<GraffitiHeadline
  v-if="h2sel === 1"
  text="TSEYOR"
  as="span"
  :font-size="h2size"
  max-width-class="max-w-3xl"
  :gradient-stops="['#93c5fd', 'primary', '#172554']"
  bevel-color="#e0f2fe"
  :bevel-opacity="0.18"
  :sheen-opacity="0.15"
  :shadows="[
    { dyRatio: 0.04, blurRatio: 0, opacity: 0.55, color: '#082f49' },
    { dyRatio: 0.1, blurRatio: 0.1, opacity: 0.3, color: 'neutral' },
  ]"
/>

<!-- h2sel == 2: Acento violeta suave (accent) -->
<GraffitiHeadline
  v-if="h2sel === 2"
  text="TSEYOR"
  as="span"
  :font-size="h2size"
  max-width-class="max-w-3xl"
  :gradient-stops="['#ede9fe', 'accent', '#3b0764']"
  bevel-color="#faf5ff"
  :bevel-opacity="0.26"
  :sheen-opacity="0.2"
  :shadows="[
    { dyRatio: 0.07, blurRatio: 0.1, opacity: 0.26, color: 'primary' },
  ]"
/>

<!-- h2sel == 3: Dorado limpio de 1 sombra fina -->
<GraffitiHeadline
  v-if="h2sel === 3"
  text="TSEYOR"
  as="span"
  :font-size="h2size"
  max-width-class="max-w-3xl"
  :gradient-stops="['#fef9c3', 'warning', 'secondary']"
  bevel-color="#fffbeb"
  :bevel-opacity="0.22"
  :sheen-opacity="0.18"
  :shadows="[
    { dyRatio: 0.05, blurRatio: 0.04, opacity: 0.32, color: 'primary' },
  ]"
/>




<GraffitiHeadline
  v-if="h2sel === 4"
  text="TSEYOR"
  as="span"
  :font-size="h2size"
  max-width-class="max-w-3xl"
  :gradient-stops="['#2563eb', 'primary', '#0f295e']"
  bevel-color="#1d4ed8"
  :bevel-opacity="0.12"
  :bevel-blur-factor="0.1"
  sheen-color="#0c4a6e"
  :sheen-opacity="0"
  :shadows="[
    { dxRatio: -0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.92, color: '#fff' },
    { dxRatio:  0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.92, color: '#fff' },
    { dxRatio: -0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.92, color: '#fff' },
    { dxRatio:  0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.92, color: '#fff' },
    { dxRatio: 0,      dyRatio:  0.075, blurRatio: 0.08, opacity: 0.35, color: '#fff' },
  ]"
/>











            <p class="font-lora italic font-semibold leading-[1.15] my-4 text-[clamp(10px,1.4vw,24px)] text-[#0758a9]">
                Comunicación con los Guías Estelares,<br />
                autoconocimiento y Sociedades Armónicas.
            </p>
            <div class="flex flex-wrap justify-center gap-[22px]">
                <Link v-if="true||hayProximosEventos" href="/eventos" class="flex items-center justify-center gap-2 px-8 py-4 rounded-full bg-primary text-primary-content font-montserrat font-[700] text-xs uppercase tracking-widest hover:bg-primary/90 transition-all shadow-md transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 10h18" />
                        <path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" />
                    </svg>
                    Eventos
                </Link>
                <Link href="/biblioteca" class="flex items-center justify-center gap-2 px-6 py-4 rounded-full font-montserrat font-[700] text-xs uppercase tracking-widest transition-all" :class="1||hayProximosEventos ? 'bg-base-100 border border-base-300 hover:border-primary/40 text-base-content/80 hover:bg-base-200 shadow-sm' : 'bg-primary text-primary-content hover:bg-primary/90 shadow-md transform hover:-translate-y-0.5 active:translate-y-0'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 7v14" />
                        <path d="M3 18V5a2 2 0 0 1 2-2h2c2.2 0 4 .8 5 2 1-1.2 2.8-2 5-2h2a2 2 0 0 1 2 2v13h-4c-2.2 0-4 .8-5 2-1-1.2-2.8-2-5-2H3z" />
                    </svg>
                    Biblioteca
                </Link>
            </div>
        </div>
    </section>

    <!-- Social proof: stats -->
    <div id="hero-stats" class="bg-primary/5 border-y border-base-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-base-content/50">
                <span class="font-bold uppercase tracking-wider text-[11px] text-base-content/30">Comunidad</span>
                <span class="inline-flex items-center gap-1.5"><span class="font-black text-base-content font-display text-lg">+40</span> años de comunicación con los Guías</span>
                <span class="w-1 h-1 rounded-full bg-base-300"></span>
                <span class="inline-flex items-center gap-1.5"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.usuarios) }}</span> miembros</span>
                <span class="w-1 h-1 rounded-full bg-base-300"></span>
                <span class="inline-flex items-center gap-1.5"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.libros) }}</span> libros</span>
                <span class="w-1 h-1 rounded-full bg-base-300"></span>
                <span class="inline-flex items-center gap-1.5"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.comunicados) }}</span> comunicados</span>
                <span class="w-1 h-1 rounded-full bg-base-300"></span>
                <span class="inline-flex items-center gap-1.5"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.audios) }}</span> audios</span>
            </div>
        </div>
    </div>

    <!-- Guías Estelares -->
    <section id="guias-estelares" class="py-24 lg:py-32 bg-base-100 seccion-diferida">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="relative min-h-[300px] lg:min-h-[450px] rounded-2xl overflow-hidden bg-base-200 order-2 lg:order-1">
                    <Image src="/almacen/medios/paginas/todos-los-guias.jpg" alt="Guías Estelares"
                        src-width="1920" src-height="1348"
                        class="absolute inset-0 w-full h-full object-cover"
                        loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                </div>

                <div class="order-1 lg:order-2">
                    <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-6">
                        <Stars class="w-3.5 h-3.5" />
                        El mensaje desde las estrellas
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight leading-tight mb-6">
                        ¿Quiénes son los Guías Estelares?
                    </h2>
                    <p class="text-base-content/60 leading-relaxed mb-6">
                        Son seres de la <strong>Confederación de Mundos Habitados de la Galaxia</strong> que, desde hace más de 40 años, se comunican con nuestro canalizador <strong>Chac-Mool Puente</strong> a través de la <strong>telepatía externa</strong>. Su mensaje es claro: estamos en un momento de cambio y la humanidad está llamada a despertar.
                    </p>
                    <p class="text-base-content/60 leading-relaxed mb-8">
                        No pretenden que nadie les crea. Dan referencias para <strong>enseñarnos a aprender</strong>.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <Link href="/guias" class="btn btn-primary rounded-xl px-6 shadow-md text-xs font-bold uppercase tracking-wider">
                            Conocer a los Guías Estelares
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                        <Link href="/comunicados" class="btn rounded-xl bg-base-100 border border-base-300 hover:border-primary/40 text-base-content/80 text-xs font-bold uppercase tracking-wider px-6">
                            Leer sus comunicados
                        </Link>
                    </div>
                    <div class="mt-12 text-center">
                        <a href="#filosofia" @click.prevent="scrollSeccion('filosofia')" class="inline-flex items-center gap-1.5 text-xs text-base-content/50 hover:text-primary transition-colors uppercase tracking-widest font-bold">
                            Sigue explorando
                            <ChevronDown class="w-3.5 h-3.5" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filosofía -->
    <section id="filosofia" class="py-24 bg-base-100 seccion-diferida">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14 flex flex-col items-center">
                <div class="inline-block px-3 py-1 mb-4 text-xs font-bold tracking-widest uppercase bg-primary/10 text-primary rounded-full border border-primary/20 font-display">
                    FILOSOFÍA
                </div>
                <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight">
                    Las enseñanzas que nos transmiten
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <Link v-for="pagina in paginasFilosofia" :key="pagina.ruta" :href="pagina.ruta"
                    class="group relative block rounded-3xl overflow-hidden aspect-[4/3] sm:aspect-[4/5] bg-base-200 shadow-sm hover:shadow-xl hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-all duration-300">
                    <img :src="pagina.imagen+'?w=700'" :alt="pagina.titulo" class="absolute inset-0 w-full h-full object-cover group-hover:scale-[1.06] transition-transform duration-500 ease-out" loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 flex items-end justify-between gap-3">
                        <h4 class="font-display font-bold text-white text-lg leading-snug text-shadow-sm">{{ pagina.titulo }}</h4>
                        <span aria-hidden="true" class="shrink-0 w-9 h-9 rounded-full bg-white/15 border border-white/30 backdrop-blur-sm text-white flex items-center justify-center transition-all duration-300 group-hover:bg-primary group-hover:border-primary group-hover:translate-x-0.5">
                            <ArrowRight class="w-4 h-4" />
                        </span>
                    </div>
                </Link>
            </div>

            <div class="text-center mt-10">
                <Link href="/filosofia" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary text-primary-content font-bold text-xs uppercase tracking-widest hover:bg-primary/80 transition-all shadow-sm">
                    Ver nuestra filosofía
                    <ArrowRight class="w-4 h-4" />
                </Link>
            </div>
        </div>
    </section>

    <!-- Biblioteca -->
    <section class="py-24 lg:py-32 bg-base-100 seccion-diferida">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="relative min-h-[300px] lg:min-h-[400px] rounded-2xl overflow-hidden bg-base-200 order-2 lg:order-1 lens-frame cursor-zoom-in"
                    :class="{ 'lens-zoom': lensZoom }"
                    @mousemove="lensMove" @mouseleave="lensLeave">
                    <Image src="/almacen/medios/portada/Biblioteca_Tseyor_2027.jpg" alt="Biblioteca Tseyor"
                        src-width="1152" src-height="864" :sharpen="7" :quality="90" :request-scale="1.8"
                        class="absolute inset-0 w-full h-full object-cover lens-img lens-layer"
                        loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    <div class="lens-layer absolute inset-0">
                        <svg class="w-full h-full" viewBox="0 0 1000 750" preserveAspectRatio="xMidYMid slice"
                            role="img" aria-label="Mapa interactivo de la Biblioteca Tseyor">
                            <a v-for="h in mapaBiblioteca" :key="h.title" :href="h.href" :title="h.title"
                                @click.prevent="irA(h.href)">
                                <polygon class="hotspot" :points="h.points" />
                            </a>
                        </svg>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-6">
                        <BookOpen class="w-3.5 h-3.5" />
                        Descarga libre
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight leading-tight mb-6">
                        Biblioteca Tseyor
                    </h2>
                    <p class="text-base-content/60 leading-relaxed mb-8">
                        Cientos de libros en versión digital, audios de meditaciones, vídeos, psicografías y comunicados de los Guías Estelares. Todo de descarga libre y gratuita, sin registro ni condiciones.
                    </p>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <Link href="/libros" class="flex items-center gap-3 p-4 rounded-xl bg-base-200/50 hover:bg-primary/5 border border-base-200 hover:border-primary/20 transition-all group">
                            <span class="text-2xl font-display font-black text-primary">{{ formatearNumero(stats.libros) }}</span>
                            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider leading-tight">Libros<br/>digitales</span>
                        </Link>
                        <Link href="/audios" class="flex items-center gap-3 p-4 rounded-xl bg-base-200/50 hover:bg-primary/5 border border-base-200 hover:border-primary/20 transition-all group">
                            <span class="text-2xl font-display font-black text-primary">{{ formatearNumero(stats.audios) }}</span>
                            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider leading-tight">Audios<br/>disponibles</span>
                        </Link>
                        <Link href="/comunicados" class="flex items-center gap-3 p-4 rounded-xl bg-base-200/50 hover:bg-primary/5 border border-base-200 hover:border-primary/20 transition-all group">
                            <span class="text-2xl font-display font-black text-primary">{{ formatearNumero(stats.comunicados) }}</span>
                            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider leading-tight">Comunicados<br/>de los Guías</span>
                        </Link>
                        <Link href="/videos" class="flex items-center gap-3 p-4 rounded-xl bg-base-200/50 hover:bg-primary/5 border border-base-200 hover:border-primary/20 transition-all group">
                            <span class="text-2xl font-display font-black text-primary">{{ formatearNumero(stats.videos) || '0' }}</span>
                            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider leading-tight">Vídeos<br/>disponibles</span>
                        </Link>
                    </div>

                    <Link href="/biblioteca" class="inline-flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider hover:text-base-content transition-colors">
                        Ver la biblioteca completa
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <!-- Comunidad -->
    <section class="py-24 lg:py-32 bg-primary/5 seccion-diferida">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-12 items-center">
                <div class="lg:col-span-2">
                    <div class="inline-flex items-center gap-2 bg-secondary/10 text-secondary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-6">
                        <Users class="w-3.5 h-3.5" />
                        Comunidad
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight leading-tight mb-6">
                        Un camino que se recorre acompañado
                    </h2>
                    <p class="text-base-content/60 leading-relaxed mb-8">
                        En Tseyor no caminas solo. Somos personas tuteladas por los Guías Estelares que comparten lo aprendido y crecen juntas. Cada cual desde su singularidad, hacia un mismo horizonte.
                    </p>

                    <div class="flex items-center gap-2 mb-8">
                        <div class="flex -space-x-2.5 overflow-hidden">
                            <img v-for="img in usuariosImagenes.slice(0, 6)" :key="img" :src="img+'?w=80'" alt=""
                                class="inline-block h-9 w-9 rounded-full ring-2 ring-white object-cover" loading="lazy" />
                        </div>
                        <span class="text-sm font-bold text-primary">{{stats.usuarios}}+ miembros</span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <Link href="/quienes-somos" class="btn rounded-xl bg-base-100 border border-base-300 hover:border-primary/40 text-base-content/80 text-xs font-bold uppercase tracking-wider px-6 shadow-sm">
                            Conoce quiénes somos
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <div v-if="entradasRecientes?.length" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <Link v-for="(entrada, i) in entradasRecientes.slice(0, 6)" :key="entrada.slug" :href="entrada.ruta"
                            class="relative aspect-square rounded-xl overflow-hidden group bg-base-200"
                            :class="i === 0 ? 'row-span-2 col-span-2' : ''">
                            <img :src="entrada.imagen+'?w=720'" :alt="entrada.titulo"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                                <span class="text-white text-xs font-bold leading-tight">{{ entrada.titulo }}</span>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Medita ahora -->
    <section class="relative bg-base-200 overflow-hidden min-h-[660px] lg:min-h-[740px] flex flex-col seccion-diferida">
        <div class="absolute inset-0">
            <Image src="/almacen/medios/portada/mujer_meditando.jpg" alt=""
                src-width="2172" src-height="724"
                :quality="50"
                class="w-full h-full object-cover"
                style="object-position: 25% center" loading="lazy" />
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-black/20"></div>
        </div>

        <div class="relative flex-1 flex flex-col justify-center px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
            <div class="max-w-lg ml-auto">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/10">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs font-bold tracking-wider uppercase text-white/70">Meditación diaria</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-display font-black text-white tracking-tight leading-tight mb-4">
                        Conecta con tu universo interior
                    </h2>
                    <p class="text-white/60 text-sm leading-relaxed mb-6">
                        Meditaciones y reflexiones de nuestros Guías Estelares para el autoconocimiento y la expansión de la consciencia.
                    </p>

                    <button @click="toggleMeditacion" class="w-full flex items-center justify-center gap-3 px-5 py-3.5 rounded-xl bg-white text-black font-bold text-xs uppercase tracking-wider shadow-md hover:bg-neutral-100 transition-all cursor-pointer">
                        <svg v-if="esMeditacionActiva && player.state === 'playing'" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                        <svg v-else class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                        <template v-if="esMeditacionActiva && player.state === 'playing'">Escuchando</template>
                        <template v-else>Escuchar meditación diaria</template>
                    </button>

                    <Transition name="waveform">
                        <div v-if="esMeditacionActiva" class="mt-4 bg-base-200/20 rounded-xl p-5 border border-white/10">
                            <div class="flex items-end gap-[3px] h-8 mb-3">
                                <span v-for="i in 24" :key="i"
                                    class="w-[3px] rounded-full transition-all duration-150"
                                    :class="player.state === 'playing' ? 'bg-white/60 animate-waveform' : 'bg-white/10'"
                                    :style="player.state === 'playing' ? { animationDelay: `${i * 0.08}s`, height: `${Math.random() * 100}%` } : { height: '30%' }">
                                </span>
                            </div>

                            <div class="overflow-hidden relative" style="mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%); -webkit-mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);">
                                <p class="text-sm font-semibold text-white whitespace-nowrap animate-marquee">
                                    <span>{{ meditacionActual?.titulo }}</span>
                                    <span class="inline-block mx-8 opacity-0">|</span>
                                    <span>{{ meditacionActual?.titulo }}</span>
                                </p>
                            </div>

                            <div class="mt-1.5 flex items-center gap-3">
                                <div @click="seekBar" class="flex-1 h-2 -my-0.5 flex items-center cursor-pointer group">
                                    <div class="w-full h-1 rounded-full bg-white/20 overflow-hidden group-hover:h-1.5 transition-all">
                                        <div class="h-full rounded-full bg-white" :style="{ width: player.duration > 0 ? `${(player.currentTime / player.duration) * 100}%` : '0%' }"></div>
                                    </div>
                                </div>
                                <span class="text-xs font-mono text-white/40 tabular-nums shrink-0">{{ tiempoActual }} / {{ duracionTotal }}</span>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </div>

        <div class="relative px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full pb-8 lg:pb-10 flex flex-wrap gap-2">
            <Link href="/meditaciones" class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/10 rounded-xl text-white text-xs font-bold uppercase tracking-wider transition-all">
                Más meditaciones
            </Link>
            <Link href="/radio" class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/10 rounded-xl text-white text-xs font-bold uppercase tracking-wider transition-all">
                Radio TSEYOR 24h
            </Link>
        </div>
    </section>

    <!-- Por dónde empezar -->
    <section class="py-16 lg:py-20 bg-base-200/40 border-y border-base-200 seccion-diferida">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-4">
                    <Compass class="w-3.5 h-3.5" />
                    Dos caminos
                </div>
                <h2 class="text-2xl sm:text-3xl font-display font-black text-base-content tracking-tight">
                    Por dónde empezar
                </h2>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <Link href="/cursos" class="group rounded-3xl border-2 border-primary bg-primary/5 p-6 hover:bg-primary/10 transition-all flex flex-col">
                    <span class="inline-block self-start px-2.5 py-1 mb-3 text-[11px] font-bold tracking-widest uppercase bg-primary text-primary-content rounded-full">
                        Recomendado
                    </span>
                    <h3 class="font-display font-black text-base-content text-xl mb-2">Curso Holístico</h3>
                    <p class="text-base-content/60 text-sm leading-relaxed flex-1">
                        Gratuito y tutelado: la filosofía, las herramientas de trabajo interior y el camino para integrarte en la comunidad.
                    </p>
                    <span class="mt-5 inline-flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider group-hover:gap-3 transition-all">
                        Conocer el curso
                        <ArrowRight class="w-4 h-4" />
                    </span>
                </Link>

                <Link href="/biblioteca" class="group rounded-3xl border border-base-300 bg-base-100 p-6 hover:border-primary/40 hover:shadow-md transition-all flex flex-col">
                    <span class="inline-block self-start px-2.5 py-1 mb-3 text-[11px] font-bold tracking-widest uppercase bg-base-200 text-base-content/60 rounded-full">
                        A tu ritmo
                    </span>
                    <h3 class="font-display font-black text-base-content text-xl mb-2">Biblioteca Tseyor</h3>
                    <p class="text-base-content/60 text-sm leading-relaxed flex-1">
                        Descarga libre: libros, audios y comunicados. Investiga por tu cuenta antes de decidir.
                    </p>
                    <span class="mt-5 inline-flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider group-hover:gap-3 transition-all">
                        Explorar contenidos
                        <ArrowRight class="w-4 h-4" />
                    </span>
                </Link>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-24 lg:py-32 bg-primary/5 seccion-diferida">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <div class="inline-flex items-center gap-2 bg-secondary/10 text-secondary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-6">
                    <HelpCircle class="w-3.5 h-3.5" />
                    Preguntas frecuentes
                </div>
                <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight leading-tight">
                    Respuestas a tus dudas
                </h2>
            </div>

            <div class="space-y-3">
                <details class="group rounded-xl bg-base-100 border border-base-200 [&_summary::-webkit-details-marker]:hidden hover:border-primary/20 transition-colors">
                    <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer select-none font-display font-bold text-base-content text-sm">
                        ¿Cómo se comunican los Guías Estelares con ustedes?
                        <ChevronDown class="w-4 h-4 text-base-content/30 shrink-0 transition-transform group-open:rotate-180" />
                    </summary>
                    <p class="mx-5 pb-5 text-sm text-base-content/60 leading-relaxed border-t border-base-100 pt-4">
                        A través de nuestro <Referencia r="canalizador">canalizador</Referencia> <Referencia r="Chac-Mool Puente">Chac-Mool Puente</Referencia> mediante la <Referencia r="telepatía externa">telepatía externa</Referencia>. Este proceso lleva décadas documentándose y está disponible públicamente en la web. No hay trance ni pérdida de consciencia — es una comunicación lúcida y verificable.
                    </p>
                </details>
                <details class="group rounded-xl bg-base-100 border border-base-200 [&_summary::-webkit-details-marker]:hidden hover:border-primary/20 transition-colors">
                    <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer select-none font-display font-bold text-base-content text-sm">
                        ¿De verdad existe contacto extraterrestre?
                        <ChevronDown class="w-4 h-4 text-base-content/30 shrink-0 transition-transform group-open:rotate-180" />
                    </summary>
                    <p class="mx-5 pb-5 text-sm text-base-content/60 leading-relaxed border-t border-base-100 pt-4">
                        Es una pregunta legítima. No te pedimos que creas, sino que <strong>revises la evidencia</strong>: comunicados públicos, cientos de libros, psicografías y testimonios de personas que han vivido este proceso. Cada cual llega a sus propias conclusiones.
                    </p>
                </details>
                <details class="group rounded-xl bg-base-100 border border-base-200 [&_summary::-webkit-details-marker]:hidden hover:border-primary/20 transition-colors">
                    <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer select-none font-display font-bold text-base-content text-sm">
                        ¿Es Tseyor una religión?
                        <ChevronDown class="w-4 h-4 text-base-content/30 shrink-0 transition-transform group-open:rotate-180" />
                    </summary>
                    <p class="mx-5 pb-5 text-sm text-base-content/60 leading-relaxed border-t border-base-100 pt-4">
                        No. No hay dogmas, ni credo que suscribir, ni líder al que obedecer: puedes ser ateo, agnóstico, espiritual o religioso. Respetamos todas las religiones porque la verdad no es propiedad de nadie: está en lo más profundo de cada uno. En Tseyor llamamos <em>religare</em> a ese encuentro con nuestra naturaleza espiritual, cuántica y divina.
                    </p>
                </details>
                <details class="group rounded-xl bg-base-100 border border-base-200 [&_summary::-webkit-details-marker]:hidden hover:border-primary/20 transition-colors">
                    <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer select-none font-display font-bold text-base-content text-sm">
                        ¿Hay que pagar algo? ¿Hay compromiso?
                        <ChevronDown class="w-4 h-4 text-base-content/30 shrink-0 transition-transform group-open:rotate-180" />
                    </summary>
                    <p class="mx-5 pb-5 text-sm text-base-content/60 leading-relaxed border-t border-base-100 pt-4">
                        No tenemos ánimo de lucro. Consultar los contenidos en línea —libros y audios en versión digital— y hacer el curso es gratuito: sin suscripciones, pagos ocultos ni permanencia. En los eventos presenciales se comparten los gastos de alojamiento y manutención, y quienes quieren ser socios de la asociación colaboran con una cuota voluntaria.
                    </p>
                </details>
                <details class="group rounded-xl bg-base-100 border border-base-200 [&_summary::-webkit-details-marker]:hidden hover:border-primary/20 transition-colors">
                    <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer select-none font-display font-bold text-base-content text-sm">
                        ¿Cómo puedo empezar?
                        <ChevronDown class="w-4 h-4 text-base-content/30 shrink-0 transition-transform group-open:rotate-180" />
                    </summary>
                    <p class="mx-5 pb-5 text-sm text-base-content/60 leading-relaxed border-t border-base-100 pt-4">
                        La opción recomendada es el <Link href="/cursos" class="text-primary hover:underline">curso holístico</Link>: es gratuito, tutelado y te da el contexto completo. También puedes explorar la <Link href="/biblioteca" class="text-primary hover:underline">biblioteca</Link> o escuchar las <Link href="/audios" class="text-primary hover:underline">meditaciones</Link>.
                    </p>
                </details>
            </div>

            <div class="text-center mt-10">
                <Link href="/preguntas-frecuentes" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:text-base-content transition-colors uppercase tracking-wider">
                    Ver todas las preguntas
                    <ArrowRight class="w-4 h-4" />
                </Link>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-24 bg-base-100 seccion-diferida">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-6">
                <Mail class="w-3.5 h-3.5" />
                Boletín
            </div>
            <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight leading-tight mb-4">
                Lo nuevo, en tu correo
            </h2>
            <p class="text-base-content/60 text-sm max-w-xl mx-auto mb-8 leading-relaxed">
                Recibe los nuevos comunicados, los libros en PDF y la programación de nuestros próximos encuentros.
            </p>
            <Suscribe class="mx-auto"/>
        </div>
    </section>

    <!-- CTA final -->
    <section class="relative py-24 lg:py-32 overflow-hidden seccion-diferida">
        <div class="absolute inset-0">
            <Image src="/almacen/medios/portada/final.jpg" alt=""
                :quality="50"
                :debug="true"
                src-width="1916" src-height="821"
                class="w-full h-full object-cover" loading="lazy" />
            <div class="absolute inset-0 bg-gradient-to-br from-primary-fill/90 via-primary-fill/85 to-primary-fill/80"></div>
        </div>
        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-display font-black text-white tracking-tight leading-tight mb-6">
                «No nos creáis,<br/>
                <span class="text-white/80">comprobadlo.»</span>
            </h2>
            <p class="text-white/70 text-sm sm:text-base leading-relaxed max-w-xl mx-auto mb-10">
                Lo importante es la experimentación personal. Ahora puedes iniciar tu viaje de exploración: el curso gratuito es el mejor paso.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <Link href="/cursos" class="btn rounded-xl bg-white text-black border-0 hover:bg-neutral-100 px-8 font-bold text-xs uppercase tracking-wider shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                    Conocer el curso
                    <ArrowRight class="w-4 h-4" />
                </Link>
                <Link href="/comunicados" class="btn rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs uppercase tracking-wider transition-all backdrop-blur-sm">
                    Leer comunicados
                </Link>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'
import Suscribe from "@/Components/Suscribe.vue"
import usePlayer from '@/Stores/player.js'
import { getSrcUrl } from '@/composables/srcutils.js'

import {
  ArrowRight,
  BookOpen,
  ChevronDown,
  Compass,
  HelpCircle,
  Mail,
  Users,
  Stars,
} from 'lucide-vue-next'

const player = usePlayer()

const scrollSeccion = (id) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}



const h1sel = ref(3)
const h2sel = ref(4)
const h1size = ref(64)
const h2size = ref(86)

const lensZoom = ref(false)
let lensRect = null

const lensMove = (e) => {
    const el = e.currentTarget
    if (!lensRect) lensRect = el.getBoundingClientRect()
    const px = Math.max(0, Math.min(1, (e.clientX - lensRect.left) / lensRect.width))
    const py = Math.max(0, Math.min(1, (e.clientY - lensRect.top) / lensRect.height))
    el.style.setProperty('--lens-px', px.toFixed(4))
    el.style.setProperty('--lens-py', py.toFixed(4))
    lensZoom.value = true
}

const lensLeave = () => {
    lensZoom.value = false
    lensRect = null
}

const irA = (url) => router.visit(url)

const mapaBiblioteca = [
    { href: '/filosofia', title: 'Cuadro de las montañas', points: '116,13 263,31 263,198 116,208' },
    { href: '/biblioteca', title: 'Biblioteca tseyor.org', points: '282,25 616,36 616,222 285,230' },
    { href: '/quienes-somos', title: 'Tseyor: Unidad, Armonía, Sabiduría, Amor, Servicio', points: '767,0 854,0 850,240 767,245' },
    { href: '/audios', title: 'Audios y meditaciones', points: '384,264 416,214 483,197 553,205 591,246 588,303 552,324 470,315 415,317 400,294' },
    { href: '/libros/cafe-trascendental', title: 'Un café con Tseyor', points: '877,374 960,374 962,395 991,397 985,461 954,469 945,485 883,485' },
    { href: '/libros/atlantes-en-un-parentesis', title: 'Atlantes en un paréntesis', points: '18,266 56,257 98,274 99,482 54,491 25,472' },
    { href: '/libros/autodescubrimiento', title: 'Autodescubrimiento', points: '65,256 105,252 140,272 142,480 99,485 98,274' },
    { href: '/libros/adn-y-cromosomas', title: 'ADN y Consciencia', points: '113,252 156,250 189,270 190,475 142,480 140,272' },
    { href: '/libros/el-hermanamiento', title: 'El hermanamiento', points: '163,250 201,247 233,267 234,471 190,475 189,270' },
    { href: '/libros/las-sociedades-armonicas', title: 'Las sociedades armónicas', points: '208,247 245,245 276,265 277,467 234,471 233,267' },
    { href: '/libros/dar-dar-dar', title: 'DAR, DAR, DAR', points: '251,245 287,244 316,262 316,464 277,467 276,265' },
    { href: '/libros/orbes-o-xendras-vehiculos-interdimensionales', title: 'Orbes o Xendras: Vehículos interdimensionales', points: '343,292 595,297 596,343 375,351 344,328' },
    { href: '/libros/el-amor-la-clave-hermetica-de-la-transmutacion', title: 'El Amor. La clave hermética de la transmutación', points: '344,329 375,351 596,343 596,383 376,393 345,367' },
    { href: '/libros/particulas-filosoficas-desde-las-estrellas-nos-dicen', title: '777 Partículas filosóficas: Desde las estrellas nos dicen...', points: '345,368 376,393 596,383 595,421 376,434 345,405' },
    { href: '/libros/los-cuentos-de-tseyor', title: 'Cuentos de Tseyor', points: '345,406 376,434 595,421 595,453 376,467 346,436' },
    { href: '/libros/pulsar-sanador-de-tseyor', title: 'Pulsar Sanador de Tseyor', points: '617,323 803,328 831,355 831,389 617,382' },
    { href: '/libros/la-alimentacion-y-las-semillas-de-alto-rendimiento', title: 'La alimentación y las semillas de alto rendimiento', points: '617,382 831,389 831,422 617,414' },
    { href: '/libros/la-regeneracion-de-cuerpos-y-mentes', title: 'La Regeneración de Cuerpos y Mentes', points: '617,414 831,422 831,452 617,443' },
    { href: '/libros/los-muulasterios-de-tseyor', title: 'Los Muulasterios de Tseyor', points: '617,443 831,452 831,477 617,467' },
    { href: '/libros/aium-om', title: 'Aium Om. Un Gran maestro cósmico', points: '16,506 203,489 285,652 283,671 75,709 16,527' },
    { href: '/libros/viajes-en-el-tiempo', title: 'Viajes en el tiempo. Desatomización y teletransportación', points: '234,487 407,474 484,631 483,650 303,689 234,507' },
    { href: '/libros/unidad-en-la-diversidad', title: 'Unidad en la diversidad', points: '428,479 576,469 662,634 660,656 494,674 428,499' },
    { href: '/libros/cosas-de-nuestro-corazon-poesia-y-prosa-de-todos-nosotros', title: 'Cosas de nuestro corazón. Poesía y prosa de todos nosotros', points: '604,482 762,474 845,638 844,656 677,679 604,503' },
    { href: '/libros/el-rescate-adimensional-como-se-realiza-y-sus-relaciones', title: 'El rescate adimensional', points: '790,491 941,484 1000,602 1000,664 865,680 790,512' },
]

const props = defineProps({
    hayProximosEventos: Boolean,
    stats: {
        type: Object,
        default: () => ({}),
    },
    paginasFilosofia: {
        type: Array,
        default: () => [],
    },
    entradasRecientes: {
        type: Array,
        default: () => [],
    },
    usuariosImagenes: {
        type: Array,
        default: () => [],
    },
    meditaciones: {
        type: Array,
        default: () => [],
    },
})

function formatearNumero(n) {
    if (n == null) return '0'
    return n.toLocaleString('es-ES')
}

const meditacionActual = computed(() => props.meditaciones[0] || null)
const meditacionUrl = computed(() => meditacionActual.value ? getSrcUrl(meditacionActual.value.audio) : null)

const esMeditacionActiva = computed(() => {
    if (!player.music || !meditacionUrl.value) return false
    return player.music.src === meditacionUrl.value
})

function toggleMeditacion() {
    if (!meditacionActual.value || !meditacionUrl.value) return
    if (esMeditacionActiva.value) {
        player.playPause()
    } else {
        player.play(meditacionUrl.value, meditacionActual.value.titulo)
    }
}

function seekBar(e) {
    if (!player.duration || player.duration <= 0) return
    const rect = e.currentTarget.getBoundingClientRect()
    const ratio = (e.clientX - rect.left) / rect.width
    player.seek(ratio * player.duration)
}

function formatoDuracion(segundos) {
    if (!segundos || !isFinite(segundos)) return '0:00'
    const m = Math.floor(segundos / 60)
    const s = Math.floor(segundos % 60)
    return `${m}:${s.toString().padStart(2, '0')}`
}

const tiempoActual = computed(() => formatoDuracion(player.currentTime))
const duracionTotal = computed(() => formatoDuracion(player.duration))


// [Pendiente de investigación — no borrar] Descarga adaptativa por pantalla en onMounted:
// const urlFondoHero = () =>
//     '/almacen/medios/portada/portada_2027_small.jpeg?w=' + Math.min(Math.round(screen.width * 1.2), 1600)
// URL constante: debe coincidir exactamente con el <link rel="preload"> del blade
// (solo en Portada). Al ser constante, el fondo se pinta DESDE EL SSR (estilo en
// el HTML inicial): el retardo de render del LCP (antes ~620ms en el desglose
// de Lighthouse) baja a ~0 y la descarga arranca con el HTML.
const urlFondoHero = () =>
    '/almacen/medios/portada/portada_2027_small.jpeg?w=1600'

const fondoA = ref(urlFondoHero())

const estiloFondo = (url) =>
    url ? { background: 'url(' + url + ') center center', 'background-size': 'cover' } : {}


</script>

<style scoped>
@keyframes waveform {
  0%, 100% { transform: scaleY(0.4); opacity: 0.4; }
  50% { transform: scaleY(1); opacity: 1; }
}

@keyframes marquee {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}

.animate-waveform {
  animation: waveform 0.8s ease-in-out infinite alternate;
}

.animate-marquee {
  animation: marquee 15s linear infinite;
}

.waveform-enter-active {
  transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}
.waveform-leave-active {
  transition: all 0.3s ease-in;
}
.waveform-enter-from {
  opacity: 0;
  transform: translateY(-16px);
}
.waveform-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

.lens-frame {
    --lens-s: 0;
    --lens-px: 0.5;
    --lens-py: 0.5;
    --lens-zoom: 1.8;
    transition: --lens-s 0.55s cubic-bezier(0.22, 1, 0.36, 1),
        --lens-px 0.15s ease-out,
        --lens-py 0.15s ease-out;
}

.lens-frame.lens-zoom {
    --lens-s: 1;
}

.lens-frame :deep(.lens-layer) {
    scale: calc(1 + var(--lens-s) * (var(--lens-zoom) - 1));
    translate: calc((0.5 - var(--lens-px)) * (var(--lens-zoom) - 1) * var(--lens-s) * 100%)
        calc((0.5 - var(--lens-py)) * (var(--lens-zoom) - 1) * var(--lens-s) * 100%);
}

.lens-frame :deep(.lens-img) {
    transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.hotspot {
    fill: rgba(255, 255, 255, 0);
    stroke: rgba(255, 255, 255, 0);
    stroke-width: 2;
    transition: all 0.25s ease;
    cursor: pointer;
}

.hotspot:hover {
    fill: rgba(56, 189, 248, 0.22);
    stroke: rgba(255, 255, 255, 0.85);
    filter: drop-shadow(0 0 6px rgba(56, 189, 248, 0.6));
}

@media (prefers-reduced-motion: reduce) {
    .lens-frame {
        transition: none;
    }
}
</style>

<style>
@property --lens-s {
    syntax: '<number>';
    inherits: true;
    initial-value: 0;
}
</style>
