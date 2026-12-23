<?php

namespace App\Http\Controllers\Admin;

use App\Models\Lugar;
use App\Models\LugarImagen;
use App\Traits\CrudContenido;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
use Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
use Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
use Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
use Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanel;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Backpack\ReviseOperation\ReviseOperation;

/**
 * Class LugarCrudController
 *
 * @property-read CrudPanel $crud
 */
class LugarCrudController extends CrudController
{
    use CreateOperation {
        store as traitStore;
    }
    use CrudContenido;
    use DeleteOperation;
    use ListOperation;
    use ReviseOperation;
    use ShowOperation;
    use UpdateOperation {
        update as traitUpdate;
    }

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(Lugar::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/lugar');
        CRUD::setEntityNameStrings('lugar', 'lugares de la galaxia');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     *
     * @return void
     */
    protected function setupListOperation()
    {
        // CRUD::setFromDb(); // set columns from db columns.

        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
        $this->crud->addColumn([
            'name' => 'id',
            'label' => 'id',
            'type' => 'number',
        ]);

        $this->crud->addColumn([
            'name' => 'nombre',
            'label' => 'Nombre',
            'type' => 'text',
        ]);

        $this->crud->addColumn([
            'name' => 'updated_at',
            'label' => 'Modificado',
            'type' => 'datetime',
            // Puedes usar 'datetime' o 'date' según el formato que desees mostrar
        ]);

        $this->crud->addColumn([
            'name' => 'categoria',
            'label' => 'Categoría',
            'type' => 'text',
        ]);

        $this->crud->addColumn([
            'name' => 'visibilidad',
            'label' => 'Estado',
            'type' => 'text',
            'value' => function ($entry) {
                return $entry->visibilidad == 'P' ? '✔️ Publicado' : '⚠️ Borrador';
            },
        ]);
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     *
     * @return void
     */
    protected function setupCreateOperation()
    {
        // $this->crud->setValidation(LugarRequest::class);
        CRUD::setFromDb(); // set fields from db columns.

        /**
         * Fields can be defined using the fluent syntax:
         * - CRUD::field('price')->type('number');
         */
        $folder = $this->getMediaFolder();

        CRUD::field('descripcion')->type('textarea')->attributes(['maxlength' => 400])->hint('descripción corta');

        // CRUD::field('texto')->type('text_tinymce')->attributes(['folder' => $folder]);

        CRUD::field('texto')->type('tiptap_editor')->attributes(['folder' => $folder]);

        CRUD::field('imagen')->type('image_cover')->attributes(['folder' => $folder, 'from' => 'texto'])->after('texto');

        CRUD::field('relacionados')->type('textarea')->hint('slug de otros lugares de la galaxia, separados por comas o saltos de linea. Ejemplo: planeta-agguniom, planeta-albus, etc.')->attributes(['rows' => 4]);

        CRUD::field('libros')->type('textarea')->hint('slug de libros, separados comas o saltos de linea. Ejemplo: los-guias-estelares, el-rayo-sincronizador, ...')->attributes(['rows' => 4]);

        CRUD::field('guias')->type('textarea')->label('Guías estelares')->hint('slug de guías estelares, separados por comas o saltos de línea. Ejemplo: guia-de-los-maestros, ...')->attributes(['rows' => 4])->after('libros');

        CRUD::field('lugar_imagenes')
            ->type('lugar_imagenes')
            ->label('Imágenes del lugar')
            ->attributes(['folder' => $folder])
            ->hint('Imágenes que se mostrarán como tarjetas en la ficha del lugar, con título y descripción opcionales.')
            ->after('guias');

        CRUD::field('visibilidad')->type('visibilidad');
    }

    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     *
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function show($id)
    {
        $lugar = Lugar::find($id);

        return $lugar->visibilidad == 'P' ? redirect("/lugares/$id") : redirect("/lugares/$id?borrador");
    }

    /**
     * Store a newly created resource in the database.
     */
    public function store()
    {
        $this->crud->setRequest($this->crud->validateRequest());

        $req = $this->crud->getRequest();
        $imagenes = $this->extractLugarImagenes($req);

        $this->crud->unsetValidation(); // validation has already been run

        $response = $this->traitStore();

        if ($imagenes !== null && $this->crud->entry) {
            $this->syncLugarImagenes($this->crud->entry, $imagenes);
        }

        return $response;
    }

    /**
     * Update the specified resource in the database.
     */
    public function update()
    {
        $this->crud->setRequest($this->crud->validateRequest());

        $req = $this->crud->getRequest();
        $imagenes = $this->extractLugarImagenes($req);

        $this->crud->unsetValidation();

        $response = $this->traitUpdate();

        if ($imagenes !== null && $this->crud->entry) {
            $this->syncLugarImagenes($this->crud->entry, $imagenes);
        }

        return $response;
    }

    /**
     * Extrae el JSON de imágenes del request y lo elimina para evitar mass assignment.
     * Devuelve null si el campo no viene o si no es un JSON válido (para no borrar imágenes).
     */
    protected function extractLugarImagenes($req): ?array
    {
        if (! $req->exists('lugar_imagenes')) {
            return null;
        }

        $raw = $req->input('lugar_imagenes');
        $req->request->remove('lugar_imagenes');

        if (is_string($raw)) {
            $raw = json_decode($raw, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return null;
            }
        }

        if (! is_array($raw)) {
            return null;
        }

        return $raw;
    }

    /**
     * Sincroniza las imágenes del lugar: actualiza existentes, crea nuevas y elimina las ausentes.
     */
    protected function syncLugarImagenes(Lugar $lugar, array $rows): void
    {
        $normalized = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $imagen = isset($row['imagen']) ? trim((string) $row['imagen']) : '';
            if ($imagen === '') {
                continue;
            }

            $normalized[] = [
                'id' => isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null,
                'titulo' => isset($row['titulo']) && $row['titulo'] !== '' ? (string) $row['titulo'] : null,
                'descripcion' => isset($row['descripcion']) && $row['descripcion'] !== '' ? (string) $row['descripcion'] : null,
                'imagen' => $imagen,
            ];
        }

        $existing = $lugar->imagenes()->get()->keyBy('id');
        $keptIds = [];

        foreach ($normalized as $index => $data) {
            $orden = $index + 1;

            if ($data['id'] && $existing->has($data['id'])) {
                $imagen = $existing->get($data['id']);
                $imagen->fill([
                    'titulo' => $data['titulo'],
                    'descripcion' => $data['descripcion'],
                    'imagen' => $data['imagen'],
                    'orden' => $orden,
                ]);
                $imagen->save();
                $keptIds[] = $imagen->id;
            } else {
                $imagen = $lugar->imagenes()->create([
                    'titulo' => $data['titulo'],
                    'descripcion' => $data['descripcion'],
                    'imagen' => $data['imagen'],
                    'orden' => $orden,
                ]);
                $keptIds[] = $imagen->id;
            }
        }

        LugarImagen::where('lugar_id', $lugar->id)->whereNotIn('id', $keptIds)->delete();
    }
}
