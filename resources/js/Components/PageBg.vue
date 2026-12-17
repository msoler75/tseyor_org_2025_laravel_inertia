<template>
    <div class="pb-4 md:pb-12 w-full">
        <!-- now Page acts as a simple wrapper; pages should use PageHeader, PageContent and PageFooter components -->

        <div class="relative min-h-[333px]">
            <div
                class="absolute z-0 w-full h-[333px] bg-[url(/almacen/medios/portada/cabecera_2027.jpg)] bg-no-repeat bg-top bg-cover"
            />
            <div class="relative z-1 pt-4 md:pt-8">
                <slot />
            </div>
        </div>
    </div>
</template>
