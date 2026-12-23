<template>
    <div class="relative isolate overflow-hidden">
        <!-- Atmosphere -->
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-40 right-1/4 h-[34rem] w-[34rem] rounded-full bg-primary/15 blur-3xl dark:bg-primary/25" />
            <div class="absolute top-1/2 -left-40 h-[26rem] w-[26rem] rounded-full bg-secondary/10 blur-3xl dark:bg-secondary/20" />
            <div class="absolute bottom-0 right-0 h-[24rem] w-[24rem] rounded-full bg-accent/10 blur-3xl dark:bg-accent/20" />
            <div class="absolute inset-0 bg-[linear-gradient(to_right,var(--color-base-300)_1px,transparent_1px),linear-gradient(to_bottom,var(--color-base-300)_1px,transparent_1px)] bg-[size:4rem_4rem] opacity-25 [mask-image:radial-gradient(ellipse_at_top,black,transparent_65%)]" />
        </div>

        <div class="container py-10 md:py-14 mx-auto">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
                <Back :href="route('lugares')" inline>Lugares</Back>
                <div class="flex gap-2">
                    <Share />
                    <AdminLinks modelo="lugar" necesita="administrar contenidos" :contenido="lugar" />
                </div>
            </div>

            <ScrollToHere
            if-same-path :fade-on-navigate="true"
            class="grid gap-8 lg:grid-cols-[minmax(0,36%)_minmax(0,1fr)] lg:items-start">
                <!-- Imagen principal -->
                <figure class="relative overflow-hidden rounded-3xl border border-base-300/70 bg-base-100 p-2 shadow-xl lg:sticky lg:top-28">
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[1.35rem] bg-base-200">
                        <Image :src="lugar.imagen" :alt="lugar.nombre" class="h-full w-full object-cover" loading="lazy" />
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent" />
                        <span v-if="lugar.categoria"
                            class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-[0.65rem] font-semibold uppercase tracking-widest text-white backdrop-blur-md">
                            <Icon icon="ph:sparkle-duotone" class="text-sm" />
                            {{ lugar.categoria }}
                        </span>
                    </div>
                </figure>

                <!-- Ficha técnica -->
                <article class="rounded-3xl border border-base-300/70 bg-base-100/80 p-6 sm:p-8 md:p-10 shadow-xs backdrop-blur">
                    <header class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                        <h1 class="font-display text-4xl md:text-5xl font-bold tracking-tight leading-[1.05]">
                            <span class="bg-gradient-to-r from-base-content via-primary to-accent bg-clip-text text-transparent">{{ lugar.nombre }}</span>
                        </h1>
                        <p class="shrink-0 text-base-content/45 text-[0.65rem] uppercase tracking-widest sm:text-right">
                            Última actualización<br>
                            <TimeAgo :date="lugar.updated_at" class="text-base-content/60" />
                        </p>
                    </header>

                    <section v-if="lugar.texto || lugar.descripcion" class="pt-6">
                        <div v-if="lugar.texto" class="prose prose-sm md:prose-base max-w-none dark:prose-invert" v-html="lugar.texto"></div>
                        <p v-else class="text-sm md:text-base text-base-content/70 leading-relaxed">{{ lugar.descripcion }}</p>
                    </section>

                    <div class="mt-12 flex flex-wrap gap-12 justify-center">
                    <div v-if="guias && guias.length" >
                        <h2 class="ficha-label">Guías Estelares</h2>
                        <div class="flex flex-wrap flex-col gap-1.5">
                            <Link v-for="guia of guias" :key="guia.id || guia.slug"
                                :href="route('guia', guia.slug)" :title="guia.nombre"
                                class="group inline-flex items-center gap-1.5 rounded-xl border border-base-300/60 bg-base-100 py-1 pl-1 pr-2.5 transition-all duration-300 hover:border-primary/40 hover:bg-primary/5 hover:shadow-sm">
                                <span class="block h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-base-200 ring-1 ring-base-300/60">
                                    <Image :src="guia.imagen ? guia.imagen + '?w=120' : ''" :alt="guia.nombre" loading="lazy"
                                        class="w-full h-full object-cover" />
                                </span>
                                <span class="text-xs font-semibold transition-colors group-hover:text-primary">{{ guia.nombre }}</span>
                            </Link>
                        </div>
                    </div>

                    <div v-if="lugar.libros && libros.length">
                        <h2 class="ficha-label">Bibliografía</h2>
                        <div class="flex flex-wrap gap-3">
                            <Link v-for="libro, index of libros" :key="index" :href="route('libro', libro.slug)"
                                :title="libro.titulo" class="w-32 group flex flex-col gap-1.5">
                                <span class="block aspect-[2/3] overflow-hidden rounded-lg bg-base-200 shadow-xs ring-1 ring-base-300/50">
                                    <Image :src="libro.imagen + '?w=200'" :alt="libro.titulo" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                </span>
                            </Link>
                        </div>
                    </div>
                    </div>
                </article>
            </ScrollToHere>

            <!-- Imágenes: galería / carrusel -->
            <section v-if="imagenesGaleria.length" class="mt-12 md:mt-16">
                <div class="flex items-center gap-4 mb-5">
                    <h2 class="font-display text-2xl md:text-3xl font-bold tracking-tight shrink-0">Imágenes</h2>
                    <div class="h-px flex-1 bg-gradient-to-r from-base-300 to-transparent" />
                    <span class="shrink-0 text-xs font-semibold tabular-nums text-base-content/40">
                        {{ activeIndex + 1 }} / {{ imagenesGaleria.length }}
                    </span>
                </div>

                <div class="overflow-hidden rounded-3xl border border-base-300/70 bg-base-100 shadow-sm">
                    <div class="group relative h-[50vh] max-h-[70vh] sm:h-[56vh] lg:h-[62vh] bg-base-200 cursor-zoom-in"
                        @click="openViewer(activeIndex)">
                        <Transition name="gallery-fade" mode="out-in">
                            <Image :key="activeImage.id" :src="activeImage.imagen"
                                :alt="activeImage.titulo || lugar.nombre"
                                class="absolute inset-0 h-full w-full object-cover" />
                        </Transition>
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent" />

                        <div v-if="activeImage.titulo || activeImage.descripcion"
                            class="pointer-events-none absolute inset-x-0 bottom-0 p-5 sm:p-7 text-white">
                            <div v-if="activeImage.titulo" class="font-display text-lg sm:text-xl font-bold leading-tight drop-shadow">
                                {{ activeImage.titulo }}
                            </div>
                            <p v-if="activeImage.descripcion"
                                class="mt-1 max-w-2xl text-xs sm:text-sm text-white/80 whitespace-pre-line leading-relaxed line-clamp-2">
                                {{ activeImage.descripcion }}
                            </p>
                        </div>

                        <template v-if="imagenesGaleria.length > 1">
                            <button type="button" aria-label="Imagen anterior"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur-md transition-all duration-300 hover:scale-110 hover:bg-black/55"
                                @click.stop="prevImage">
                                <Icon icon="ph:caret-left-duotone" class="text-xl" />
                            </button>
                            <button type="button" aria-label="Imagen siguiente"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur-md transition-all duration-300 hover:scale-110 hover:bg-black/55"
                                @click.stop="nextImage">
                                <Icon icon="ph:caret-right-duotone" class="text-xl" />
                            </button>
                        </template>
                    </div>

                    <div v-if="imagenesGaleria.length > 1" class="flex gap-2 overflow-x-auto p-2.5">
                        <button v-for="(img, index) of imagenesGaleria" :key="img.id" type="button"
                            :aria-label="img.titulo || `Imagen ${index + 1}`"
                            class="relative h-12 w-16 shrink-0 overflow-hidden rounded-lg border-2 transition-all duration-300"
                            :class="index === activeIndex ? 'border-primary opacity-100 shadow-sm' : 'border-transparent opacity-55 hover:opacity-90'"
                            @click="setActive(index)">
                            <Image :src="img.imagen" :alt="img.titulo || lugar.nombre" loading="lazy"
                                class="h-full w-full object-cover" />
                        </button>
                    </div>
                </div>

                <ClientOnly>
                    <ImagesViewer :show="showViewer" :images="imagenesGaleria.map(i => i.imagen)"
                        :index="viewerIndex" @close="showViewer = false" />
                </ClientOnly>
            </section>

            <!-- Lugar anterior / siguiente -->
            <nav v-if="anterior || siguiente" class="mt-12 md:mt-16 grid sm:grid-cols-2 gap-3">
                <Link v-if="anterior" :href="route('lugar', anterior.slug)" preserve-page preserve-state
                    class="max-w-72 group flex items-center gap-3 rounded-2xl border border-base-300/70 bg-base-100/80 p-2.5 pr-4 backdrop-blur transition-all duration-300 hover:border-primary/40 hover:bg-primary/5 hover:shadow-sm">
                    <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-base-200">
                        <Image :src="anterior.imagen" :alt="anterior.nombre" loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </span>
                    <span class="min-w-0">
                        <span class="flex items-center gap-1 text-[0.6rem] font-semibold uppercase tracking-widest text-base-content/45">
                            <Icon icon="ph:arrow-left" class="text-xs" /> Lugar anterior
                        </span>
                        <span class="block truncate text-sm font-semibold transition-colors group-hover:text-primary">{{ anterior.nombre }}</span>
                    </span>
                </Link>
                <div v-else class="hidden sm:block" />

                <Link v-if="siguiente" :href="route('lugar', siguiente.slug)" preserve-page preserve-state
                    class="max-w-72 ml-auto group flex items-center gap-3 rounded-2xl border border-base-300/70 bg-base-100/80 p-2.5 pl-4 sm:flex-row-reverse sm:text-right backdrop-blur transition-all duration-300 hover:border-primary/40 hover:bg-primary/5 hover:shadow-sm">
                    <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-base-200">
                        <Image :src="siguiente.imagen" :alt="siguiente.nombre" loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center gap-1 text-[0.6rem] font-semibold uppercase tracking-widest text-base-content/45 sm:justify-end">
                            Lugar siguiente <Icon icon="ph:arrow-right" class="text-xs" />
                        </span>
                        <span class="block truncate text-sm font-semibold transition-colors group-hover:text-primary">{{ siguiente.nombre }}</span>
                    </span>
                </Link>
            </nav>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    lugar: {
        type: Object,
        required: true,
    },
    libros: {
        type: Array,
        required: true
    },
    guias: {
        type: Array,
        default: () => []
    },
    siguiente: {
        type: Object,
        default: null
    },
    anterior: {
        type: Object,
        default: null
    }
});

