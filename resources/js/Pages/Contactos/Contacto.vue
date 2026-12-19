<template>
    <Page>
        <PageHeader>
            <div class="flex justify-between items-center mb-20">
                <Back href="/donde-estamos">Dónde estamos</Back>
                <div class="flex gap-2">
                    <Share />
                    <AdminLinks modelo="contacto" necesita="administrar directorio" :contenido="contacto" />
                </div>
            </div>
        </PageHeader>

        <PageContent class="py-12 sm:rounded-xl sm:max-w-[48ch] text-center">

            <h1 class="text-3xl font-bold mb-4">{{ contacto.nombre }}</h1>

            <p class="lg:text-right text-gray-600 text-sm mb-2"> Última actualización:
                <TimeAgo :date="contacto.updated_at" />
            </p>
            <Image :src="contacto.imagen" class="inline-block mt-2 pb-6 max-h-[500px]" loading="lazy" />

            <p v-if="contacto.pais" class="text-lg"><strong>País:</strong> {{ contacto.pais }}</p>
            <p v-if="contacto.poblacion" class="text-lg"><strong>Población:</strong> {{ contacto.poblacion }}</p>
            <p v-if="contacto.provincia" class="text-lg"><strong>Provincia:</strong> {{ contacto.provincia }}</p>
            <p v-if="contacto.direccion" class="text-lg"><strong>Dirección:</strong> {{ contacto.direccion }}</p>
            <template v-if="showGoogleMapsLink">
                <p class="text-lg">
                    <a :href="getGoogleMapsLink(contacto)" target="_blank"
                       @click="trackMapsView"
                       class="hover:text-secondary" rel="noopener noreferrer">Ver en Google
                        Maps</a>
                </p>
            </template>
            <p v-if="contacto.telefono" class="text-lg"><strong>Teléfono:</strong> {{ contacto.telefono }}</p>
            <p v-if="contacto.email" class="text-lg"><strong>Email:</strong> {{ contacto.email }}</p>
            <p v-if="contacto.redes" class="text-lg"><strong>Redes Sociales:</strong> <a :href="contacto.redes">{{
                contacto.redes
            }}</a></p>
        <div v-if="contacto.centro" class="flex justify-center pt-12">
            <Link :href="route('centro', contacto.centro?.slug)" class="btn btn-primary">Ver Información del Centro
            </Link>
        </div>
        </PageContent>


    </Page>
</template>

<script setup>
import { useGoogleAnalytics } from '@/composables/useGoogleAnalytics.js'

const { trackUserEngagement } = useGoogleAnalytics()

const props = defineProps({
    contacto: {
        type: Object,
        required: true,
    },
});

const trackMapsView = () => {
    trackUserEngagement('maps_view', `contacto: ${props.contacto.nombre}`)
}

const showGoogleMapsLink = computed(() => {
    // Mostrar el enlace si tiene coordenadas específicas o al menos país y población
    return (props.contacto.latitud && props.contacto.longitud) ||
           (props.contacto.pais && props.contacto.poblacion);
})

function getGoogleMapsLink(contacto) {
    // Si tenemos coordenadas específicas, usarlas directamente
    if (contacto.latitud && contacto.longitud) {
        // Usar coordenadas directas sin etiqueta compleja - Google Maps las maneja mejor así
        return `https://www.google.com/maps?q=${contacto.latitud},${contacto.longitud}&z=17`;
    }

    // Si no tenemos coordenadas, usar la dirección como fallback
    const addressParts = [
        contacto.direccion,
        contacto.codigo,
        contacto.poblacion,
        contacto.provincia,
        contacto.pais
    ].filter(Boolean);

    const fullAddress = addressParts.join(', ');
    const encodedAddress = encodeURIComponent(fullAddress);

    return `https://www.google.com/maps/search/?api=1&query=${encodedAddress}&z=15`;
}
</script>
