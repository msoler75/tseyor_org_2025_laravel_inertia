<template>
    <PageEx image="/almacen/medios/paginas/biblioteca2c.jpg">

        <template #header>
            <div class="flex justify-between mb-4">
                <span/>
                <Share />
            </div>

            <!-- Encabezado -->
            <TitleInfo title="Biblioteca Tseyor" label-info="¿qué es?" classes="lg:max-w-lg mx-auto text-center flex-col !mb-0"
            title-classes="text-shadow-[0_0_10px_rgba(239,250,255,1),0_0_20px_rgba(239,250,255,1),0_0_40px_rgba(239,250,255,1),0_0_80px_rgba(239,250,255,1),0_0_120px_rgba(239,250,255,1),0_0_10px_rgba(255,255,255,1)]">
                    <div>La Biblioteca Tseyor es el resultado de más de 1800 diálogos <Referencia r="telepatía">
                    telepáticos</Referencia> con seres humanos de la <Referencia>Confederación de Mundos Habitados
                    de la Galaxia</Referencia>, transmitidos a través de <Referencia>Chac-Mool Puente</Referencia>,
                    <Referencia r="canalización">canalizador</Referencia> de Tseyor.
                    </div>
                    <div>Estas denominadas <q>conversaciones interdimensionales</q> o comunicados se han transcrito en
                        textos que inspiran libros, monografías, vídeos y audios.</div>
                    <div>Todos los materiales han sido publicados y están preservados por la
                        <Referencia>Universidad Tseyor de Granada</Referencia> para mantener la integridad del mensaje
                        original y sus obras impresas están registradas por la asociación <Referencia>TSEYOR Centro de
                        Estudios Socioculturales</Referencia>.</div>
            </TitleInfo>

            <div class="mb-48"/>
        </template>

        <PageWide class="pb-12">

             <!-- Categorías principales -- default -->
            <GridAppear class="mt-12 grid-cols-1 md:grid-cols-2 gap-4" col-width="26rem">
                <!-- Categoría: Libros -->
                <Link :href="seccion.url" v-for="seccion of seccionesPrincipales" :key="seccion.title" class="rounded-lg border-none shadow-md relative group
                transition duration-300  hover:shadow-lg antialiased
                lg:opacity-80 hover:opacity-100
                ">
                <CardContent image-left :image="seccion.image" class="h-full">
                <h2 class="flex items-center gap-3 text-2xl font-semibold mb-2 group-hover:text-secondary!">
                    <Icon :icon="seccion.icon" />
                    {{ seccion.title }}
                </h2>

                <p class="opacity-70 group-hover:opacity-100 mb-4">{{ seccion.descripcion }}</p>
                <div class="flex justify-end gap-4 items-center opacity-50 group-hover:opacity-100 mt-auto">
                    <span :class="seccion.count ? 'opacity-50' : 'opacity-0'">{{ seccion.count }} {{
                        seccion.collection ? seccion.collection : seccion.title.toLowerCase() }}</span>
                    <Icon icon="ph-arrow-right" />
                </div>
                </CardContent>
                </Link>

            </GridAppear>

        </PageWide>

         <Section class="mt-12 py-12 bg-linear-to-br from-base-200 via-blue-50 dark:via-slate-900 to-base-300"
         >
            <PageWide>
                <Image src="/almacen/medios/paginas/destello.png" class="w-48 -translate-x-12"/>
                <h2>Novedades</h2>

                <GridAppear class="max-w-[100vw] gap-4
                grid-cols-[repeat(auto-fill,minmax(20rem,1fr))]
                sm:grid-cols-[repeat(auto-fill,minmax(24rem,1fr))]
                xl:grid-cols-[repeat(auto-fill,minmax(28rem,1fr))]
                ">
                    <CardContent v-for="contenido in novedades" :key="contenido.slug" image-left
                        :title="contenido.titulo + (contenido.visibilidad == 'B' ? ' (borrador)' : contenido.visibilidad == 'O' ? ' (privado)' : '')"
                        :draft="contenido.visibilidad != 'P'" :image="contenido.imagen"
                        :href="'/' + contenido.coleccion + '/' + contenido.slug_ref" :tag="traducir(contenido.coleccion)"
                        :description="contenido.descripcion" :date="contenido.fecha" class="max-w-full"
                        description-class="max-h-[15ch]" />
                </GridAppear>

                <div class="mt-4 flex justify-end"><Link href="/novedades" class="flex gap-2 text-primary font-lora">Ver todas las novedades<ChevronRight/></Link></div>
           </PageWide>
        </Section>

        <Section class="mt-2 py-12">
            <PageWide>
                <Image src="/almacen/medios/paginas/destello.png" class="w-48 -translate-x-12"/>
                <h2>Otros contenidos</h2>

                <GridAppear class="mt-12 grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Categoría: Libros -->
                    <Link :href="seccion.url" v-for="seccion of seccionesSecundariasComputed" :key="seccion.title" class="card bg-base-100 p-4 rounded-lg shadow-md relative group
                    transition duration-300  hover:shadow-lg antialiased
                    lg:opacity-80 hover:opacity-100
                    ">

                    <h3 class="flex items-center gap-3 text-2xl font-semibold mb-2 group-hover:text-secondary!">
                        <Icon :icon="seccion.icon" />
                        {{ seccion.title }}
                    </h3>

                    <p class="opacity-70 group-hover:opacity-100 mb-4">{{ seccion.descripcion }}</p>
                    <div class="flex justify-end gap-4 items-center opacity-50 group-hover:opacity-100 mt-auto">
                        <span :class="seccion.count ? 'opacity-50' : 'opacity-0'">{{ seccion.count }} {{
                            seccion.collection ? seccion.collection : seccion.title.toLowerCase() }}</span>
                        <Icon icon="ph-arrow-right" />
                    </div>
                    </Link>
                </GridAppear>
            </PageWide>
        </Section>

        <Section class="bg-slate-900 mt-12 py-16">
            <PageWide class="text-center">

                <h3 class="font-monserrat leading-[1.05] text-[clamp(20px,3.3vw,66px)] font-extrabold  text-slate-200">Escucha nuestra Radio Tseyor</h3>
                <p class="text-slate-400">
                Relájate y sintoniza nuestra radio 24/7 y escucha comunicados, entrevistas y talleres que nutren el espíritu
                </p>

                <Link class="mt-14 btn btn-lg rounded-full btn-primary" href="/radio">
                    <Icon icon="ph:headphones-duotone"/>
                    Escucha Radio Tseyor</Link>

                <div class="flex justify-center">
                    <Image src="/almacen/medios/paginas/biblioteca/escucha_radio_tseyor.png"
                    class="w-full h-full mx-auto lg:-translate-y-12 rounded-3xl pointer-events-none" loading="lazy" />
                </div>


            </PageWide>
        </Section>
    </PageEx>
