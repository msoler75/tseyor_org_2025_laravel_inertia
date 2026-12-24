<template>
    <!-- Hero -->
    <section id="hero" class="relative overflow-hidden w-full lg:aspect-[3242/1216] min-h-[555px] lg:min-h-[640px] xl:min-h-[777px]">
        <div class="absolute inset-0 bg-[position:center_65%] lg:bg-center" :style="estiloFondo(fondoA)"></div>
        <div class="absolute top right p-4 flex flex-col gap-2 hidden">
            <div class="flex gap-1">
            <span class="btn" @click="h1sel=(h1sel+1)%8">H1({{ h1sel }})</span>
            <span class="btn" @click="h1size+=1">+</span> <span>{{ h1size }}</span> <span class="btn" @click="h1size-=1">-</span>
            </div>
                <div class="flex gap-1">
            <span class="btn" @click="h2sel=(h2sel+1)%8">H2({{ h2sel }})</span>
           <span class="btn" @click="h2size+=1">+</span>  <span>{{ h2size }}</span> <span class="btn" @click="h2size-=1">-</span>
            </div>
        </div>
        <div class="absolute left-0 top-0 right-0 px-4 pt-[40px] xs:pt-[67px] max-w-[440px] md:max-w-[500px] lg:max-w-[600px] xl:max-w-[700px] mx-auto sm:pt-[60px] lg:pt-[70px] xl:pt-[99px] flex flex-col items-center text-center">
            <!--
                <h1 class="font-montserrat font-extrabold leading-[1.05] whitespace-nowrap mb-2

                text-[clamp(32px,4.3vw,88px)]
                bg-linear-to-b from-yellow-500 to-secondary bg-clip-text text-transparent
                "
                ">
                MUNDO ARMÓNICO
            </h1>
            -->


<!-- Variante A (0): Cobre / Solar base (tu referencia equilibrada) -->
<GraffitiHeadline
  v-if="h1sel === 0"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="475"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['orange', 'yellow', '#fff']"
  bevel-color="#ffffff"
  :bevel-opacity="0.25"
  :bevel-blur-factor="0.6"
  :sheen-opacity="0.22"
  :shadows="[
    { dxRatio: -0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.55, color: '#633' },
    { dxRatio:  0.014, dyRatio: -0.014, blurRatio: 0, opacity: 0.55, color: '#633' },
    { dxRatio: -0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.55, color: '#633' },
    { dxRatio:  0.014, dyRatio:  0.014, blurRatio: 0, opacity: 0.55, color: '#633' },
    { dxRatio: 0,      dyRatio:  0.075, blurRatio: 0.08, opacity: 0.2, color: '#633' },
  ]"
/>

<!-- Variante B (1): Oro del logo + filo marino limpio -->
<GraffitiHeadline
  v-if="h1sel === 1"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#fef9c3', '#facc15', 'secondary']"
  bevel-color="#fffbeb"
  :bevel-opacity="0.38"
  :bevel-blur-factor="0.18"
  sheen-color="#ffffff"
  :sheen-opacity="0.26"
  :shadows="[
    { dxRatio: -0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio:  0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio: -0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio:  0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.85, color: '#0c4a6e' },
    { dxRatio: 0,      dyRatio:  0.08,  blurRatio: 0.09, opacity: 0.3, color: '#082f49' },
  ]"
/>

<!-- Variante C (2): Extrusión 3D escalonada (sin halo de 4 lados, más grafiti) -->
<GraffitiHeadline
  v-if="h1sel === 2"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.14"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#fff7ed', '#f59e0b', '#b45309']"
  bevel-color="#ffffff"
  :bevel-opacity="0.45"
  :bevel-blur-factor="0.12"
  :sheen-opacity="0.22"
  :shadows="[
    { dxRatio: 0.012, dyRatio: 0.035, blurRatio: 0, opacity: 0.85, color: '#7c2d12' },
    { dxRatio: 0.026, dyRatio: 0.075, blurRatio: 0, opacity: 0.55, color: 'primary' },
    { dxRatio: 0,     dyRatio: 0.13,  blurRatio: 0.11, opacity: 0.25, color: '#0c4a6e' },
  ]"
/>

