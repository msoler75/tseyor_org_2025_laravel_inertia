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
                <div class="relative min-h-[300px] md:min-h-[450px] rounded-2xl overflow-hidden bg-base-200 hidden md:block order-1">
                    <Image src="/almacen/medios/portada/guias_2027_preview.jpg" alt="Guías Estelares"
                        src-width="1920" src-height="1348"
                        class="absolute inset-0 w-full h-full object-cover"
                        loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                </div>

                <div class="order-2">
                    <div class="inline-flex items-center gap-2 bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full mb-6">
                        <Stars class="w-3.5 h-3.5" />
                        El mensaje desde las estrellas
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-display font-black text-base-content tracking-tight leading-tight mb-6">
                        ¿Quiénes son los Guías Estelares?
                    </h2>
                    <Image src="/almacen/medios/paginas/todos-los-guias.jpg" alt="Guías Estelares"
                        src-width="1920" src-height="1348"
                        class="md:hidden w-full h-full object-cover"
                        loading="lazy" />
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
                <!-- Teleport: en modo interactivo el frame pasa a position:fixed.
                     Como la sección tiene seccion-diferida (content-visibility →
                     contain:paint), la sección actuaría de bloque contenedor del
                     fixed y el "pantalla completa" se anclaría a la caja (colapsada)
                     de la sección en vez del viewport. Al abrir, sacamos el frame
                     del árbol contenido y lo fijamos al body. -->
                <Teleport to="body" :disabled="!mpOpen">
                <div ref="frameEl" class="relative min-h-[300px] lg:min-h-[400px] rounded-2xl overflow-hidden bg-base-200 order-2 lg:order-1 lens-frame cursor-zoom-in"
                    :class="{ 'lens-zoom': lensZoom, 'mp-open': mpOpen, 'mp-enabled': mpEnabled, 'mp-anim': mpAnim }"
                    @mousemove="lensMove" @mouseleave="lensLeave"
                    @pointerdown="mpPointerDown" @pointermove="mpPointerMove"
                    @pointerup="mpPointerUp" @pointercancel="mpPointerCancel"
                    @lostpointercapture="mpPointerCancel"
                    @click.capture="mpClickCapture" @contextmenu="mpCtx">
                    <Image src="/almacen/medios/portada/Biblioteca_Tseyor_2027.jpg" alt="Biblioteca Tseyor"
                        src-width="1152" src-height="864" :sharpen="7" :quality="90" :request-scale="1.8"
                        class="absolute inset-0 w-full h-full lens-img lens-layer"
                        :class="mpOpen ? 'object-contain' : 'object-cover'"
                        loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    <div class="lens-layer absolute inset-0">
                        <svg class="w-full h-full" viewBox="0 0 1000 750"
                            :preserveAspectRatio="mpOpen ? 'xMidYMid meet' : 'xMidYMid slice'"
                            role="img" aria-label="Mapa interactivo de la Biblioteca Tseyor">
                            <a v-for="(h, i) in mapaBiblioteca" :key="i" :href="h.href" :title="h.title"
                                @click.prevent="irA(h.href)">
                                <polygon class="hotspot" :class="{ 'hotspot-center': mpOpen && mpHint && mpCenterIdx.includes(i), 'hotspot-selected': mpOpen && mpSelected && mpSelected.i === i }" :points="h.points" />
                            </a>
                        </svg>
                    </div>

                    <!-- Botón de entrada al modo interactivo (solo táctiles) -->
                    <button v-if="mpEnabled && !mpOpen" type="button" data-mp-ui @click="mpEnter"
                        class="mp-btn mp-entry bg-primary text-primary-content shadow-lg border border-white/25"
                        aria-label="Explorar el mapa de la biblioteca" title="Explorar la biblioteca">
                        <Maximize2 class="w-5 h-5" />
                    </button>

                    <!-- UI del modo interactivo (imagen a pantalla completa) -->
                    <div v-if="mpOpen" class="mp-ui" data-mp-ui>
                        <div v-if="mpHint" class="mp-hint">Desliza para explorar · toca un elemento para seleccionarlo · doble toque para ajustar</div>
                        <div v-if="mpCenterTitle && !mpSelected && mpHint" class="mp-caption" aria-live="polite">{{ mpCenterTitle }}</div>
                        <button type="button" class="mp-btn mp-close bg-black/60 text-white border border-white/30" data-mp-ui
                            aria-label="Cerrar vista interactiva" @click="mpClose">
                            <X class="w-4 h-4" />
                            <span>Cerrar</span>
                        </button>
                        <div v-if="mpSelected" class="mp-bar" data-mp-ui>
                            <span class="mp-bar-title">{{ mpSelected.title }}</span>
                            <button type="button" class="mp-bar-btn bg-primary text-primary-content" data-mp-ui
                                @click="mpGoSelected">
                                Abrir enlace
                                <ArrowRight class="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
                </Teleport>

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
  Maximize2,
  Users,
  Stars,
  X,
} from 'lucide-vue-next'