</template>

<script setup>
import { ChevronRight } from 'lucide-vue-next'
import traducir from '@/composables/traducciones'

const props = defineProps({
    stats: Object,
    novedades: Object
})

const seccionesPrincipales = ref([
    {
        image: '/almacen/medios/paginas/biblioteca/comunicados.jpg',
        title: 'Comunicados',
        descripcion: 'Transcripciones y audios de las conversaciones interdimensionales mantenidas con los hermanos del cosmos. Descubre los mensajes y enseñanzas compartidos por nuestros guías estelares.',
        url: route('comunicados'),
        icon: "ph:flying-saucer-duotone",
        count: computed(() => props.stats ? props.stats.comunicados : 0)
    },
    {
         image: '/almacen/medios/paginas/biblioteca/libros.jpg',
        title: 'Libros',
        descripcion: 'Explora nuestra colección de libros que contienen material genuino de Tseyor. Profundiza en los conocimientos y enseñanzas de nuestra filosofía.',
        url: route('libros'),
        icon: "ph:book-bookmark-duotone",
        count: computed(() => props.stats ? props.stats.libros : 0)
    },
    {
         image: '/almacen/medios/paginas/biblioteca/audios.jpg',
        title: 'Audios',
        descripcion: 'Sumérgete en nuestros talleres, meditaciones, cuentos y canciones. Disfruta de estos recursos auditivos y viaja por el universo.',
        url: route('audios'),
        icon: "ph:music-notes-duotone",
        count: computed(() => props.stats ? props.stats.audios : 0)
    },
    {
         image: '/almacen/medios/paginas/biblioteca/videos.jpg',
        title: 'Vídeos',
        url: route('videos'),
        descripcion: 'Visita nuestro canal de YouTube y descubre los vídeos que comparten las actividades, eventos y enseñanzas de Tseyor.',
        icon: "ph:youtube-logo-duotone",
        count: computed(() => props.stats ? props.stats.videos : 0)
    },
])

const seccionesSecundarias = ref([
    {
        title: 'Meditaciones',
        url: route('meditaciones'),
        descripcion: 'Encuentra guías de meditación y talleres en texto y audio que te ayudarán a conectar con tu esencia interior.',
        icon: "ph:file-text-duotone",
        count: computed(() => props.stats ? props.stats.meditaciones : 0),
    },
    {
        title: 'Psicografias',
        url: route('psicografias'),
        descripcion: 'Explora nuestra colección de dibujos recibidos telepáticamente y dibujados por nuestro hermano Chac-Mool Puente.',
        icon: "ph:image-duotone",
        count: computed(() => props.stats ? props.stats.psicografias : 0)
    },
    {
        title: 'Galerías de Arte',
        url: route('galerias'),
        descripcion: 'Obras de arte de la comunidad de usuarios de tseyor.',
        icon: 'ph:flower-duotone',
        count: computed(() => props.stats ? props.stats.galerias : 0),
        collection: 'galerías',
         hidden: true
    },
    {
        title: 'Radio Tseyor',
        url: route('radio'),
        descripcion: 'Sintoniza nuestra radio 24/7 y escucha comunicados, entrevistas y talleres que nutren el espíritu.',
        icon: "ph:radio-duotone",
        count: 0,
        hidden: true
    },
        {
        title: 'Blogs',
        url: route('entradas'),
        descripcion: 'Lee los artículos escritos por miembros de nuestra comunidad. Aprende sobre nuestras vivencias, reflexiones y perspectivas únicas.',
        icon: "ph:pencil-line-duotone",
        count: computed(() => props.stats ? props.stats.entradas : 0),
        collection: 'artículos'
    },
    {
        title: 'Archivos',
        url: '/archivos',
        descripcion: 'Archivos de los distintos equipos y otros contenidos de la comunidad.',
        icon: "ph:folder-duotone",
        count: 0
    },
])

const seccionesSecundariasComputed = computed(()=> seccionesSecundarias.value.filter(x=>!x.hidden))
</script>
