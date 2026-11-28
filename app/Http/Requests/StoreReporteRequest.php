<?php

namespace App\Http\Requests;

use App\Support\RegionArequipa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validación en el servidor del formulario público de reportes.
 * La validación del navegador ayuda al usuario, pero no sustituye a esta.
 */
class StoreReporteRequest extends FormRequest
{
    /** El formulario es público: no requiere cuenta. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $l = config('arequipa.limites');

        return [
            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')->where('activa', true),
            ],
            'descripcion' => ['required', 'string', 'min:10', 'max:500'],
            'latitud' => ['required', 'numeric', "between:{$l['lat_min']},{$l['lat_max']}"],
            'longitud' => ['required', 'numeric', "between:{$l['lng_min']},{$l['lng_max']}"],
            // Distrito elegido en la lista (código de ubigeo de la región, opcional).
            'ubigeo' => ['nullable', 'string', 'size:6', 'regex:/^04\d{4}$/'],
            // Evidencia opcional: solo imágenes JPG/PNG de hasta 2 MB.
            'evidencia' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoría',
            'descripcion' => 'descripción',
            'latitud' => 'ubicación',
            'longitud' => 'ubicación',
            'evidencia' => 'fotografía',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'descripcion.min' => 'Describe lo ocurrido con al menos :min caracteres.',
            'descripcion.max' => 'La descripción no puede superar los :max caracteres.',
            'categoria_id.exists' => 'Elige una categoría válida.',
            'latitud.between' => 'La ubicación debe estar dentro de la región Arequipa.',
            'longitud.between' => 'La ubicación debe estar dentro de la región Arequipa.',
            'ubigeo.*' => 'Elige un distrito de la lista.',
            'evidencia.image' => 'El archivo debe ser una imagen.',
            'evidencia.mimes' => 'Solo se permiten imágenes JPG o PNG.',
            'evidencia.max' => 'La fotografía no puede superar los 2 MB.',
        ];
    }

    /**
     * El rectángulo de config/arequipa.php es solo un primer filtro: aquí se
     * comprueba que el punto esté realmente dentro de los distritos de la
     * región Arequipa (y no en Puno, Moquegua o Ica, que también caben en él).
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['latitud', 'longitud'])) {
                    return;
                }

                if (! RegionArequipa::contiene((float) $this->input('latitud'), (float) $this->input('longitud'))) {
                    $validator->errors()->add('latitud', 'La ubicación debe estar dentro de la región Arequipa.');
                }
            },
        ];
    }
}