const player = usePlayer()

const scrollSeccion = (id) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}



const h1sel = ref(0)
const h2sel = ref(0)
const h1size = ref(64)
const h2size = ref(86)

const lensZoom = ref(false)
let lensRect = null

const lensMove = (e) => {
    if (mpOpen.value) return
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
    { href: '/filosofia', title: 'Cuadro de las montañas', points: '136,18 247,25 250,139 141,134' },
    { href: '/biblioteca', title: 'Biblioteca tseyor.org', points: '281,29 615,50 611,224 285,230' },
    { href: '/biblioteca', title: 'Biblioteca tseyor.org', points: '718,228 930,240 920,368 704,348' },
    { href: '/quienes-somos', title: 'Tseyor: Unidad, Armonía, Sabiduría, Amor, Servicio', points: '771,5 852,12 850,182 768,181' },
    { href: '/audios', title: 'Audios y meditaciones', points: '386,259 388,239 401,221 416,214 438,213 482,203 520,205 567,221 587,239 591,254 587,279 577,291 536,295 517,307 493,308 472,297 463,279 444,297 424,298 405,292 392,280' },
    { href: '/libros/cafe-trascendental', title: 'Un café con Tseyor', points: '880,383 921,377 961,386 984,406 984,453 945,484 897,483 876,470' },
    { href: '/libros/atlantes-en-un-parentesis', title: 'Atlantes en un paréntesis', points: '19,258 56,257 94,274 98,486 47,494 26,457' },
    { href: '/libros/autodescubrimiento', title: 'Autodescubrimiento', points: '65,256 104,256 140,272 140,483 102,487 98,274' },
    { href: '/libros/adn-y-cromosomas', title: 'ADN y Consciencia', points: '117,255 151,254 189,270 188,479 143,483 140,272' },
    { href: '/libros/el-hermanamiento', title: 'El hermanamiento', points: '165,254 199,251 229,267 231,475 194,479 189,270' },
    { href: '/libros/las-sociedades-armonicas', title: 'Las sociedades armónicas', points: '214,253 246,251 276,265 277,473 235,477 233,267' },
    { href: '/libros/dar-dar-dar', title: 'DAR, DAR, DAR', points: '256,253 281,253 315,265 315,469 281,473 276,265' },
    { href: '/libros/orbes-o-xendras-vehiculos-interdimensionales', title: 'Orbes o Xendras: Vehículos interdimensionales', points: '346,290 562,285 595,306 596,343 376,352 344,328' },
    { href: '/libros/el-amor-la-clave-hermetica-de-la-transmutacion', title: 'El Amor. La clave hermética de la transmutación', points: '344,329 375,351 596,343 596,383 376,393 345,367' },
    { href: '/libros/particulas-filosoficas-desde-las-estrellas-nos-dicen', title: '777 Partículas filosóficas: Desde las estrellas nos dicen...', points: '345,366 377,392 595,386 595,418 377,430 345,398' },
    { href: '/libros/los-cuentos-de-tseyor', title: 'Cuentos de Tseyor', points: '345,401 378,429 595,420 595,453 376,466 343,425' },
    { href: '/libros/pulsar-sanador-de-tseyor', title: 'Pulsar Sanador de Tseyor', points: '627,325 825,332 831,355 831,389 616,380 617,352' },
    { href: '/libros/la-alimentacion-y-las-semillas-de-alto-rendimiento', title: 'La alimentación y las semillas de alto rendimiento', points: '615,380 831,389 829,419 615,410' },
    { href: '/libros/la-regeneracion-de-cuerpos-y-mentes', title: 'La Regeneración de Cuerpos y Mentes', points: '615,411 831,420 828,448 615,439' },
    { href: '/libros/los-muulasterios-de-tseyor', title: 'Los Muulasterios de Tseyor', points: '614,438 829,448 829,475 614,464' },
    { href: '/libros/aium-om', title: 'Aium Om. Un Gran maestro cósmico', points: '16,506 203,489 285,652 283,671 75,709 16,527' },
    { href: '/libros/viajes-en-el-tiempo', title: 'Viajes en el tiempo. Desatomización y teletransportación', points: '237,492 396,477 484,646 480,666 303,689 234,507' },
    { href: '/libros/unidad-en-la-diversidad', title: 'Unidad en la diversidad', points: '430,483 575,472 658,639 660,656 494,674 426,501' },
    { href: '/libros/cosas-de-nuestro-corazon-poesia-y-prosa-de-todos-nosotros', title: 'Cosas de nuestro corazón. Poesía y prosa de todos nosotros', points: '604,482 762,474 850,643 845,664 677,679 604,503' },
    { href: '/libros/el-rescate-adimensional-como-se-realiza-y-sus-relaciones', title: 'El rescate adimensional', points: '790,491 941,484 1000,602 1000,664 865,680 790,512' },
];

