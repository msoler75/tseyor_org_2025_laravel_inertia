<template>
    <PageEx>

        <template #header>
            <div class="flex justify-between mb-4">
                <span/>
                <Back v-if="false" :href="route('novedades')">Novedades</Back>
                <div class="flex gap-2">
                    <Share />
                    <AdminLinks modelo="evento" necesita="administrar social"  />
                </div>
            </div>

            <div class="container max-w-lg mx-auto text-center -translate-y-8">
                <h1 @click="simulacionProximos=(simulacionProximos+1)%4">Eventos</h1>
                <Ruler/>
                <p>Cursos y encuentros de la comunidad Tseyor a los que puedes acudir.</p>
            </div>
        </template>

        <PageWide class="pt-4 pb-12">
            <div class="flex justify-between items-center mb-5">

                <div class="flex flex-wrap gap-2">
                    <div v-for="pais in paises" class="btn btn-sm rounded-full" :class="(!pais.code&&!paisElegidoActual) || (paisElegidoActual==pais.code)?'btn-primary':'btn-outline'"
                    @click="()=>{paisElegidoActual=pais.code; cargaCambioPais()}"
                    >{{ pais.label }}</div>
                </div>

                  <SearchInput placeholder="Buscar eventos..."/>
              </div>

            <div class="w-full flex gap-5 flex-wrap md:flex-nowrap">

<!--
    <Categorias v-if="false" :categorias="categorias" :url="route('eventos')" select-breakpoint="md"
    div-class="min-w-[24ch] w-full md:w-fit " />
    -->

            <ScrollToHere :fade-on-navigate="false" class="w-full grow">

                <SearchResultsHeader :results="listado" />

                <FadeOnNavigate>

                <div v-if="eventosEnCurso.length > 0" class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4 text-accent">🔴 Eventos en curso</h2>
                    <div class="grid gap-4"
                        :style="{ 'grid-template-columns': `repeat(auto-fill, minmax(min(24rem, 100%), 1fr))` }">
                        <CardEvent v-for="contenido in eventosEnCurso" :key="`enCurso-${contenido.id}`"
                            :title="contenido.titulo" :image="contenido.imagen" :href="route('evento', contenido.slug)"
                            :description="contenido.descripcion" :date-start="contenido.fecha_inicio"
                            :date-end="contenido.fecha_fin" :time-start="contenido.hora_inicio" :hora-fin="contenido.hora_fin"
                            :draft="contenido.visibilidad!='P'"
                            :location="ubicacion(contenido)"
                            :imageWidth="800"
                            />
                    </div>
                </div>

                <div v-if="eventosProximos.length > 0" :class="eventosEnCurso.length > 0 ? 'mt-12 md:mt-16' : ''">
                    <h2 class="text-2xl font-semibold mb-4 uppercase">Próximos eventos</h2>
                    <div class="grid gap-4"
                        :style="{ 'grid-template-columns': `repeat(auto-fill, minmax(min(24rem, 100%), 1fr))` }">
                        <CardEvent v-for="contenido in eventosProximos" :key="contenido.id"
                            :title="contenido.titulo" :image="contenido.imagen" :href="route('evento', contenido.slug)"
                            :description="contenido.descripcion" :date-start="contenido.fecha_inicio"
                            :date-end="contenido.fecha_fin" :time-start="contenido.hora_inicio" :hora-fin="contenido.hora_fin"
                            :draft="contenido.visibilidad!='P'"
                            :location="ubicacion(contenido)"
                            :imageWidth="800"
                            />
                    </div>
                </div>

                <div v-if="eventosPasados.length > 0" :class="eventosEnCurso.length+eventosProximos.length > 0 ? 'mt-8' : ''">
                    <hr v-if="eventosEnCurso.length+eventosProximos.length > 0" class="my-12 h-1"/>
                    <h2 class="text-2xl font-semibold mb-4">Eventos pasados</h2>
                    <div class="grid gap-4"
                        :style="{ 'grid-template-columns': `repeat(auto-fill, minmax(min(24rem, 100%), 1fr))` }">
                        <CardEvent v-for="contenido in eventosPasados" :key="`eventosPasados-${contenido.id}`"
                            :title="contenido.titulo" :image="contenido.imagen" :href="route('evento', contenido.slug)"
                            :description="contenido.descripcion" :date-start="contenido.fecha_inicio"
                            :date-end="contenido.fecha_fin" :time-start="contenido.hora_inicio" :hora-fin="contenido.hora_fin"
                            :draft="contenido.visibilidad!='P'"
                            :location="ubicacion(contenido)"
                            :imageWidth="800"
                            />
                    </div>
                </div>

                </FadeOnNavigate>

                <pagination class="mt-6" :links="listado.links" />

            </ScrollToHere>


        </div>
        </PageWide>
    </PageEx>