<!-- Variante D (3): Bisel metálico marcado + brillo superior vivo -->
<GraffitiHeadline
  v-if="h1sel === 3"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#fef08a', 'warning', '#9a3412']"
  bevel-color="#ffffff"
  :bevel-opacity="0.55"
  :bevel-ratio="0.02"
  :bevel-blur-factor="0.35"
  sheen-color="#fef9c3"
  :sheen-opacity="0.36"
  :shadows="[
    { dxRatio: -0.012, dyRatio: -0.012, blurRatio: 0, opacity: 0.7, color: '#431407' },
    { dxRatio:  0.012, dyRatio: -0.012, blurRatio: 0, opacity: 0.7, color: '#431407' },
    { dxRatio: -0.012, dyRatio:  0.012, blurRatio: 0, opacity: 0.7, color: '#431407' },
    { dxRatio:  0.012, dyRatio:  0.012, blurRatio: 0, opacity: 0.7, color: '#431407' },
  ]"
/>

<!-- Variante E (4): Halo atmosférico suave (casi sin borde duro) -->
<GraffitiHeadline
  v-if="h1sel === 4"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#fffbeb', '#eab308', 'secondary']"
  bevel-color="#ffffff"
  :bevel-opacity="0.25"
  :bevel-blur-factor="0.6"
  :sheen-opacity="0.18"
  :shadows="[
    { dyRatio: 0.02, blurRatio: 0.14, opacity: 0.55, color: '#0c4a6e' },
    { dyRatio: 0.07, blurRatio: 0.04, opacity: 0.45, color: '#633' },
  ]"
/>

<!-- Variante F (5): Cobre editorial (más oscuro abajo para cortar el sol) -->
<GraffitiHeadline
  v-if="h1sel === 5"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#fde68a', '#d97706', '#7c2d12']"
  bevel-color="#ffedd5"
  :bevel-opacity="0.3"
  :bevel-blur-factor="0.22"
  :sheen-opacity="0.12"
  :shadows="[
    { dxRatio: -0.015, dyRatio: -0.015, blurRatio: 0, opacity: 0.8, color: '#1e3a8a' },
    { dxRatio:  0.015, dyRatio: -0.015, blurRatio: 0, opacity: 0.8, color: '#1e3a8a' },
    { dxRatio: -0.015, dyRatio:  0.015, blurRatio: 0, opacity: 0.8, color: '#1e3a8a' },
    { dxRatio:  0.015, dyRatio:  0.015, blurRatio: 0, opacity: 0.8, color: '#1e3a8a' },
    { dxRatio: 0,      dyRatio:  0.09,  blurRatio: 0.1, opacity: 0.32, color: '#082f49' },
  ]"
/>

<!-- Variante G (6): Doble contorno (borde cálido fino + sombra azul) -->
<GraffitiHeadline
  v-if="h1sel === 6"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#fef9c3', '#f59e0b', 'secondary']"
  bevel-color="#ffffff"
  :bevel-opacity="0.34"
  :sheen-opacity="0.2"
  :shadows="[
    { dxRatio: -0.011, dyRatio: -0.011, blurRatio: 0, opacity: 0.85, color: '#7c2d12' },
    { dxRatio:  0.011, dyRatio: -0.011, blurRatio: 0, opacity: 0.85, color: '#7c2d12' },
    { dxRatio: -0.011, dyRatio:  0.011, blurRatio: 0, opacity: 0.85, color: '#7c2d12' },
    { dxRatio:  0.011, dyRatio:  0.011, blurRatio: 0, opacity: 0.85, color: '#7c2d12' },
    { dxRatio: 0,      dyRatio:  0.06,  blurRatio: 0, opacity: 0.6, color: 'primary' },
    { dxRatio: 0,      dyRatio:  0.12,  blurRatio: 0.09, opacity: 0.28, color: '#0c4a6e' },
  ]"
/>