/* ==========================================================================
   Móvil / táctil (mapaBiblioteca): modo interactivo a pantalla completa.
   - Inactivo por defecto: imagen normal, SIN zoom y con los hotspots
     "muertos" (no clicables). Un botón (Maximize2) o tocar la imagen entra
     al modo interactivo.
   - Modo interactivo: imagen a pantalla completa y COMPLETA (contain/meet,
     con letterbox) para que el pan llegue a todos los extremos, zoom suave x1.5,
     doble toque ajusta/quita zoom, el polígono más cercano al centro iluminado
     (solo en este modo) y ✕ arriba a la derecha para cerrar.
   - Tocar un elemento lo ILUMINA y muestra una barra inferior con su título y
     "Abrir enlace": navegar es un acto explícito, nunca un toque accidental.
   - La "invitación" (chip + pulsos de los polígonos centrales) solo se ve hasta
     la primera interacción; después solo brilla lo que el usuario elige.
   El transform se aplica con vars CSS sobre .lens-layer (scale + translate,
   origen centro): mantener centrada la fracción (cx, cy) del elemento.
   ========================================================================== */
const frameEl = ref(null)
const mpEnabled = ref(false) // dispositivo táctil (admite el modo interactivo)
const mpOpen = ref(false) // modo interactivo activo (imagen a pantalla completa)
const mpAnim = ref(false)
const mpCenterIdx = ref([])
const mpCenterTitle = ref('')
const mpHint = ref(true)
const mpSelected = ref(null) // { i, href, title }: elemento seleccionado en modo interactivo

const MP = {
    s: 1, cx: 0.5, cy: 0.5, // transform actual (s=1 => imagen normal, inactivo)
    tracking: false, pid: null,
    sx: 0, sy: 0, lx: 0, ly: 0,
    moved: false, t0: 0,
    lastTap: 0, ltx: 0, lty: 0,
    animTimer: 0,
    suppressClick: false,
}

const mpClampC = (v, s) => Math.max(0.5 / s, Math.min(1 - 0.5 / s, v))

