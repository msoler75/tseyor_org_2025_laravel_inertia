<template>
    <div class="relative isolate overflow-hidden">
        <!-- Atmosphere -->
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-40 left-1/2 h-[36rem] w-[36rem] -translate-x-1/2 rounded-full bg-primary/15 blur-3xl dark:bg-primary/25" />
            <div class="absolute top-1/3 -right-40 h-[28rem] w-[28rem] rounded-full bg-secondary/10 blur-3xl dark:bg-secondary/20" />
            <div class="absolute bottom-0 -left-32 h-[24rem] w-[24rem] rounded-full bg-accent/10 blur-3xl dark:bg-accent/20" />
            <div class="absolute inset-0 bg-[linear-gradient(to_right,var(--color-base-300)_1px,transparent_1px),linear-gradient(to_bottom,var(--color-base-300)_1px,transparent_1px)] bg-[size:4rem_4rem] opacity-30 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]" />
        </div>

        <div class="container py-10 md:py-14 mx-auto">
            <div class="flex justify-end items-center mb-8 md:mb-12">
                <div class="flex gap-2">
                    <Share />
                    <AdminLinks modelo="lugar" necesita="administrar contenidos" />
                </div>
            </div>

            <!-- Hero -->
            <header class="relative mx-auto max-w-3xl text-center mb-12 md:mb-16">

                <h1 class="mt-5 font-display text-5xl md:text-7xl font-bold tracking-tight leading-[0.95]">
                    <span class="bg-gradient-to-r from-primary via-accent to-secondary bg-clip-text text-transparent">Lugares</span>
                </h1>
                <p class="mt-5 text-base md:text-lg text-base-content/60 leading-relaxed max-w-2xl mx-auto">
                    Explora los enclaves, centros y espacios de encuentro vinculados a la Confederación de Mundos Habitados y al grupo TSEYOR.
                </p>
            </header>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div class="w-full sm:w-auto">
                </div>
                <div class="flex justify-end">
                    <SearchInput />
                </div>
            </div>

            <ScrollToHere class="w-full flex gap-6 flex-col lg:flex-row items-start">

                <div class="w-full grow">
                    <div v-if="listado.data && listado.data.length" class="grid gap-6" :style="{ gridTemplateColumns: 'repeat(auto-fill, minmax(min(100%, 17rem), 1fr))' }">
                        <Link v-for="(contenido, index) in listado.data" :key="contenido.id || contenido.slug"
                            :href="route('lugar', contenido.slug)" preserve-page
                            class="group relative flex flex-col overflow-hidden rounded-3xl border border-base-300/70 bg-base-100/80 shadow-xs backdrop-blur transition-all duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:border-primary/30"
                            :style="{ animationDelay: `${index * 60}ms` }">
                            <div class="relative aspect-[4/3] overflow-hidden bg-base-200">
                                <Image :src="contenido.imagen" :alt="contenido.nombre"
                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" />
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/60 via-black/0 to-transparent opacity-80" />
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/70 to-transparent" />
                                <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-widest text-white backdrop-blur-md">
                                    <Icon icon="ph:map-pin-duotone" class="text-sm" />
                                    Lugar
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <h2 class="font-display text-xl font-bold leading-snug text-base-content transition-colors duration-300 group-hover:text-primary">
                                    {{ contenido.nombre }}
                                </h2>
                                <p v-if="contenido.descripcion" class="mt-2 line-clamp-2 text-sm text-base-content/55">
                                    {{ contenido.descripcion }}
                                </p>
                                <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-primary opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:gap-2.5">
                                    Descubrir <Icon icon="ph:arrow-right" />
                                </span>
                            </div>
                        </Link>
                    </div>

                    <div v-else class="rounded-3xl border border-dashed border-base-300 bg-base-100/60 p-16 text-center">
                        <Icon icon="ph:map-trifold-duotone" class="mx-auto text-5xl text-base-content/30" />
                        <p class="mt-4 text-base-content/60">No se encontraron lugares.</p>
                    </div>

                    <pagination class="mt-8" :links="listado.links" />
                </div>


            </ScrollToHere>
        </div>
    </div>
</template>

<script setup>

const props = defineProps({
    listado: {
        default: () => ({ data: [] })
    },
    todos: {
        default: () => []
    }
});

</script>