<!-- Variante H (7): Plata luminosa con borde cobre (guiño a la alternativa clara) -->
<GraffitiHeadline
  v-if="h1sel === 7"
  text="MUNDO ARMÓNICO"
  as="h1"
  :mobile-lines="['MUNDO', 'ARMÓNICO']"
  :mobile-breakpoint="444"
  :line-height-ratio="1.12"
  font-class="text-[42px] lg:text-[64px]"
  :gradient-stops="['#ffffff', '#e2e8f0', '#cbd5e1']"
  bevel-color="#ffffff"
  :bevel-opacity="0.4"
  :sheen-opacity="0.25"
  :shadows="[
    { dxRatio: -0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.8, color: '#7c2d12' },
    { dxRatio:  0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.8, color: '#7c2d12' },
    { dxRatio: -0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.8, color: '#7c2d12' },
    { dxRatio:  0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.8, color: '#7c2d12' },
    { dxRatio: 0,      dyRatio:  0.075, blurRatio: 0.08, opacity: 0.35, color: 'primary' },
  ]"
/>


<!-- Variante A (0): Azul logo + halo blanco (tu referencia actual, corregida) -->
<GraffitiHeadline
  v-if="h2sel === 0"
  text="TSEYOR"
  class="-translate-y-[10px]"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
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

<!-- Variante B (1): Zafiro profundo + contorno marino limpio -->
<GraffitiHeadline
  v-if="h2sel === 1"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['#3b82f6', 'primary', '#0c4a6e']"
  bevel-color="#93c5fd"
  :bevel-opacity="0.18"
  :sheen-opacity="0"
  :shadows="[
    { dxRatio: -0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.9, color: '#082f49' },
    { dxRatio:  0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.9, color: '#082f49' },
    { dxRatio: -0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.9, color: '#082f49' },
    { dxRatio:  0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.9, color: '#082f49' },
    { dxRatio: 0,      dyRatio:  0.08,  blurRatio: 0.09, opacity: 0.32, color: '#082f49' },
  ]"
/>

<!-- Variante C (2): Escalón 3D dorado/marino -->
<GraffitiHeadline
  v-if="h2sel === 2"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['#1d4ed8', 'primary', '#172554']"
  bevel-color="#bfdbfe"
  :bevel-opacity="0.22"
  :sheen-opacity="0.08"
  :shadows="[
    { dxRatio: 0.012, dyRatio: 0.035, blurRatio: 0, opacity: 0.85, color: '#facc15' },
    { dxRatio: 0.025, dyRatio: 0.075, blurRatio: 0, opacity: 0.7, color: '#082f49' },
    { dxRatio: 0,     dyRatio: 0.12,  blurRatio: 0.1, opacity: 0.28, color: '#0c4a6e' },
  ]"
/>

<!-- Variante D (3): Bisel cristalino + reflejo sutil superior -->
<GraffitiHeadline
  v-if="h2sel === 3"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['#2563eb', '#1e40af', '#0f172a']"
  bevel-color="#e0f2fe"
  :bevel-opacity="0.32"
  :bevel-blur-factor="0.25"
  sheen-color="#93c5fd"
  :sheen-opacity="0.16"
  :shadows="[
    { dxRatio: -0.012, dyRatio: -0.012, blurRatio: 0, opacity: 0.85, color: '#fff' },
    { dxRatio:  0.012, dyRatio: -0.012, blurRatio: 0, opacity: 0.85, color: '#fff' },
    { dxRatio: -0.012, dyRatio:  0.012, blurRatio: 0, opacity: 0.85, color: '#fff' },
    { dxRatio:  0.012, dyRatio:  0.012, blurRatio: 0, opacity: 0.85, color: '#fff' },
  ]"
/>

<!-- Variante E (4): Glow atmosférico (sin borde duro) -->
<GraffitiHeadline
  v-if="h2sel === 4"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['#3b82f6', 'primary', '#1e3a8a']"
  bevel-color="#dbeafe"
  :bevel-opacity="0.2"
  :bevel-blur-factor="0.5"
  :sheen-opacity="0"
  :shadows="[
    { dyRatio: 0.02, blurRatio: 0.14, opacity: 0.65, color: '#ffffff' },
    { dyRatio: 0.07, blurRatio: 0.05, opacity: 0.45, color: '#0c4a6e' },
  ]"
/>