function mpInit() {
    const q = window.matchMedia && window.matchMedia('(pointer: coarse)')
    const upd = () => {
        mpEnabled.value = !!(q && q.matches) || 'ontouchstart' in window
        if (!mpEnabled.value && mpOpen.value) mpClose()
    }
    if (q && q.addEventListener) q.addEventListener('change', upd)
    upd()
    // Red de seguridad: si se pierde un pointerup (p. ej. interrupción del SO),
    // no queda el estado "tracking" bloqueado.
    window.addEventListener('pointerup', () => { MP.tracking = false })
    window.addEventListener('pointercancel', () => { MP.tracking = false })
}

function mpEnter(hit) {
    if (!mpEnabled.value || mpOpen.value) return
    MP.s = 1.5
    MP.cx = 0.5
    MP.cy = 0.5
    mpHint.value = !hit // invitación (chip + pulsos centrales): solo si entra "en frío" con el botón
    mpSelected.value = hit || null // si el toque de entrada cayó sobre un elemento, queda preseleccionado
    mpOpen.value = true
    document.body.style.overflow = 'hidden'
    mpApply()
}

function mpClose() {
    if (!mpOpen.value) return
    mpOpen.value = false
    MP.s = 1
    MP.cx = 0.5
    MP.cy = 0.5
    mpCenterIdx.value = []
    mpCenterTitle.value = ''
    mpSelected.value = null
    document.body.style.overflow = ''
    const el = frameEl.value
    if (el) {
        el.style.removeProperty('--mp-s')
        el.style.removeProperty('--mp-cx')
        el.style.removeProperty('--mp-cy')
    }
}

function mpGoSelected() {
    if (mpSelected.value) irA(mpSelected.value.href)
}

function mpApply() {
    const el = frameEl.value
    if (!el) return
    el.style.setProperty('--mp-s', String(MP.s))
    el.style.setProperty('--mp-cx', MP.cx.toFixed(4))
    el.style.setProperty('--mp-cy', MP.cy.toFixed(4))
    mpScheduleCenter()
}

function mpAnimOn() {
    mpAnim.value = true
    clearTimeout(MP.animTimer)
    MP.animTimer = setTimeout(() => { mpAnim.value = false }, 480)
}

function mpToggleZoom() {
    if (MP.s === 1) {
        MP.s = 1.5
    } else {
        MP.s = 1
        MP.cx = 0.5
        MP.cy = 0.5
    }
    MP.cx = mpClampC(MP.cx, MP.s)
    MP.cy = mpClampC(MP.cy, MP.s)
    mpAnimOn()
    mpApply()
}

/* Recorte del SVG: embebido = cover/slice (como el <img>); en modo interactivo
   la imagen se ve COMPLETA (contain/meet) para que el pan alcance los extremos. */
function mpSlice() {
    const r = frameEl.value.getBoundingClientRect()
    const sc = mpOpen.value
        ? Math.min(r.width / 1000, r.height / 750)
        : Math.max(r.width / 1000, r.height / 750)
    return { r, sc, ox: (r.width - 1000 * sc) / 2, oy: (r.height - 750 * sc) / 2 }
}

/* Fracción del marco (0..1) -> coordenadas del viewBox (0 0 1000 750),
   deshaciendo el pan/zoom y el recorte del SVG. */
function mpFrameToVb(fx, fy) {
    const { r, sc, ox, oy } = mpSlice()
    const ex = MP.cx + (fx - 0.5) / MP.s
    const ey = MP.cy + (fy - 0.5) / MP.s
    return [(ex * r.width - ox) / sc, (ey * r.height - oy) / sc]
}

function mpPoly(h) {
    return h.points.trim().split(/\s+/).map((tok) => {
        const [x, y] = tok.split(',')
        return [Number(x), Number(y)]
    })
}

function mpPtInPoly(x, y, poly) {
    let inside = false
    for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
        const xi = poly[i][0], yi = poly[i][1]
        const xj = poly[j][0], yj = poly[j][1]
        if (yi > y !== yj > y && x < ((xj - xi) * (y - yi)) / (yj - yi) + xi) inside = !inside
    }
    return inside
}

