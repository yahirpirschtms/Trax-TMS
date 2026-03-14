<?php

namespace App\Http\Controllers;

use App\Services\TraxPlanoProcessor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BillingBlockController extends Controller
{
    // Columnas a mostrar en la tabla de previsualización [índice => etiqueta]
    private const PREVIEW_COLS = [
        5  => 'Bill of Lading',
        6  => 'Purchase Order',
        47 => 'Consignee',
        49 => 'Address 1',
        50 => 'Address 2',
        51 => 'City',
        52 => 'State',
        53 => 'Zip/Postal Code',
        55 => 'Service Level',
        57 => 'Equipment',
        60 => 'Pieces',
        85 => 'Freight Charge',
    ];

    public function __construct(private TraxPlanoProcessor $processor) {}

    public function index()
    {
        $stateOptions = $this->processor->getStateOptions();
        return view('billing-block.index', compact('stateOptions'));
    }

    /**
     * Recibe el archivo Excel, lo procesa y retorna JSON con datos de previsualización.
     * Guarda el resultado completo en un archivo temporal para la exportación posterior.
     */
    public function processApi(Request $request): JsonResponse
    {
        $request->validate([
            'archivo' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:40960'],
        ]);

        try {
            $salida = $this->processor->processToData(
                $request->file('archivo')->getRealPath()
            );

            // Guardar datos en archivo temporal en vez de sesión (evita max_allowed_packet)
            $sessionKey = Str::uuid()->toString();
            $tempPath   = $this->tempFilePath($sessionKey);
            $tempDir    = dirname($tempPath);
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }
            file_put_contents($tempPath, serialize($salida));

            // Guardar solo la referencia en sesión
            session(["billing_block_key_{$sessionKey}" => true]);

            $preview     = [];
            $cityFlags   = [];
            $cityOptions = [];
            $zipFlags    = [];
            $zipInfo     = [];

            foreach ($salida as $i => $row) {
                $out = [];
                foreach (self::PREVIEW_COLS as $idx => $label) {
                    $out[$idx] = $row[$idx] ?? null;
                }
                $preview[]    = $out;
                $cityFlags[]  = $row['_city_flag'] ?? 'exception';
                if (!empty($row['_city_options'])) {
                    $cityOptions[$i] = $row['_city_options'];
                }
                $zipFlags[]  = $row['_zip_flag'] ?? 'empty';
                if (!empty($row['_zip_info'])) {
                    $zipInfo[$i] = $row['_zip_info'];
                }
            }

            return response()->json([
                'ok'           => true,
                'session_key'  => $sessionKey,
                'row_count'    => count($salida),
                'col_keys'     => array_keys(self::PREVIEW_COLS),
                'headers'      => array_values(self::PREVIEW_COLS),
                'rows'         => array_values($preview),
                'city_flags'   => $cityFlags,
                'city_options' => $cityOptions,
                'zip_flags'    => $zipFlags,
                'zip_info'     => $zipInfo,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    /**
     * Exporta a Excel las filas seleccionadas por el usuario.
     */
    public function export(Request $request)
    {
        $request->validate([
            'session_key' => ['required', 'string'],
            'selected'    => ['required', 'array', 'min:1'],
            'selected.*'  => ['integer', 'min:0'],
        ]);

        $key      = $request->input('session_key');
        $tempPath = $this->tempFilePath($key);

        if (!session("billing_block_key_{$key}") || !file_exists($tempPath)) {
            return response()->json(['ok' => false, 'error' => 'La sesión expiró. Por favor vuelve a subir el archivo.'], 422);
        }

        $salida = unserialize(file_get_contents($tempPath));

        // Aplicar overrides de edición manual del usuario
        if ($request->filled('overrides')) {
            $overrides = json_decode($request->input('overrides'), true) ?? [];
            foreach ($overrides as $rowIdx => $colChanges) {
                if (isset($salida[(int) $rowIdx])) {
                    foreach ($colChanges as $colKey => $newValue) {
                        $salida[(int) $rowIdx][(int) $colKey] = $newValue;
                    }
                }
            }
        }

        $selected = $request->input('selected', []);
        $filtered = array_values(
            array_intersect_key($salida, array_flip($selected))
        );

        $outputDir = storage_path('app/billing-block/output');

        try {
            $result = $this->processor->exportFromData($filtered, $outputDir);

            return response()->download(
                $result['path'],
                $result['filename'],
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
            )->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => 'Error al exportar: ' . $e->getMessage()], 422);
        }
    }

    /**
     * Busca códigos postales en codigos_postales_trax por query (CP o nombre).
     */
    public function zipSearch(Request $request): JsonResponse
    {
        $q = trim($request->input('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = DB::connection('mysql_shared')
            ->table('codigos_postales_trax')
            ->where('status', '1')
            ->where(function ($query) use ($q) {
                $query->where('codigo_postal', 'like', "{$q}%")
                      ->orWhere('asentamiento', 'like', "%{$q}%")
                      ->orWhere('ciudad', 'like', "%{$q}%")
                      ->orWhere('municipio', 'like', "%{$q}%");
            })
            ->select('codigo_postal', 'estado', 'municipio', 'ciudad', 'tipo_de_asentamiento', 'asentamiento')
            ->orderBy('codigo_postal')
            ->limit(100)
            ->get();

        return response()->json($results);
    }

    /**
     * Retorna info agrupada de un código postal específico.
     */
    public function zipLookup(Request $request): JsonResponse
    {
        $zip = trim($request->input('zip', ''));
        if ($zip === '') {
            return response()->json([]);
        }

        $results = DB::connection('mysql_shared')
            ->table('codigos_postales_trax')
            ->where('status', '1')
            ->where('codigo_postal', $zip)
            ->select('codigo_postal', 'estado', 'municipio', 'ciudad', 'tipo_de_asentamiento', 'asentamiento')
            ->orderBy('estado')
            ->orderBy('ciudad')
            ->orderBy('asentamiento')
            ->get();

        return response()->json($results);
    }

    /**
     * Ruta del archivo temporal para los datos procesados.
     */
    private function tempFilePath(string $key): string
    {
        return storage_path("app/billing-block/temp/{$key}.dat");
    }
}
