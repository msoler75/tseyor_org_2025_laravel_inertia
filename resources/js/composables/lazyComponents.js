// Utilidades de resiliencia para componentes asíncronos con hidratación
// diferida (ver NavBar.vue y AppLayout.vue).

/**
 * Como hydrateOnIdle de Vue, pero con fallback para navegadores sin
 * requestIdleCallback (Safari <16.4): en vez de lanzar una excepción en
 * fase de hidratación y dejar el componente muerto, hidrata en el siguiente
 * tick (pierde la diferida, pero el componente queda funcional).
 *
 * @param {number} timeout máximo de espera en ms antes de hidratar
 * @returns {(performHydrate: () => void) => () => void} estrategia con teardown
 */
export function hydrateOnIdleSafe(timeout = 2000) {
    return (performHydrate) => {
        if (typeof requestIdleCallback === 'function') {
            const id = requestIdleCallback(performHydrate, { timeout })
            return () => cancelIdleCallback(id)
        }
        const id = setTimeout(performHydrate, 0)
        return () => clearTimeout(id)
    }
}

/**
 * onError para defineAsyncComponent: reintenta la descarga del chunk hasta
 *3 veces (fallos transitorios de red) antes de rendirse. Tras fail() el
 * DOM SSR permanece visible — igual que sin onError — solo se añaden
 * reintentos. attempts llega como retries+1 (el primer fallo es1).
 */
export function retryLoadOnError(error, retry, fail, attempts) {
    if (attempts <= 3) {
        retry()
    } else {
        fail()
    }
}