function mpSegDist(px, py, ax, ay, bx, by) {
    const dx = bx - ax, dy = by - ay
    const l2 = dx * dx + dy * dy
    let t = l2 ? ((px - ax) * dx + (py - ay) * dy) / l2 : 0
    t = Math.max(0, Math.min(1, t))
    const qx = ax + t * dx, qy = ay + t * dy
    return Math.hypot(px - qx, py - qy)
}

function mpPolyDist(x, y, poly) {
    let d = Infinity
    for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
        d = Math.min(d, mpSegDist(x, y, poly[j][0], poly[j][1], poly[i][0], poly[i][1]))
    }
    return d
}

/* Hit-test tolerante (interior + margen de borde) para dedos gordos. */
function mpHitTest(fx, fy) {
    const [x, y] = mpFrameToVb(fx, fy)
    const { sc } = mpSlice()
    const tol = 20 / (sc * MP.s) // ~20 px de pantalla, en unidades viewBox
    let best = null, bestD = Infinity
    mapaBiblioteca.forEach((h, i) => {
        const poly = mpPoly(h)
        const d = mpPtInPoly(x, y, poly) ? 0 : mpPolyDist(x, y, poly)
        /* '<=' (no '<'): ante empate (polígonos solapados o bordes compartidos
           entre lomos adyacentes) gana el ÚLTIMO del array, es decir el pintado
           ENCIMA en el SVG (orden de documento = pila z). Así el tap elige
           siempre el polígono visualmente superior. Un interior (d=0) sigue
           ganando a cualquier proximidad de borde, sin importar el orden. */
        if (d <= bestD) { bestD = d; best = { href: h.href, title: h.title, i } }
    })
    return bestD <= tol ? best : null
}

/* Iluminar los polígonos más cercanos al centro del marco. */
let mpCenterRaf = 0
function mpScheduleCenter() {
    if (mpCenterRaf) return
    mpCenterRaf = requestAnimationFrame(() => {
        mpCenterRaf = 0
        const el = frameEl.value
        if (!el || !mpOpen.value) return
        const { r, sc, ox, oy } = mpSlice()
        const x = (MP.cx * r.width - ox) / sc
        const y = (MP.cy * r.height - oy) / sc
        const tol = 60 // unidades viewBox: zona "cerca del centro"
        const scored = mapaBiblioteca.map((h, i) => {
            const poly = mpPoly(h)
            return { i, h, d: mpPtInPoly(x, y, poly) ? 0 : mpPolyDist(x, y, poly) }
        }).sort((a, b) => a.d - b.d)
        // Solo el MÁS cercano al centro (uno, no varios): contiene el centro,
        // está dentro de la zona tolerante, o es el vecino más próximo.
        let lit = []
        if (scored.length && scored[0].d <= Math.max(tol, 170)) lit = [scored[0].i]
        mpCenterIdx.value = lit
        mpCenterTitle.value = lit.length ? scored[0].h.title : ''
    })
}

function mpPointerDown(e) {
    if (!mpEnabled.value || e.pointerType === 'mouse') return
    if (e.target.closest && e.target.closest('[data-mp-ui]')) return
    if (MP.tracking) return
    MP.tracking = true
    MP.pid = e.pointerId
    MP.sx = MP.lx = e.clientX
    MP.sy = MP.ly = e.clientY
    MP.moved = false
    MP.t0 = Date.now()
    MP.suppressClick = false
    if (mpOpen.value) {
        // Dentro del modo interactivo capturamos el gesto (touch-action: none)
        try { frameEl.value.setPointerCapture(e.pointerId) } catch (_) { /* sin captura sigue funcionando */ }
        mpAnim.value = false
    }
}

function mpPointerMove(e) {
    if (!MP.tracking || e.pointerId !== MP.pid) return
    const dx = e.clientX - MP.lx
    const dy = e.clientY - MP.ly
    MP.lx = e.clientX
    MP.ly = e.clientY
    if (!MP.moved && Math.hypot(e.clientX - MP.sx, e.clientY - MP.sy) > 8) {
        MP.moved = true
        mpHint.value = false // primer gesto: se retira la invitación (pulsos + chip + caption)
    }
    if (!MP.moved || !mpOpen.value) return // el pan solo existe dentro del modo interactivo
    const r = frameEl.value.getBoundingClientRect()
    if (r.width > 0) MP.cx = mpClampC(MP.cx - dx / r.width / MP.s, MP.s)
    if (r.height > 0) MP.cy = mpClampC(MP.cy - dy / r.height / MP.s, MP.s)
    mpApply()
}

