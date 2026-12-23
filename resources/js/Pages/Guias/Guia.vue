<template>
    <Page>
        <PageHeader>
        <div class="flex justify-between items-center mb-20">
            <Back :href="route('guias')" inline preserve-page>Guías</Back>
            <div class="flex gap-2">
                <Link href="/libros/los-guias-estelares" class="btn btn-xs btn-error flex gap-2 items-center"
                    title='Descarga todo el glosario en pdf'>
                <Icon icon="ph:download-duotone" /><span class="hidden sm:inline">Descargar </span>libro
                </Link>
                <Share />
                <AdminLinks
                    modelo="guia"
                    necesita="administrar contenidos"
                    :contenido="guia"
                />
            </div>
        </div>

        <!-- para compartir enlace correctamente -->
        <h1 class="hidden">{{ guia.nombre }}</h1>
        <h1 class="hidden">Guía Estelar</h1>

        <div class="mx-auto flex flex-col justify-center items-center">
            <h1>Guías Estelares</h1>
        </div>

        </PageHeader>

        <PageWide>

        <!-- scroll aqui -->
        <ScrollToHere if-same-path :fade-on-navigate="true">

        <div class="flex flex-wrap lg:flex-nowrap gap-10">
            <div class="w-full max-w-[350px] mx-auto lg:max-w-full lg:w-1/3">
                <div
                    class="w-full h-auto mx-auto"
                    :class="imagenes.length > 1 ? '' : 'md:sticky md:top-32'"
                >
                    <Image
                        v-for="(imagen, index) of imagenes"
                        :key="index"
                        :src="imagen"
                        :alt="guia.nombre"
                        class="w-full h-auto mb-4" loading="lazy" />
                </div>
            </div>
            <div class="w-full lg:w-2/3 shrink-0 text-left bg-base-100 px-4 py-12 sm:px-8 max-w-[60ch] mx-auto lg:mx-0 rounded-lg shadow-2xs">
                <h1 class="text-center lg:text-left">{{ guia.nombre }}</h1>
                <p class="font-lora text-xl italic text-center lg:text-left">{{ guia.descripcion }}</p>
                <p class="prose text-gray-600 my-5 text-right">
                    <span class="text-xs">
                        Última actualización:
                        <TimeAgo :date="guia.updated_at" />
                    </span>
                </p>
                <div class="mb-4"></div>
                <div
                    :options="{ disableScrollBehavior: true }"
                    class="animate-fade-in"
                >
                    <div
                        v-for="(seccion, index) of secciones"
                        class="mt-12"
                        :key="index"
                        :name="seccion.titulo"
                    >
                        <h2
                            v-if="seccion.titulo"
                            :class="`text-${seccion.level-2}xl font-bold mb-4`"
                        >
                            <span v-if="isHtml" v-html="seccion.titulo" />
                            <span v-else>{{ seccion.titulo }}</span>
                        </h2>
                        <Prose>
                            <div
                                v-if="!isHtml"
                                v-html="MarkdownToHtml(seccion.texto)"
                            />
                            <div
                                v-else
                                v-html="seccion.texto"
                            />
                        </Prose>
                    </div>

                    <div v-if="libros" name="Bibliografía" class="mt-12">
                        <h2 class="text-2xl font-bold mt-8 mb-4">Bibliografía</h2>
                        <Prose v-if="guia.bibliografia" class="mb-12">
                            <div v-html="bibliografiaHtml" />
                        </Prose>
                        <div class="flex flex-wrap gap-10">
                            <Libro3d
                                v-for="(libro, index) of libros"
                                :key="index"
                                :libro="libro"
                                imageClass="w-[100px]"
                            />
                        </div>
                    </div>

                    <div v-if="lugares && lugares.length" class="mt-12">
                        <h2 class="text-2xl font-bold mt-8 mb-4">Lugares</h2>
                        <div class="flex flex-wrap gap-4">
                            <Link v-for="lugar of lugares" :key="lugar.id || lugar.slug"
                                :href="route('lugar', lugar.slug)"
                                class="group w-32 flex flex-col overflow-hidden rounded-2xl border border-base-300/70 bg-base-100 shadow-xs transition-all duration-500 hover:-translate-y-1 hover:shadow-xl">
                                <div class="overflow-hidden bg-base-200 aspect-[4/3]">
                                    <Image :src="lugar.imagen ? lugar.imagen + '?w=360' : ''" :alt="lugar.nombre"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" />
                                </div>
                                <div class="p-3">
                                    <div class="text-sm text-center font-bold leading-snug transition-colors group-hover:text-primary">{{ lugar.nombre }}</div>
                                </div>
                            </Link>
                        </div>
                    </div>

                    <!-- ... relacionados -->
                </div>
            </div>
        </div>
        </ScrollToHere>



        <div class="mt-12 grid gap-2 mb-12 grid-cols-1 xs:grid-cols-[180px_1fr_180px] sm:grid-cols-[220px_1fr_220px]">
            <CardContent v-if="anterior" :imageLeft="false" :key="anterior.id" :title="'Anterior: ' + anterior.nombre"
                class="rounded-none sm:rounded-lg" :image="anterior.imagen" :href="route('guia', anterior.slug)"
                preserve-state
                preserve-page
               imageClass="h-60" />
               <span v-else></span>
               <div/>
            <CardContent v-if="siguiente" :imageLeft="false" :key="siguiente.id" class="rounded-none sm:rounded-lg"
                :title="'Siguiente: ' + siguiente.nombre" :image="siguiente.imagen"
                :href="route('guia', siguiente.slug)"
                preserve-state
                preserve-page
                 imageClass="h-60" />
                 <span v-else></span>
        </div>

        </PageWide>

    </Page>