<!-- Variante F (5): Cobalto con contorno cobre (para combinar con Variante H de H1) -->
<GraffitiHeadline
  v-if="h2sel === 5"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['#1d4ed8', 'primary', '#0f295e']"
  bevel-color="#93c5fd"
  :bevel-opacity="0.16"
  :sheen-opacity="0"
  :shadows="[
    { dxRatio: -0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.82, color: '#7c2d12' },
    { dxRatio:  0.013, dyRatio: -0.013, blurRatio: 0, opacity: 0.82, color: '#7c2d12' },
    { dxRatio: -0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.82, color: '#7c2d12' },
    { dxRatio:  0.013, dyRatio:  0.013, blurRatio: 0, opacity: 0.82, color: '#7c2d12' },
    { dxRatio: 0,      dyRatio:  0.08,  blurRatio: 0.09, opacity: 0.3, color: '#082f49' },
  ]"
/>

<!-- Variante G (6): Azul nocturno triple escalón -->
<GraffitiHeadline
  v-if="h2sel === 6"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['primary', '#1e40af', '#082f49']"
  bevel-color="#60a5fa"
  :bevel-opacity="0.24"
  :sheen-opacity="0"
  :shadows="[
    { dxRatio: 0, dyRatio: 0.03, blurRatio: 0, opacity: 0.9, color: '#fff' },
    { dxRatio: 0, dyRatio: 0.07, blurRatio: 0, opacity: 0.55, color: '#0c4a6e' },
    { dxRatio: 0, dyRatio: 0.13, blurRatio: 0.1, opacity: 0.3, color: '#082f49' },
  ]"
/>

<!-- Variante H (7): Azul limpio ultra-nítido (borde fino oscuro) -->
<GraffitiHeadline
  v-if="h2sel === 7"
  text="TSEYOR"
  as="span"
  font-class="text-[48px] sm:text-[56px] md:text-[64px] lg:text-[72px] xl:text-[86px]"
  max-width-class="max-w-3xl"
  :gradient-stops="['#2563eb', 'primary', '#172554']"
  bevel-color="#bfdbfe"
  :bevel-opacity="0.14"
  :bevel-blur-factor="0.1"
  :sheen-opacity="0"
  :shadows="[
    { dxRatio: -0.01, dyRatio: -0.01, blurRatio: 0, opacity: 0.95, color: '#0c4a6e' },
    { dxRatio:  0.01, dyRatio: -0.01, blurRatio: 0, opacity: 0.95, color: '#0c4a6e' },
    { dxRatio: -0.01, dyRatio:  0.01, blurRatio: 0, opacity: 0.95, color: '#0c4a6e' },
    { dxRatio:  0.01, dyRatio:  0.01, blurRatio: 0, opacity: 0.95, color: '#0c4a6e' },
    { dxRatio: 0,     dyRatio:  0.07, blurRatio: 0.08, opacity: 0.32, color: '#ffffff' },
  ]"
