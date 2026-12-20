<?php

/**
 * Script de datos: crea entradas inventadas de temas de filosofía (Pagina con filosofia=1).
 *
 * - Idempotente: si la ruta ya existe (incluso borrada suavemente), la salta.
 * - Usa el modelo Pagina para que disparen los hooks (SEO, Contenido, Scout, atras_ruta...).
 * - Ejecutar: php crear_temas_filosofia.php
 * - Después: php artisan scout:import "App\Models\Pagina"
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pagina;
use Illuminate\Support\Facades\DB;

$temas = [

    // ── Los 4 slugs canónicos que estaban pendientes (ya mapeados en PaginasController::temas) ──

    [
        'titulo' => 'El Salto Cuántico',
        'ruta' => 'salto-cuantico',
        'orden' => 50,
        'descripcion' => 'Qué es el salto cuántico de la consciencia según los Guías Estelares: un cambio de era que comienza dentro de cada persona, sus señales y cómo acompañarlo sin miedo.',
        'palabras_clave' => 'salto cuántico, cambio de era, evolución de la consciencia, rayo sincronizador, plan cósmico, final de ciclo, edad de hierro, edad de oro, transformación interior, despertar, vibración, guías estelares, humanidad, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia.jpg',
        'texto' => <<<MD
## ¿Qué es el salto cuántico?

El salto cuántico es, según las referencias de los Guías Estelares, el cambio de estado que experimenta la consciencia humana al final de un ciclo evolutivo. No se trata de un acontecimiento externo ni de una catástrofe, sino de una transformación interior que después se refleja en nuestra forma de vivir, de relacionarnos y de organizar la sociedad.

Durante mucho tiempo se ha hablado del fin de una era y del comienzo de otra. Para TSEYOR, ese tránsito no es simbólico: responde a un proceso de evolución de la consciencia que la humanidad atraviesa, enlazado con el **Rayo Sincronizador** y con el **Plan Cósmico para la Tierra 1914-2054**.

![](/almacen/medios/paginas/filosofia.jpg)

## Señales del cambio

Las señales no se leen en el cielo, sino en nosotros mismos:

- Una inquietud creciente por comprender el sentido de la vida.
- La pérdida de credibilidad de estructuras basadas en el miedo o en la imposición.
- El interés espontáneo por la meditación, la autoobservación y el servicio.
- La sensación de que algo nuevo está naciendo, sin saber aún cómo nombrarlo.

## Lo que no es

El salto cuántico **no es** una fecha en el calendario, ni un rescate exterior, ni una justificación para dejar de actuar. Los Guías insisten en que nadie puede realizar el trabajo por nosotros: la transformación respeta el libre albedrío y avanza a la velocidad de cada persona.

## Cómo acompañarlo

Acompañar el cambio no significa esperar: significa **observarse**, aquietar el pensamiento recurrente, transformar el propio miedo y practicar la hermandad. La revolución que propone TSEYOR es pacífica y comienza en el pensamiento de cada uno.

También puedes volver a [todos los temas de filosofía](/filosofia/temas) o profundizar en la [biblioteca](/biblioteca).

GRUPO TSEYOR
MD,
    ],

    [
        'titulo' => 'La Especialización',
        'ruta' => 'especializacion',
        'orden' => 60,
        'descripcion' => 'La especialización es el desarrollo consciente de facultades hoy latentes del ser humano, según los Guías Estelares: siempre al servicio del bien común, nunca del beneficio propio.',
        'palabras_clave' => 'especialización, facultades latentes, ser humano atlante, extrapolación del pensamiento, clarividencia, regeneración, consciencia, autodescubrimiento, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia2.jpg',
        'texto' => <<<MD
## Qué significa especializarse

Los Guías Estelares utilizan el término **especialización** para describir el desarrollo consciente de capacidades que el ser humano tiene hoy latentes: la extrapolación del pensamiento, la navegación consciente por otras realidades, la clarividencia o la regeneración del cuerpo.

Especializarse no es, por tanto, "adquirir poderes". Es recordar y ordenar lo que ya somos, de la misma forma que un músico no inventa la música, sino que despierta su oído y su técnica hasta poder expresarla.

![](/almacen/medios/paginas/filosofia2.jpg)

## Facultades latentes

Entre las capacidades mencionadas en las referencias se encuentran:

- **La extrapolación del pensamiento**: comprender más allá del propio pensamiento discursivo.
- **La navegación por otras realidades**: reconocer la dimensión adimensional o interdimensional.
- **La clarividencia y la intuición**: percibir sin necesidad de los sentidos físicos.
- **La regeneración**: colaborar con la recuperación del equilibrio del cuerpo y de la mente.

## La condición ética

La especialización tiene una condición inseparable: el **bien común**. Según los Guías, quien desarrolla estas facultades para sí mismo —para prestigio, poder o provecho— se desvía del camino. El autodescubrimiento auténtico convierte a quien lo vive en un servidor: quien recibe ayuda se prepara también para ayudar.

## El ser humano atlante

La especialización corresponde al camino del **atlante**, el ser humano que "piensa que piensa": aquel que empieza a observar su propio pensamiento y a preguntarse verdaderamente quién es. Sin esa observación previa, las facultades permanecen dormidas.

GRUPO TSEYOR
MD,
    ],

    [
        'titulo' => 'La Retroalimentación',
        'ruta' => 'retroalimentacion',
        'orden' => 70,
        'descripcion' => 'Qué es la retroalimentación en la filosofía de TSEYOR: recibir y ofrecer información sincera para que la hermandad y el autodescubrimiento avancen entre todos.',
        'palabras_clave' => 'retroalimentación, hermandad, sociedades armónicas, sinceridad, servicio, comunicación, autoobservación, grupo, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia_meditacion_cr.png',
        'texto' => <<<MD
## Definición

La **retroalimentación** es el intercambio sincero de información entre personas que caminan juntas: lo que observamos en los demás y lo que los demás observan en nosotros, ofrecido con amor y recibido con humildad.

En la filosofía de TSEYOR, nadie despierta en solitario. La hermandad no es solo compañía: es un laboratorio donde cada persona nos devuelve el reflejo de lo que todavía no vemos de nosotros mismos.

![](/almacen/medios/paginas/filosofia_meditacion_cr.png)

## Cómo se practica

Retroalimentar bien exige unas condiciones sencillas:

- **Sinceridad**: decir lo que se observa, sin adornarlo ni endurecerlo.
- **Oportunidad**: ofrecerlo en el momento adecuado, no cuando la emoción gobierna.
- **Servicio**: la finalidad no es corregir al otro, sino ayudarle a comprender.
- **Escucha**: quien recibe escucha sin justificarse de inmediato y agradece la observación.

## Lo que no es

La retroalimentación no es crítica disfrazada, ni elogio vacío, ni vigilancia del pensamiento ajeno. Tampoco es imponer: cada persona conserva su libre albedrío y decide qué hacer con lo recibido.

## Resultado colectivo

Cuando la retroalimentación fluye, los grupos humanos —los centros, los equipos, las sociedades— dejan de repetir sus errores y aprenden con rapidez. Es uno de los cimientos de las **Sociedades Armónicas**.

GRUPO TSEYOR
MD,
    ],

    [
        'titulo' => 'Los Espejos',
        'ruta' => 'espejos',
        'orden' => 80,
        'descripcion' => 'Los demás son espejos de nosotros mismos: qué nos enseña la molestia ajena según la filosofía de TSEYOR y cómo usar ese reflejo sin culpa.',
        'palabras_clave' => 'espejos, autoobservación, proyección, hermandad, autodescubrimiento, juicio, emociones, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia_planta.png',
        'texto' => <<<MD
## El reflejo

Una de las referencias más prácticas de los Guías Estelares es que **los demás son espejos de nosotros mismos**. Lo que nos molesta, admira o desconcierta de otra persona suele estar informando de algo que vive en nosotros —reconocido o negado—.

![](/almacen/medios/paginas/filosofia_planta.png)

## Qué reflejan

Los espejos más incómodos suelen mostrar:

- **Proyecciones**: aquello que no aceptamos de nosotros mismos y juzgamos en el otro.
- **Miedos**: las actitudes ajenas que nos escandalizan señalan nuestros propios miedos.
- **Deseos**: la admiración intensa hacia alguien puede indicar una parte nuestra por desarrollar.

## Cómo trabajar con el reflejo

Ante una reacción fuerte, la pregunta útil no es "¿qué le pasa a esa persona?", sino "**¿qué me está mostrando esto de mí?**". Observar sin justificar ni rechazar —tal como pide la autoobservación— convierte cada encuentro en material de autodescubrimiento.

## Un límite importante

El espejo no es una acusación. Reconocer algo en uno mismo no implica culpa: implica **oportunidad de comprensión**. Tampoco significa tolerar daños ni confundir reflexión con resignación. La paz interior y la justicia caminan juntas.

GRUPO TSEYOR
MD,
    ],

    // ── Temas inventados adicionales (caen en el grupo "Otros temas" del mapa del controlador) ──

    [
        'titulo' => 'El Juul: el rayo de luz',
        'ruta' => 'el-juul',
        'orden' => 90,
        'descripcion' => 'El Juul, palabra maya que significa "rayo de luz": la energía vinculada al despertar de la consciencia que transmiten los Guías Estelares y cómo se utiliza en TSEYOR.',
        'palabras_clave' => 'juul, rayo de luz, maya, despertar, consciencia, meditación, interiorización, herramientas, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia_meditacion.png',
        'texto' => <<<MD
## Una palabra maya

**Juul** es una palabra maya que significa "rayo de luz". Los Guías Estelares la emplean para designar una energía vinculada al despertar de la consciencia, y TSEYOR la utiliza como una de las herramientas de interiorización transmitidas en sus referencias.

![](/almacen/medios/paginas/filosofia_meditacion.png)

## Cómo se utiliza

El Juul no es una técnica compleja ni un ritual: es una ayuda para **aquietar el pensamiento recurrente** y abrir una puerta hacia la consciencia profunda. Se puede trabajar con él en meditación, en contemplación silenciosa o como símbolo de apoyo en momentos de duda.

## Qué no es

El Juul no sustituye al trabajo personal. Ninguna energía exterior despierta por nosotros: su función es favorecer las condiciones, como el rayo que ilumina un camino que cada uno ha de recorrer. La transformación sigue exigiendo **autoobservación, sinceridad y ejemplo**.

## Relación con el Rayo Sincronizador

Puede decirse que el Juul es una expresión pequeña —íntima, personal— de la misma luz que el **Rayo Sincronizador** anuncia a escala de la humanidad. Lo que ocurre en el cosmos y lo que ocurre en nuestra interiorización son un solo proceso.

GRUPO TSEYOR
MD,
    ],

    [
        'titulo' => 'El Paréntesis de la realidad',
        'ruta' => 'el-parentesis',
        'orden' => 100,
        'descripcion' => 'Vivimos en un paréntesis de realidad limitada: la metáfora de los Guías Estelares sobre lo que olvidamos al nacer y cómo recordar quiénes somos.',
        'palabras_clave' => 'paréntesis, realidad limitada, dimensión adimensional, interdimensionalidad, sueño, intuición, inspiración, autodescubrimiento, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia.jpg',
        'texto' => <<<MD
## La metáfora del paréntesis

Según las referencias de los Guías Estelares, vivimos temporalmente en un escenario de realidad limitada: un **paréntesis** en el que hemos olvidado nuestra auténtica naturaleza. El mundo visible sería solamente una parte de la realidad.

Junto a él existe una dimensión adimensional —o interdimensional— a la que accedemos de manera todavía inconsciente: durante el sueño, la intuición, la inspiración o determinados estados de consciencia.

![](/almacen/medios/paginas/filosofia.jpg)

## Recordar en lugar de creer

El despertar no consiste en aceptar la metáfora, sino en **comprobarla** desde la experiencia: reconocer que el pensamiento tiene más espacio del que creemos, que la intuición informa y que el sueño es también una forma de habitar otras realidades.

## Un equilibrio necesario

El paréntesis no es una prisión ni una ilusión despreciable. Es el escenario donde el ser humano aprende, sirve y ama con libertad. Recordar lo que somos no significa huir de la vida cotidiana, sino vivirla con otra profundidad —y ayudar a que otros hagan lo mismo—.

GRUPO TSEYOR
MD,
    ],

    [
        'titulo' => 'La Extrapolación del Pensamiento',
        'ruta' => 'la-extrapolacion-del-pensamiento',
        'orden' => 110,
        'descripcion' => 'La extrapolación del pensamiento es una facultad latente del ser humano: comprender más allá del pensamiento discursivo. Qué es, cómo se favorece y para qué sirve.',
        'palabras_clave' => 'extrapolación, pensamiento, facultades latentes, comprensión directa, meditación, interiorización, autoobservación, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia2.jpg',
        'texto' => <<<MD
## Más allá del pensamiento

La **extrapolación del pensamiento** es la capacidad de comprender algo sin pasar por el razonamiento paso a paso: una forma de salto comprensivo que el ser humano tiene latente y que comienza a despertar con la observación y la quietud.

No es imaginación ni deseo: es una forma superior de **conocimiento directo**, que los Guías Estelares mencionan entre las capacidades de la nueva consciencia.

![](/almacen/medios/paginas/filosofia2.jpg)

## Cómo se favorece

La extrapolación no se fuerza; se favorece:

- **Aquietando el pensamiento recurrente** mediante la meditación o la contemplación.
- **Observando sin juzgar** las ideas que surgen intactas, sin prisa por nombrarlas.
- **Sosteniendo una pregunta** con sinceridad, en lugar de buscar una respuesta inmediata.

## Para qué sirve

Sirve para comprender realidades complejas —la propia vida, el momento de cambio que vive la humanidad— y para servir mejor: quien extrapola con humildad encuentra respuestas que el análisis por sí solo no alcanza.

## Una advertencia

Como toda facultad, la extrapolación puede usarse para engrandecer el ego o para confundir intuición con deseos. El antídoto es siempre el mismo: **verificar con la experiencia, compartir con la hermandad y permanecer al servicio**.

GRUPO TSEYOR
MD,
    ],

    [
        'titulo' => 'El Plan Cósmico para la Tierra (1914-2054)',
        'ruta' => 'el-plan-cosmico',
        'orden' => 120,
        'descripcion' => 'Qué es el Plan Cósmico para la Tierra 1914-2054 según los Guías Estelares: un ciclo de 140 años de transformación de la consciencia y el papel que nos corresponde.',
        'palabras_clave' => 'plan cósmico, 1914, 2054, ciclo, cambio de era, rayo sincronizador, humanidad, evolución, libre albedrío, guías estelares, tseyor',
        'imagen' => '/almacen/medios/paginas/filosofia_meditacion_cr.png',
        'texto' => <<<MD
## Un ciclo de 140 años

Las referencias de los Guías Estelares hablan de un **Plan Cósmico para la Tierra** que se desarrolla entre 1914 y 2054: un ciclo de 140 años de transformación de la consciencia humana y de la propia vida del planeta.

No es un destino impuesto. El plan marca un cauce —como la corriente de un río—, pero dentro de él cada persona y cada pueblo conserva su **libre albedrío** para acompañarlo o retrasarlo.

![](/almacen/medios/paginas/filosofia_meditacion_cr.png)

## Etapas del ciclo

Aunque las fronteras de un proceso así no son líneas abruptas, las referencias distinguen momentos reconocibles:

- **El final de una era**: estructuras viejas —basadas en el miedo, la imposición o la explotación— pierden credibilidad.
- **La siembra de la nueva consciencia**: llega información, herramientas y referencias para el despertar, como el **Rayo Sincronizador**.
- **El florecimiento**: la transformación interior se manifiesta en hermandad, en servicio y en nuevas formas de convivencia.

## Qué nos corresponde

No podemos elegir la época en que vivimos, pero sí cómo la vivimos. Al plan no se asiste: se **participa**, desde la interiorización, el ejemplo pacífico y el trabajo cotidiano. Quien transforma su pensamiento ya está colaborando con él.

GRUPO TSEYOR
MD,
    ],

];

echo "== Creación de temas de filosofía (entradas inventadas) ==\n";
echo count($temas) . " entradas preparadas.\n\n";

DB::beginTransaction();

try {
    $creadas = 0;
    $saltadas = [];

    foreach ($temas as $t) {
        $existe = Pagina::withTrashed()->where('ruta', $t['ruta'])->exists();
        if ($existe) {
            $saltadas[] = $t['ruta'];
            continue;
        }

        Pagina::create([
            'titulo' => $t['titulo'],
            'ruta' => $t['ruta'],
            'atras_ruta' => 'filosofia/temas',
            'atras_texto' => 'Todos los temas',
            'descripcion' => $t['descripcion'],
            'texto' => $t['texto'],
            'descubre' => true,
            'filosofia' => true,
            'orden' => $t['orden'],
            'palabras_clave' => $t['palabras_clave'],
            'imagen' => $t['imagen'],
            'visibilidad' => 'P',
        ]);

        $creadas++;
        echo "  creada: {$t['ruta']} (orden {$t['orden']})\n";
    }

    DB::commit();

    echo "\nCreadas: $creadas.\n";
    echo 'Saltadas (ya existían): '.(count($saltadas) ? implode(', ', $saltadas) : 'ninguna')."\n";
} catch (\Throwable $e) {
    DB::rollBack();
    echo 'ERROR: '.get_class($e).': '.$e->getMessage()."\n";
    exit(1);
}

// ── Verificación rápida ──
$total = DB::table('paginas')->where('filosofia', 1)->where('visibilidad', 'P')->count();
echo "\nTotal paginas filosofia=1 y visibles: $total\n";

foreach (['las-sociedades-armonicas', 'la-autoobservacion'] as $s) {
    $n = DB::table('paginas')->where('ruta', $s)->count();
    echo "nota: $s => ".($n ? 'EXISTE en DB local' : 'NO existe en DB local')."\n";
}