function mpPointerUp(e) {
    if (!MP.tracking || (e.pointerId !== undefined && e.pointerId !== MP.pid)) return
    MP.tracking = false
    const dt = Date.now() - MP.t0
    const wasTap = !MP.moved && dt < 600
    if (!wasTap) {
        if (mpOpen.value) mpHint.value = false
        return
    }
    // Toque: lo gestionamos nosotros (luego se suprime el click sintético)
    MP.suppressClick = true
    const r = frameEl.value.getBoundingClientRect()
    const fx = (e.clientX - r.left) / r.width
    const fy = (e.clientY - r.top) / r.height
    const hit = mpHitTest(fx, fy)
    if (mpOpen.value) {
        mpHint.value = false // cualquier toque retira la invitación (pulsos + chip + caption)
        const now = Date.now()
        const dbl = now - MP.lastTap < 320 && Math.hypot(e.clientX - MP.ltx, e.clientY - MP.lty) < 48
        MP.lastTap = now
        MP.ltx = e.clientX
        MP.lty = e.clientY
        if (dbl) {
            MP.lastTap = 0
            mpToggleZoom()
            return
        }
        if (hit) {
            // Seleccionar (o cambiar): se ilumina y aparece la barra con "Abrir enlace"
            mpSelected.value = { i: hit.i, href: hit.href, title: hit.title }
        } else {
            mpSelected.value = null // tocar fuera deselecciona
        }
    } else {
        // Inactivo: NUNCA navega. Cualquier toque abre el modo interactivo;
        // si cayó sobre un elemento, queda preseleccionado (iluminado + barra)
        mpEnter(hit ? { i: hit.i, href: hit.href, title: hit.title } : null)
    }
}

function mpPointerCancel() {
    MP.tracking = false
}

function mpClickCapture(e) {
    // En modo interactivo los <a> hotspots nunca navegan directamente:
    // se seleccionan y se navega de forma explícita desde la barra.
    const onLink = mpOpen.value && e.target.closest && e.target.closest('a')
    if (!MP.suppressClick && !onLink) return
    MP.suppressClick = false
    e.preventDefault()
    e.stopPropagation()
}

function mpCtx(e) {
    if (mpEnabled.value) e.preventDefault()
}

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
    mpInit()
})