const imagenesGaleria = computed(() => props.lugar?.imagenes || []);
const activeIndex = ref(0);
const showViewer = ref(false);
const viewerIndex = ref(0);

const activeImage = computed(() => imagenesGaleria.value[activeIndex.value] || null);

watch(imagenesGaleria, (images) => {
    if (activeIndex.value >= images.length) activeIndex.value = 0;
});

function setActive(index) {
    activeIndex.value = index;
}

function prevImage() {
    const total = imagenesGaleria.value.length;
    if (!total) return;
    activeIndex.value = (activeIndex.value - 1 + total) % total;
}

function nextImage() {
    const total = imagenesGaleria.value.length;
    if (!total) return;
    activeIndex.value = (activeIndex.value + 1) % total;
}

function openViewer(index) {
    viewerIndex.value = index;
    showViewer.value = true;
}

function buscarClick(query) {
    router.visit(route('lugares') + '?buscar=' + query)
}
</script>

<style scoped>
.ficha-label {
    text-align: center;
    margin-bottom: 0.75rem;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: color-mix(in oklab, var(--color-base-content) 45%, transparent);
}

.gallery-fade-enter-active,
.gallery-fade-leave-active {
    transition: opacity 0.3s ease;
}

.gallery-fade-enter-from,
.gallery-fade-leave-to {
    opacity: 0;
}
</style>