</template>

<script setup>
import { Tabs, Tab } from "vue3-tabs-component";
import {
    HtmlToMarkdown,
    MarkdownToHtml,
    detectFormat,
} from "@/composables/markdown.js";

const props = defineProps({
    guia: {
        type: Object,
        required: true,
    },
    libros: {
        type: Array,
        required: false,
    },
    lugares: {
        type: Array,
        default: () => [],
    },
    siguiente: {
        type: [Object, null],
        required: true,
    },
    anterior: {
        type: [Object, null],
        required: true,
    },
});

const format = detectFormat(props.guia.texto);
const isHtml = format.format === "html";

const texto = ref(props.guia.texto);

// En SSR evitamos convertir HTML a Markdown (puede depender del DOM).
// Si el contenido es HTML, lo usamos tal cual; si es Markdown, se procesará a HTML en template.
// Nota: La conversión HtmlToMarkdown sólo se aplicaría en cliente si alguna vez fuera necesaria.
// Mantener texto como llegó para preservar SSR consistente.

const bibliografiaHtml = computed(() => MarkdownToHtml(props.guia.bibliografia));

// este truco es para tener más de una imagen en un mismo guía estelar (mo y rhaum)
const imagenes = ref([props.guia.imagen]);

const regex = /[?&](imagenes|images)=([^&]+)/;
const matches = props.guia.imagen.match(regex);

if (matches) {
    const imgs = matches[2];
    imagenes.value = imgs.split(",");
}

// divide las secciones segun los títulos en diferentes tabs
// si es HTML, no intentamos dividir por cabeceras Markdown
const secciones = computed(() => {
    if (isHtml) {
        return parseHtmlToSections(texto.value);
    }
    return parseMarkdownToSections(texto.value);
});

function parseMarkdownToSections(text) {
    const lines = text.split("\n");
    const sections = [];
    let currentSection = null;

    lines.forEach((line) => {
        // Verificar si es un título
        const matches = line.match(/^(#{2,6})\s+(.*)$/m);
        if (matches) {
            const level = matches[1].length;
            const titulo = matches[2];
            const texto = "";

            // Si ya hay una sección actual, almacenarla
            if (currentSection !== null) {
                sections.push(currentSection);
            }

            // Crear una nueva sección con el título y contenido vacío
            currentSection = {
                titulo,
                texto,
                level,
            };
        } else if (currentSection !== null) {
            // Agregar el contenido a la sección actual
            currentSection.texto += line + "\n";
        }
    });

    // Añadir la última sección al array de secciones
    if (currentSection !== null) {
        sections.push(currentSection);
    }

    return sections;
}

// Parser sencillo para HTML: detecta cabeceras h2-h6 (y h4 del caso)
// y captura el bloque siguiente hasta la próxima cabecera.
function parseHtmlToSections(html) {
    const sections = [];
    // Normalizar espacios para facilitar regex
    const src = html.replace(/\r\n?|\n/g, "\n");
    // Encontrar todas las cabeceras
    const headerRegex = /<h([2-6])[^>]*>(.*?)<\/h\1>/gi;
    let match;
    const headers = [];
    while ((match = headerRegex.exec(src)) !== null) {
        headers.push({ level: Number(match[1]), titulo: match[2], index: match.index, length: match[0].length });
    }

    if (headers.length === 0) {
        // Sin cabeceras: devolver contenido completo como una sección
        sections.push({ titulo: "", texto: src, level: 2 });
        return sections;
    }

    for (let i = 0; i < headers.length; i++) {
        const h = headers[i];
        const startContent = h.index + h.length;
        const endContent = i + 1 < headers.length ? headers[i + 1].index : src.length;
        const content = src.slice(startContent, endContent).trim();
        sections.push({ titulo: h.titulo, texto: content, level: h.level });
    }

    return sections;
}

function buscarClick(query) {
    router.visit(route("guias") + "?buscar=" + query);
}
</script>