onBeforeUnmount(() => {
    document.body.style.overflow = ''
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

/* :hover solo en dispositivos con hover real (ratón): en táctiles el hover
   se queda "pegado" tras tocar y dejaría libros iluminados sin querer */
@media (hover: hover) {
    .hotspot:hover {
        fill: rgba(56, 189, 248, 0.22);
        stroke: rgba(255, 255, 255, 0.85);
        filter: drop-shadow(0 0 6px rgba(56, 189, 248, 0.6));
    }
}

/* --- Móvil/táctil: modo interactivo (imagen fija a pantalla completa) --- */
.lens-frame.mp-open {
    position: fixed;
    inset: 0;
    z-index: 90;
    min-height: 0;
    border-radius: 0;
    background: #0b0b10; /* letterbox del contain a pantalla completa */
    touch-action: none;
    user-select: none;
    -webkit-user-select: none;
    -webkit-touch-callout: none;
    -webkit-tap-highlight-color: transparent;
    cursor: default;
    animation: mp-in 0.22s ease;
}

@keyframes mp-in {
    from {
        opacity: 0.4;
        scale: 0.985;
    }
}

/* Transform del modo interactivo (sobrescribe al lens de escritorio gracias
   a la mayor especificidad). translate en % del propio elemento; origen = centro. */
.lens-frame.mp-open :deep(.lens-layer) {
    scale: var(--mp-s, 1);
    translate: calc((0.5 - var(--mp-cx)) * var(--mp-s) * 100%)
        calc((0.5 - var(--mp-cy)) * var(--mp-s) * 100%);
    will-change: transform;
}

.lens-frame.mp-open.mp-anim :deep(.lens-layer) {
    transition: scale 0.4s cubic-bezier(0.22, 1, 0.36, 1),
        translate 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}

/* En modo inactivo (táctil) los hotspots están "muertos": ni clicables ni
   navegables, para que un toque accidental no abra una página por error */
.lens-frame.mp-enabled:not(.mp-open) .hotspot {
    pointer-events: none;
}

/* Elemento SELECCIONADO (toque en modo interactivo): sólido y sin pulso,
   distinto del pulso de "cerca del centro" */
.hotspot-selected {
    fill: rgba(56, 189, 248, 0.45);
    stroke: #fff;
    stroke-width: 3;
    filter: drop-shadow(0 0 10px rgba(56, 189, 248, 1));
    animation: none;
}

/* Polígono(s) cercanos al centro: pulso luminoso como invitación a pulsar */
.hotspot-center {
    fill: rgba(56, 189, 248, 0.2);
    stroke: rgba(255, 255, 255, 0.9);
    filter: drop-shadow(0 0 8px rgba(56, 189, 248, 0.85));
    animation: hotspot-pulse 1.5s ease-in-out infinite;
}

@keyframes hotspot-pulse {
    0%, 100% {
        fill: rgba(56, 189, 248, 0.1);
        stroke: rgba(255, 255, 255, 0.45);
    }
    50% {
        fill: rgba(56, 189, 248, 0.32);
        stroke: rgba(255, 255, 255, 0.95);
    }
}

.mp-ui {
    position: absolute;
    inset: 0;
    z-index: 20;
    pointer-events: none;
}

.mp-hint {
    position: absolute;
    top: 10px;
    left: 50%;
    transform: translateX(-50%);
    max-width: 92%;
    background: rgba(0, 0, 0, 0.55);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.02em;
    text-align: center;
    padding: 6px 12px;
    border-radius: 999px;
    backdrop-filter: blur(4px);
    opacity: 0.9;
    transition: opacity 0.6s ease;
}

.mp-caption {
    position: absolute;
    bottom: max(10px, env(safe-area-inset-bottom));
    left: 50%;
    transform: translateX(-50%);
    max-width: 88%;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(4px);
    text-align: center;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Botones compartidos del modo táctil */
.mp-btn {
    pointer-events: auto;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    backdrop-filter: blur(4px);
    transition: transform 0.15s ease, opacity 0.3s ease;
}

.mp-btn:active {
    transform: scale(0.92);
}

/* Botón de entrada (imagen embebida, abajo a la derecha) */
.mp-entry {
    position: absolute;
    bottom: 12px;
    right: 12px;
    z-index: 20;
    width: 46px;
    height: 46px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
}

/* Botón de cerrar (modo interactivo, arriba a la derecha) */
.mp-close {
    position: absolute;
    top: max(12px, env(safe-area-inset-top));
    right: max(12px, env(safe-area-inset-right));
    height: 40px;
    padding: 0 14px;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

/* Barra inferior del elemento seleccionado (modo interactivo) */
.mp-bar {
    position: absolute;
    left: 12px;
    right: 12px;
    bottom: max(12px, env(safe-area-inset-bottom));
    z-index: 25;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(0, 0, 0, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 14px;
    padding: 10px 12px;
    color: #fff;
    backdrop-filter: blur(6px);
    pointer-events: auto;
}

.mp-bar-title {
    flex: 1;
    min-width: 0;
    font-size: 13px;
    font-weight: 600;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.mp-bar-btn {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 8px 14px;
    border-radius: 999px;
    cursor: pointer;
}

@media (prefers-reduced-motion: reduce) {
    .lens-frame {
        transition: none;
    }
    .lens-frame.mp-open.mp-anim :deep(.lens-layer) {
        transition: none;
    }
    .lens-frame.mp-open {
        animation: none;
    }
    .hotspot-center {
        animation: none;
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