/>





            <p class="font-lora italic font-semibold leading-[1.15] my-4 text-[clamp(16px,1.4vw,24px)] text-[#0758a9] hyphens-none xs:break-normal">
                Comunicación con los Guías Este&shy;lares,<br class="hidden sm:inline"/>
                auto&shy;conocimiento y Socie&shy;dades Armónicas.
            </p>
            <div class="flex flex-wrap justify-center gap-3 md:gap-5">
                <Link v-if="true||hayProximosEventos" href="/eventos"
                    class="xs:w-40 lg:w-auto flex items-center justify-center gap-2 px-2 xs:px-3 xl:px-8 py-2 xs:py-2 xl:py-4 rounded-full bg-primary text-primary-content font-montserrat font-[700] text-[11px] xs:text-xs uppercase tracking-widest hover:bg-primary/90 transition-all shadow-md transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 10h18" />
                        <path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" />
                    </svg>
                    Eventos
                </Link>
                <Link href="/biblioteca"
                    class="xs:w-40 lg:w-auto flex items-center justify-center gap-2 px-2 xs:px-3 xl:px-8 py-1 xs:py-2 xl:py-4 rounded-full font-montserrat font-[700] text-[11px] xs:text-xs uppercase tracking-widest transition-all" :class="1||hayProximosEventos ? 'bg-base-100 border border-base-300 hover:border-primary/40 text-base-content/80 hover:bg-base-200 shadow-sm' : 'bg-primary text-primary-content hover:bg-primary/90 shadow-md transform hover:-translate-y-0.5 active:translate-y-0'">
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
            <div class="flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-base-content/50
            grid grid-cols-2 sm:flex">
                <div class="hidden lg:inline-flex font-bold uppercase tracking-wider text-[14px] text-base-content/30 text-center">Comunidad</div>
                <div class="inline-flex items-center gap-1.5 justify-center"><span class="font-black text-base-content font-display text-lg">+40</span> años de contacto<span class="hidden lg:inline"> con los Guías</span></div>
                <div class="hidden md:inline-flex items-center gap-1.5 justify-center"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.usuarios) }}</span> miembros</div>
                <div class="inline-flex items-center gap-1.5 justify-center"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.libros) }}</span> libros</div>
                <div class="inline-flex items-center gap-1.5 justify-center"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.comunicados) }}</span> comunicados</div>
                <div class="inline-flex items-center gap-1.5 justify-center"><span class="font-black text-base-content font-display text-lg">{{ formatearNumero(stats.audios) }}</span> audios</div>
            </div>
        </div>
    </div>

    <!-- Guías Estelares -->
    <section id="guias-estelares" class="py-24 lg:py-32 bg-base-100 seccion-diferida">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <MapaInteractivo
                    src="/almacen/medios/portada/guias_2027_preview.jpg?w=1200"
                    alt="Guías Estelares"
                    :mapa="mapaGuias"
                    :img-w="1920" :img-h="1348"
                    :view-w="1000" :view-h="702"
                    svg-label="Mapa interactivo de los Guías Estelares"
                    entry-label="Explorar el mapa de los Guías Estelares"
                    :lens="true"
                    height-class="min-h-[300px] md:min-h-[450px]"
                    frame-class="order-2 lg:order-1"
                />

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
                        Nos dan referencias para <strong>enseñarnos a aprender</strong> por nosotros mismos, sin dogmas.
                    </p>

                    <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                        <Link href="/guias" class="btn btn-primary rounded-xl px-6 shadow-md text-xs font-bold uppercase tracking-wider">
                            Conocer a los Guías Estelares
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                        <Link href="/comunicados" class="btn rounded-xl bg-base-100 border border-base-300 hover:border-primary/40 text-base-content/80 text-xs font-bold uppercase tracking-wider px-6">
                            Leer sus comunicados
                        </Link>
                    </div>
                    <div class="hidden lg:block mt-12 text-center">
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
                <!-- Mapa interactivo de la biblioteca (componente compartido
                     MapaInteractivo; los polígonos viven en mapaBiblioteca). -->
                <MapaInteractivo
                    src="/almacen/medios/portada/Biblioteca_Tseyor_2027.jpg?w=1200"
                    alt="Biblioteca Tseyor"
                    :mapa="mapaBiblioteca"
                    :img-w="1152" :img-h="864"
                    :view-w="1000" :view-h="750"
                    :sharpen="7" :quality="90" :request-scale="1.8"
                    svg-label="Mapa interactivo de la Biblioteca Tseyor"
                    entry-label="Explorar el mapa de la biblioteca"
                    :lens="true"
                    frame-class="order-2 lg:order-1"
                />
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
            <div class="w-full lg:max-w-lg ml-auto">
                <div ref="meditacionPanel" class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/10">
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
                                <p class="text-sm font-semibold text-white whitespace-nowrap animate-marquee max-w-[90vw]">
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
import { computed, ref, watch, onMounted, onBeforeUnmount } from 'vue'
import Suscribe from "@/Components/Suscribe.vue"
import MapaInteractivo from "@/Components/MapaInteractivo.vue"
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



const h1sel = ref(0)
const h2sel = ref(0)
const h1size = ref(64)
const h2size = ref(86)


