<template>
    <div class="w-full page-extra">
        <!-- now Page acts as a simple wrapper; pages should use PageHeader, PageContent and PageFooter components -->

        <div class="overflow-x-auto w-full bg-no-repeat bg-position-[center_top_-2rem] bg-cover py-4 md:py-8 min-h-[340px]"
        :style="{backgroundImage: `url(${imageCalculated})`}">
            <PageHeader class="page-header">
                <slot name="header"/>
            </PageHeader>
        </div>

        <slot/>
    </div>
</template>

<script setup>

const props = defineProps({
    image: {
        type: String,
        default: '/almacen/medios/paginas/cabecera_2027c.jpg'
    }
})

const imageCalculated = ref('')

onMounted(()=>{
    //imageCalculated.value = props.image + '?w=' + Math.min(Math.round(screen.width * 1.2), 3242)
    imageCalculated.value = props.image + '?w=2400'
})

</script>