</template>



<script setup>

const props = defineProps({
    //categoriaActiva: { default: () => '' },
    filtrado: { default: () => '' },
    listado: {
        default: () => { data: [] }
    },
    paisElegido: {
        default: null
    },
    /*categorias: {
        default: () => []
    }*/
   paises:{}
});

// Separar eventos en curso, próximos y pasados
import { esFechaFutura, aFecha, esEventoEnCurso } from '@/composables/fechas.js'

// "Ciudad, País" si hay ciudad; solo el país en caso contrario
const ubicacion = (contenido) =>
    contenido.ciudad ? `${contenido.ciudad}, ${contenido.paisNombre}` : contenido.paisNombre

const eventsArray = computed(() => Array.isArray(props.listado.data) ? props.listado.data : []);

const paisElegidoActual = ref(props.paisElegido)

const cargaCambioPais = ()=> {
    // No usamos router.reload(): este re-visita window.location.href (p.ej. /eventos?page=1&pais=es)
    // y solo fusiona en la query los params de `data` (y solo si data no está vacío). Con data vacía
    // el ?pais=es previo NO se elimina y el servidor sigue filtrando por el país anterior.
    // Construimos la URL a mano para poder BORRAR el parámetro pais al elegir "Todos".
    const url = new URL(window.location.href)
    if (paisElegidoActual.value) {
        url.searchParams.set('pais', paisElegidoActual.value)
    } else {
        url.searchParams.delete('pais')
    }
    url.searchParams.delete('page') // al cambiar de filtro volvemos a la primera página

    // Avisamos de la navegación para que se active el fade-out de <FadeOnNavigate>.
    // Es lo mismo que hace un <Link> al pulsarse: Components/Link.vue dispara el evento
    // 'link-clicked' y transitionPages.js lo escucha poniendo nav.navigating = true.
    // Aquí navegamos programáticamente (router.visit), así que hay que avisar a mano.
    // preservePage=true evita que se degrade también #page-content entero (es lo que
    // hacen los <Link preserve-page> de Categorias en /libros).
    useNav().preservePage = true
    window.dispatchEvent(new CustomEvent('link-clicked', { detail: { url: url.href } }))

    // Sin `only`: transitionPages.js ignora endedNavigate en recargas parciales (only no
    // vacío), con lo que nav.navigating se quedaría en true y las tarjetas no reaparecerían.
    router.visit(url.pathname + url.search, {
        preserveScroll: true,
    })
}

// Eventos que están actualmente en curso
const eventosEnCurso = computed(() =>
    eventsArray.value
    .filter((e,i) =>(
        (simulacionProximos.value==2 || simulacionProximos.value==3) && i<1) || esEventoEnCurso(e.fecha_inicio, e.hora_inicio, e.fecha_fin)
    ).map(e => {
        // si tiene varias fechas (elegimos la próxima en el tiempo )
        const fechasEvento = splitFechas(e.fechas_evento);
        if(fechasEvento.length <= 1)
            return e
        for(const f of fechasEvento) {
            // las fechas están ordenadas
            // la primera fecha que sea futura la ponemos como fecha_inicio
            if(esFechaFutura(f))
            {
                return {...e, fecha_inicio: f };
            }
        }
        // no deberíamos llegar hasta aqui, pero si sucede, ponemos la ultima fecha
        return {...e, fecha_inicio: fechasEvento[fechasEvento.length - 1] };
    })
);


const simulacionProximos = ref(0)

// Eventos futuros que aún no han comenzado
const eventosProximos = computed(() =>
    eventsArray.value
    .filter((e,i) => {
        if((simulacionProximos.value==1||simulacionProximos.value==3)&&i<2) return true

        // No incluir si está en curso
        if (esEventoEnCurso(e.fecha_inicio, e.hora_inicio, e.fecha_fin)) {
            return false;
        }
        // Incluir si es fecha futura
        return esFechaFutura(e.fecha_inicio);
    })
);

// Eventos que ya terminaron
const eventosPasados = computed(() =>
    eventsArray.value
    .filter(e => {
        // No incluir si está en curso
        if (esEventoEnCurso(e.fecha_inicio, e.hora_inicio, e.fecha_fin)) {
            return false;
        }
        // No incluir si es futuro
        if (esFechaFutura(e.fecha_inicio)) {
            return false;
        }
        // Es pasado
        return true;
    }).sort((a, b) => (aFecha(b.fecha_inicio) || 0) - (aFecha(a.fecha_inicio) || 0))
);
</script>
