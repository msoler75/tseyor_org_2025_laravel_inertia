<template>
    <nav
        class="w-full border-gray-300 top-0 z-40 -translate-y-px transition duration-400 select-none pointer-events-none"
        :class="[
            portada ? (nav.scrollY<200?'bg-base-100/0':'bg-base-100 shadow-sm') :
            nav.fullPage ? 'bg-base-200/20 hover:bg-base-200/100 transition duration-200' : 'bg-base-100 border-b',
            nav.fullPage ? 'fixed border-gray-300' : 'sticky',
            nav.fullPage && nav.announce && !nav.announceClosed
                ? 'top-8 '
                : 'top-0 ',
        ]"
    >
        <!-- Primary Navigation Menu -->

        <div class="max-w-7xl mx-auto px-2 xs:px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 relative items-center pointer-events-auto gap-2">
                <!-- Hamburger -->
                <div class="flex items-center lg:hidden">
                    <button
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-hidden focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out"
                        :class="portada ? 'bg-base-300' : ''"
                        @click="nav.sideBarShow = !nav.sideBarShow"
                    >
                        <svg
                            class="h-6 w-6"
                            stroke="currentColor"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <path
                                :class="{
                                    hidden: showingNavigationDropdown,
                                    'inline-flex': !showingNavigationDropdown,
                                }"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                :class="{
                                    hidden: !showingNavigationDropdown,
                                    'inline-flex': showingNavigationDropdown,
                                }"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Logo -->
                <div
                    class="hidden lg:flex shrink-0 items-center"
                    @mouseover="nav.closeTabs()"
                >
                    <Link :href="route('portada')" class="focus-visible:outline-2 focus-visible:outline-secondary rounded-full">
                        <ApplicationMark class="w-12 h-12 border-2 hover:ring-4 ring-secondary "/>
                    </Link>
                </div>


                <!-- Main Navigation Tabs -->
                <NavTabs
                    class="hidden h-full lg:flex top-navigation grow justify-center"
                />




                <ClientOnly>
                    <transition
                        class="hidden lg:flex"
                        enter-active-class="transition ease-out duration-200"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                    >
                        <NavSubmenu
                            class="absolute top-[120%] mx-20 z-40 w-[calc(100%-10rem)]"
                        />
                    </transition>
                </ClientOnly>

                <div class="ml-auto flex items-center gap-2"
                    @mouseover="nav.closeTabs()"
                >
                    <GlobalSearch />

                    <button
                        @click="toggleDark"
                        type="button"
                        class="my-auto p-1 w-10 h-10 flex justify-center items-center rounded-full bg-base-300 shadow-2xs text-xl sm:ml-6 hover:text-secondary"
                        :aria-label="
                            'Cambiar a modo ' + (isDark ? 'claro' : 'oscuro')
                        "
                        :aria-pressed="isDark"
                        role="switch"
                    >
                    <ClientOnly>
                        <Icon
                            v-show="!isDark"
                            icon="ph:sun-dim-duotone"
                            aria-hidden="true"
                        />
                        <Icon
                            v-show="isDark"
                            icon="ph:moon-duotone"
                            aria-hidden="true"
                        />
                    </ClientOnly>
                    </button>

                    <div
                        v-if="$page.props.auth?.user"
                        class="flex sm:items-center"
                        @click="nav.sideBarShow = false"
                    >
                        <div class="relative">
                            <UserMenu />
                        </div>
                    </div>
                    <Link
                        v-else
                        :href="route('login')"
                        class="text-2xl bg-base-300 rounded-full p-2 shadow-2xs hover:text-secondary"
                    >
                        <Icon
                            icon="ph:sign-in-duotone"
                            title="Iniciar sesión"
                        />
                    </Link>
                </div>
            </div>
        </div>
        <div id="afterNav" class="absolute top-[calc(100%_+_1px)]"></div>
    </nav>
</template>

<script setup>
import { hydrateOnIdleSafe, retryLoadOnError } from '@/composables/lazyComponents.js'

const ui = useUi()
const page = usePage();
const nav = ui.nav
const selectors = ui.selectors
const portada = computed(() => page.url == "/");

// Hidratación diferida (TBT): el setup de estos componentes sale del frame
// crítico de arranque. GlobalSearch además espera click por si el idle tarda.
const GlobalSearch = defineAsyncComponent({
    loader: () => import('./GlobalSearch.vue'),
    onError: retryLoadOnError,
    hydrate: (performHydrate, forEachElement) => {
        const stopIdle = hydrateOnIdleSafe(2000)(performHydrate)
        const offs = []
        forEachElement((el) => {
            const onInteract = () => performHydrate()
            el.addEventListener('click', onInteract, { capture: true, passive: true })
            offs.push(() => el.removeEventListener('click', onInteract, { capture: true }))
        })
        return () => {
            stopIdle()
            offs.forEach((off) => off())
        }
    },
})

const UserMenu = defineAsyncComponent({
    loader: () => import('./UserMenu.vue'),
    onError: retryLoadOnError,
    hydrate: hydrateOnIdleSafe(2000),
})

const showingNavigationDropdown = ref(false);

// Usar el store compartido del tema - ahora con reactividad garantizada
const { isDark, toggleDark } = ui.theme

/*
function updateDarkState() {
    // Evitar ejecución en SSR
    if (typeof window === 'undefined') return;
    if (isDark.value)
        document.documentElement.setAttribute('data-theme', 'night')
    else
        document.documentElement.setAttribute('data-theme', 'summer')
}
*/

// para un caso especial de tema usando globalSearch
// esto lo hacemos únicamente para el caso muy particular de que globalsearch pueda tambien ponerse en dark mode en la portada
function updateSpecialCaseTheme() {
    if (typeof window === "undefined") return; // desactivado en SSR
    const themePortada = portada.value && nav.scrollY < 300 ? "night" : "";
    //document.querySelector("body").setAttribute("data-theme", themePortada);
}

onMounted(() => {

    window.addEventListener("keydown", handleKey);

    watch(
        () => `${nav.scrollY}+${portada.value}`,
        () => {
            updateSpecialCaseTheme();
        }
    );

    updateSpecialCaseTheme();

});

onBeforeUnmount(() => {
    window.removeEventListener("keydown", handleKey);
});

////////////////////////
// DEV LOGINS

function handleKey(event) {
    if (event.ctrlKey && event.key === "i") {
        // event.preventDefault()
        selectors.developerMode = !selectors.developerMode;
    }
}

////////////////////////////////////////////////////////////////
</script>
