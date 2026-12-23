<template>
    <div>
        <input type="hidden" :name="name" :value="rowsJson" />

        <ModalDropZone v-model="modalSubirImage" @uploaded="uploadedImage($event)"
            placeholder="Arrastra la imagen aquí o haz clic" url="/files/upload/image" :mediaFolder="folder" :options="{
                maxFiles: 10,
                acceptedFiles: 'image/*'
            }" />

        <div ref="sortableContainer" class="flex flex-col gap-3 mt-2">
            <div v-for="(row, index) of rows" :key="row._key" class="flex gap-3 items-start border rounded p-2">
                <div class="drag-handle shrink-0" title="Arrastrar para reordenar" style="cursor:grab">
                    <Image :src="row.imagen.startsWith('/') ? row.imagen + '?h=150' : row.imagen"
                        style="height:150px; width:auto; pointer-events:none" error-icon loading="lazy" />
                </div>
                <div class="flex-1 flex flex-col gap-2">
                    <input type="text" v-model="row.titulo" class="input input-bordered input-sm w-full"
                        placeholder="Título (opcional)" />
                    <textarea v-model="row.descripcion" class="textarea textarea-bordered textarea-sm w-full" rows="3"
                        placeholder="Descripción (opcional)"></textarea>
                </div>
                <button type="button" @click="borrarImagen(index)" title="Borrar imagen"
                    class="btn btn-error btn-sm shrink-0">
                    <Icon icon="ph:trash" />
                </button>
            </div>
        </div>

        <div @click="modalSubirImage = true" title="Añadir una imagen"
            class="flex justify-center items-center w-[80px] h-[158px] border-gray-700 dark:border-gray-300 border opacity-80 hover:opacity-100! bg-gray-500 cursor-pointer shrink-0 mt-2">
            <Icon icon="ic:outline-add-photo-alternate" class="text-4xl" />
        </div>

        <p class="text-xs text-gray-500 mt-1">
            ↕️ Arrastra las imágenes para reordenarlas. El orden se guarda al actualizar el lugar.
        </p>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import Sortable from 'sortablejs'
import Image from '@/Components/Image.vue'
import ModalDropZone from '@/Components/ModalDropZone.vue'

const props = defineProps({
    name: String,
    folder: String,
    initialImages: { type: [Array, String], default: () => [] },
})

let keyCounter = 0

function parseInitialImages(value) {
    let arr = value
    if (typeof value === 'string') {
        if (!value.trim()) return []
        try {
            arr = JSON.parse(value)
        } catch (e) {
            return []
        }
    }
    if (!Array.isArray(arr)) return []

    return arr
        .filter(item => item && item.imagen)
        .map((item, index) => ({
            id: item.id ?? null,
            titulo: item.titulo ?? '',
            descripcion: item.descripcion ?? '',
            imagen: item.imagen,
            orden: item.orden ?? index + 1,
            _key: `row-${keyCounter++}`,
        }))
}

const rows = ref(parseInitialImages(props.initialImages))
const modalSubirImage = ref(false)
const sortableContainer = ref(null)

const rowsJson = computed(() => JSON.stringify(rows.value.map((row, index) => ({
    id: row.id ?? null,
    titulo: row.titulo ?? '',
    descripcion: row.descripcion ?? '',
    imagen: row.imagen,
    orden: index + 1,
}))))

function uploadedImage(url) {
    if (!url) return
    rows.value.push({
        id: null,
        titulo: '',
        descripcion: '',
        imagen: url,
        orden: rows.value.length + 1,
        _key: `row-${keyCounter++}`,
    })
    modalSubirImage.value = false
}

function borrarImagen(index) {
    rows.value.splice(index, 1)
}

let sortableInstance = null

onMounted(() => {
    if (sortableContainer.value && typeof Sortable !== 'undefined') {
        sortableInstance = Sortable.create(sortableContainer.value, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: (evt) => {
                const reordered = [...rows.value]
                const [moved] = reordered.splice(evt.oldIndex, 1)
                reordered.splice(evt.newIndex, 0, moved)
                rows.value = reordered
            }
        })
    }
})

onUnmounted(() => {
    if (sortableInstance) {
        sortableInstance.destroy()
    }
})
</script>