const mapaBiblioteca = [
    { href: '/filosofia', title: 'Cuadro de las montañas', points: '136,18 247,25 250,139 141,134' },
    { href: '/biblioteca', title: 'Biblioteca tseyor.org', points: '281,29 615,50 611,224 285,230' },
    { href: '/biblioteca', title: 'Biblioteca tseyor.org', points: '718,228 930,240 920,368 704,348' },
    { href: '/quienes-somos', title: 'Tseyor: Unidad, Armonía, Sabiduría, Amor, Servicio', points: '771,5 852,12 850,182 768,181' },
    { href: '/audios', title: 'Audios y meditaciones', points: '389,241~384,255,399,208 439,214~435,214,466,201 499,203 591,247~572,209,592,258 583,285~589,271,574,300 536,295~546,289,527,300 512,307~527,301,500,309 489,305 470,294~475,299,462,284 462,280 444,297~457,292,434,300 424,297 406,291 393,279~397,287,387,271' },
    { href: '/libros/cafe-trascendental', title: 'Un café con Tseyor', points: '879,387~879,408,883,377 964,392~947,374,964,397 963,401~963,397,1000,390 958,463~1000,469,958,471 955,475~957,473,948,489 876,467~886,491,876,437' },
    { href: '/libros/atlantes-en-un-parentesis', title: 'Atlantes en un paréntesis', points: '19,258 56,257 94,274 98,486 49,492 26,457' },
    { href: '/libros/autodescubrimiento', title: 'Autodescubrimiento', points: '65,256 104,256 140,272 140,483 102,487 98,274' },
    { href: '/libros/adn-y-cromosomas', title: 'ADN y Consciencia', points: '117,255 151,254 189,270 188,479 143,483 140,272' },
    { href: '/libros/el-hermanamiento', title: 'El hermanamiento', points: '165,254 199,251 229,267 231,475 194,479 189,270' },
    { href: '/libros/las-sociedades-armonicas', title: 'Las sociedades armónicas', points: '214,253 246,251 276,265 277,473 235,477 233,267' },
    { href: '/libros/dar-dar-dar', title: 'DAR, DAR, DAR', points: '256,253 281,253 315,265 315,469 281,473 276,265' },
    { href: '/libros/orbes-o-xendras-vehiculos-interdimensionales', title: 'Orbes o Xendras: Vehículos interdimensionales', points: '345,291 557,285 595,306 596,343 376,352 344,328' },
    { href: '/libros/el-amor-la-clave-hermetica-de-la-transmutacion', title: 'El Amor. La clave hermética de la transmutación', points: '344,329 375,351 596,343 596,383 376,393 345,367' },
    { href: '/libros/particulas-filosoficas-desde-las-estrellas-nos-dicen', title: '777 Partículas filosóficas: Desde las estrellas nos dicen...', points: '345,366 377,392 595,382 595,418 377,430 345,398' },
    { href: '/libros/los-cuentos-de-tseyor', title: 'Cuentos de Tseyor', points: '345,401 378,429 595,420 595,453 376,466 346,428' },
    { href: '/libros/pulsar-sanador-de-tseyor', title: 'Pulsar Sanador de Tseyor', points: '627,324 824,330 832,360 831,389 615,380 616,350' },
    { href: '/libros/la-alimentacion-y-las-semillas-de-alto-rendimiento', title: 'La alimentación y las semillas de alto rendimiento', points: '615,380 831,389 829,419 615,410' },
    { href: '/libros/la-regeneracion-de-cuerpos-y-mentes', title: 'La Regeneración de Cuerpos y Mentes', points: '615,411 831,420 828,448 615,439' },
    { href: '/libros/los-muulasterios-de-tseyor', title: 'Los Muulasterios de Tseyor', points: '614,438 829,448 829,475 614,464' },
    { href: '/libros/aium-om', title: 'Aium Om. Un Gran maestro cósmico', points: '18,509 203,489 285,652 283,671 75,709 16,527' },
    { href: '/libros/viajes-en-el-tiempo', title: 'Viajes en el tiempo. Desatomización y teletransportación', points: '238,492 399,476 484,646 480,666 303,687 235,511' },
    { href: '/libros/unidad-en-la-diversidad', title: 'Unidad en la diversidad', points: '429,484 575,472 658,639 656,656 495,672 426,501' },
    { href: '/libros/cosas-de-nuestro-corazon-poesia-y-prosa-de-todos-nosotros', title: 'Cosas de nuestro corazón. Poesía y prosa de todos nosotros', points: '605,484 762,474 850,643 845,664 677,679 602,502' },
    { href: '/libros/el-rescate-adimensional-como-se-realiza-y-sus-relaciones', title: 'El rescate adimensional', points: '792,492 939,488 1000,587 1000,664 865,680 790,508' },
]

/* Guías Estelares (sección "¿Quiénes son los Guías Estelares?", Portada):
   el mismo mapa interactivo que la biblioteca, con su propia imagen
   (guias_2027_preview.jpg, viewBox 1000x702) y su propio mapa de
   polígonos. Se dibuja con public/herramienta-mapa.html (preset
   "Guías Estelares") y se pega aquí. Vacío hasta tener áreas dibujadas. */
const mapaGuias = [
    { href: '/guias/aium-om', title: 'Aium Om', points: '6,8 144,9 145,233 6,233' },
    { href: '/guias/aumnor', title: 'Aumnor', points: '154,9 291,10 291,232 154,233' },
    { href: '/guias/shilcars', title: 'Shilcars', points: '299,9 437,10 437,233 300,233' },
    { href: '/guias/sili-nur', title: 'Sili-Nur', points: '446,10 576,9 576,233 445,232' },
    { href: '/guias/melinus', title: 'Melinus', points: '585,9 721,10 721,234 583,233' },
    { href: '/guias/melcor', title: 'Melcor', points: '730,9 853,10 853,231 729,232' },
    { href: '/guias/noiwanak', title: 'Noiwanak', points: '861,9 991,9 992,231 861,231' },
    { href: '/guias/los-peques-del-espacio', title: 'Peques del espacio', points: '7,240 145,240 144,471 7,470' },
    { href: '/guias/eanur-om', title: 'Eanur Om', points: '153,240 290,241 290,471 153,471' },
    { href: '/guias/mo-y-rhaum', title: 'Mo', points: '300,241 437,240 439,472 298,471' },
    { href: '/guias/mo-y-rhaum', title: 'Rhaum', points: '445,241 575,240 576,471 446,471' },
    { href: '/guias/eanur-om', title: 'Eanur Om', points: '583,240 721,240 722,471 584,471' },
    { href: '/guias/icotrem', title: 'Icotrem', points: '730,240 853,240 853,471 730,470' },
    { href: '/guias/ostracita', title: 'Ostracita', points: '863,240 992,241 992,470 862,470' },
    { href: '/guias/los-peques-del-espacio', title: 'Peques del espacio', points: '7,479 145,479 144,695 6,694' },
    { href: '/guias/jalied', title: 'Jalied', points: '153,479 291,479 290,694 153,694' },
    { href: '/guias/olion', title: 'Olión', points: '299,478 437,479 437,694 299,695' },
    { href: '/guias/orsil', title: 'Orsil', points: '446,478 576,479 576,694 445,695' },
    { href: '/guias/exael', title: 'Exael', points: '585,478 722,479 722,694 584,694' },
    { href: '/guias/orjain', title: 'Orjaín', points: '730,479 853,479 853,694 731,694' },
    { href: '/guias/rasbek', title: 'Rasbek', points: '862,479 991,480 991,694 861,693' },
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

// Oculta el reproductor global mientras el panel de la meditación diaria
// (con sus propios controles) está visible en pantalla; lo muestra al alejarse.
const meditacionPanel = ref(null)
const meditacionPanelVisible = ref(false)
let meditacionObserver = null

function actualizarReproductorGlobal() {
    player.globalPlayerHidden = meditacionPanelVisible.value && esMeditacionActiva.value
}

watch([meditacionPanelVisible, esMeditacionActiva], actualizarReproductorGlobal)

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
    '/almacen/medios/portada/portada_2027.jpeg?w=1920'

const fondoA = ref(urlFondoHero())


const estiloFondo = (url) =>
  url
    ? {
        backgroundImage: `url(${url})`,
        backgroundRepeat: 'no-repeat',
        backgroundSize: 'cover',
      }
    : {}

onMounted(() => {
    fondoA.value = urlFondoHero()

    if ('IntersectionObserver' in window && meditacionPanel.value) {
        meditacionObserver = new IntersectionObserver((entries) => {
            meditacionPanelVisible.value = entries[0]?.isIntersecting ?? false
            actualizarReproductorGlobal()
        })
        meditacionObserver.observe(meditacionPanel.value)
    }
})

onBeforeUnmount(() => {
    meditacionObserver?.disconnect()
    meditacionObserver = null
    player.globalPlayerHidden = false
})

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

</style>
