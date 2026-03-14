<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TraxPlanoProcessor
{
    // Encabezados fijos (fila 1) del archivo de salida
    private array $staticHeaders = [
        'Interline Carrier Code (SCAC)', 'Account Number', 'Invoice Date ',
        'Invoice Number', 'Invoice Amount', 'Bill of Lading', 'Purchase Order Number',
        "Additional PO#'s ", 'Reference Number', "Additional Reference #'s",
        'Quote Number', 'Load Number', 'Tracking Number', 'Billing Currency',
        'Paying Currency', 'Exchange Rate', 'Customer VAT Registration No.',
        'Carrier VAT Registration No. ', 'GST Tax Registration Number', 'UUID',
        'HST Tax Registration Number', 'Bill Type Ref', 'Inco Terms',
        'Remit To - Company', 'Remit To - Name', 'Remit To - Address 1',
        'Remit To - Address 2', 'Remit To - City', 'Remit To - State/Province',
        'Remit To - Zip/Postal Code', 'Remit To - Country', 'Bill To - Company',
        'Bill To - Name', 'Bill To - Address 1', 'Bill To - Address 2',
        'Bill To - City', 'Bill To - State/Province', 'Bill To Zip/Postal Code',
        'Bill To - Country', 'Shipper - Company', 'Shipper - Name',
        'Shipper - Address 1', 'Shipper - Address 2', 'Shipper - City',
        'Shipper - State/Province', 'Shipper - Zip/Postal Code', 'Shipper - Country',
        'Consignee - Company', 'Consignee - Name', 'Consignee - Address 1',
        'Consignee - Address 2', 'Consignee - City', 'Consignee - State/Province',
        'Consignee - Zip/Postal Code', 'Consignee - Country', 'Service Level',
        'Ship Date', 'Equipment Type', 'Commodity Code (NMFC)', 'Freight Class',
        'Pieces', 'Package Code Ref', 'Declared Value', 'Miles', 'Bill Volume',
        'Bill Weight', 'Ship Volume', 'Ship Weight', 'Volume Unit of Measure',
        'Weight Unit of Measure', 'Zone Code', 'Tariff Number', 'Rate Scale',
        'ASN Number', 'Sales Order Number', 'SN Number', 'Tractor Number',
        'Trailer Number', 'Appointment Date/Time', 'Delivery Date', 'Signature',
        'Time In', 'Time Out', 'Transit Days', 'Shipment Total', 'Freight Charge',
        'Fuel Surcharge',
        // Charge groups 1-12 (cols 88-135)
        'Charge Code 1', 'Charge Description 1', 'Charge Amount 1', 'Charge Quantity/UOM 1',
        'Charge Code 2', 'Charge Description 2', 'Charge Amount 2', 'Charge Quantity/UOM 2',
        'Charge Code 3', 'Charge Description 3', 'Charge Amount 3', 'Charge Quantity/UOM 3',
        'Charge Code 4', 'Charge Description 4', 'Charge Amount 4', 'Charge Quantity/UOM 4',
        'Charge Code 5', 'Charge Description 5', 'Charge Amount 5', 'Charge Quantity/UOM 5',
        'Charge Code 6', 'Charge Description 6', 'Charge Amount 6', 'Charge Quantity/UOM 6',
        'Charge Code 7', 'Charge Description 7', 'Charge Amount 7', 'Charge Quantity/UOM 7',
        'Charge Code 8', 'Charge Description 8', 'Charge Amount 8', 'Charge Quantity/UOM 8',
        'Charge Code 9', 'Charge Description 9', 'Charge Amount 9', 'Charge Quantity/UOM 9',
        'Charge Code 10', 'Charge Description 10', 'Charge Amount 10', 'Charge Quantity/UOM 10',
        'Charge Code 11', 'Charge Description 11', 'Charge Amount 11', 'Charge Quantity/UOM 11',
        'Charge Code 12', 'Charge Description 12', 'Charge Amount 12', 'Charge Quantity/UOM 12',
    ];

    // Valores constantes de fila 2 (índice 0 = columna 1)
    private array $staticValues = [
        0  => '4ESC',
        1  => 'GPOESCDOM ',
        13 => 'MXN',
        14 => 'MXN',
        21 => 'PP',
        23 => 'Grupo Escalante Agencias Aduanales, S.C.',
        25 => 'Norte 196 No. 685 BIS',
        27 => 'CMX',
        28 => 'CMX',
        29 => 15510,
        31 => 'DELL MEXICO, S.A. DE C.V.',
        33 => 'JAVIER BARROS SIERRA 540 - PISO 10',
        34 => 'Col. LOMAS DE SANTA FE',
        35 => 'CMX',
        36 => 'CMX',
        37 => '01219',
        39 => 'Grupo Escalante Agencias Aduanales, S.C.',
        41 => 'Norte 196 No. 685 BIS',
        43 => 'Mexico City',
        44 => 'CMX',
        45 => 15510,
        61 => 'CTN',
    ];

    /**
     * Procesa el archivo y retorna el array de filas de salida (sin exportar a Excel).
     * Cada fila puede contener las claves string '_city_flag' y '_city_options'
     * con metadatos de resolución de ciudad (solo para frontend, se omiten al exportar).
     */
    public function processToData(string $inputPath): array
    {
        $entrada = $this->loadEntrada($inputPath);
        $salida  = $this->buildSalida($entrada);
        $salida  = $this->applyCityResolution($salida);
        return $this->applyZipValidation($salida);
    }

    /**
     * Exporta un array de filas de salida a .xlsx y retorna la ruta del archivo.
     *
     * @param  array   $salida          Filas de salida (del processToData)
     * @param  string  $outputDir       Carpeta donde guardar el resultado
     * @return array{path: string, filename: string, rows: int}
     */
    public function exportFromData(array $salida, string $outputDir): array
    {
        return $this->exportSalida($salida, $outputDir);
    }

    /**
     * Flujo completo: procesa el archivo y retorna la ruta del .xlsx generado.
     */
    public function process(string $inputPath, string $outputDir): array
    {
        $salida = $this->processToData($inputPath);
        return $this->exportSalida($salida, $outputDir);
    }

    // ── PASO 1: Cargar y normalizar el archivo de entrada ─────────────────────

    private function loadEntrada(string $path): array
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);    // omitir estilos, formatos y cálculos de fórmulas
        $reader->setReadEmptyCells(false); // omitir celdas vacías
        $spreadsheet = $reader->load($path);
        $ws = $spreadsheet->getActiveSheet();
        $rows = $ws->toArray(null, false, false, false); // sin fórmulas ni formato

        if (empty($rows)) {
            throw new \RuntimeException('El archivo de entrada está vacío.');
        }

        array_shift($rows); // descartar fila de encabezados
        $processed = [];

        foreach ($rows as $row) {
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
                continue;
            }
            $colJ = $row[9] ?? null;
            if ($colJ !== null && str_contains((string) $colJ, ',')) {
                $commaPos = strpos((string) $colJ, ',');
                $row[9] = substr((string) $colJ, $commaPos + 1);
            }
            $processed[] = $row;
        }

        // Liberar el spreadsheet de entrada de memoria
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet, $rows);

        return $processed;
    }

    // ── PASO 2: Lógica principal ───────────────────────────────────────────────

    /**
     * Elimina acentos y convierte a minúsculas para comparación normalizada.
     * \p{M} cubre diacríticos combinatorios (NFD) y strtr cubre formas precompuestas (NFC).
     */
    private function normalize(string $str): string
    {
        $str = trim(mb_strtolower($str, 'UTF-8'));
        $str = preg_replace('/\p{M}/u', '', $str);
        return strtr($str, [
            'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n',
            'à'=>'a','è'=>'e','ì'=>'i','ò'=>'o','ù'=>'u',
            'â'=>'a','ê'=>'e','î'=>'i','ô'=>'o','û'=>'u',
        ]);
    }

    /**
     * Carga el catálogo CITY_STATE_OVERRIDE_TRAX como [ciudad_normalizada => acronimo].
     * Cada registro: gntc_description = nombre de ciudad, gntc_value = acrónimo de estado.
     */
    private function loadCityStateOverrides(): array
    {
        $rows = DB::connection('mysql_shared')
            ->table('generic_catalogs')
            ->where('gntc_group', 'CITY_STATE_OVERRIDE_TRAX')
            ->where('gntc_status', 1)
            ->pluck('gntc_value', 'gntc_description')
            ->toArray();

        $normalized = [];
        foreach ($rows as $desc => $value) {
            $normalized[$this->normalize($desc)] = $value;
        }
        return $normalized;
    }

    /**
     * Carga el catálogo STATE_CODE_TRAX como [nombre_normalizado => acronimo].
     */
    private function loadStateCodes(): array
    {
        $rows = DB::connection('mysql_shared')
            ->table('generic_catalogs')
            ->where('gntc_group', 'STATE_CODE_TRAX')
            ->where('gntc_status', 1)
            ->pluck('gntc_value', 'gntc_description')
            ->toArray();

        $normalized = [];
        foreach ($rows as $desc => $value) {
            $normalized[$this->normalize($desc)] = $value;
        }
        return $normalized;
    }

    private function buildSalida(array $entrada): array
    {
        $salida            = [];
        $total             = count($entrada);
        $stateCodes        = $this->loadStateCodes();
        $cityStateOverrides = $this->loadCityStateOverrides();

        for ($x = 0; $x < $total; $x++) {
            $row      = $entrada[$x];
            $prevRow  = $x > 0 ? $entrada[$x - 1] : null;

            $currentAcuse = $row[0] ?? '';
            $prevAcuse    = $prevRow[0] ?? '';

            if ($currentAcuse !== '' && $currentAcuse !== $prevAcuse) {

                $y = $x + 1;
                while ($y < $total) {
                    if (($entrada[$y][0] ?? '') !== ($entrada[$y - 1][0] ?? '') && $currentAcuse !== '') {
                        break;
                    }
                    $y++;
                }

                $salidaRow = $this->buildStaticRow();

                $salidaRow[5]  = $row[0];
                $salidaRow[6]  = $row[2];
                $salidaRow[12] = $row[0];
                $salidaRow[74] = $row[2];
                $salidaRow[47] = $row[27];

                $country = $row[28] ?? null;
                $salidaRow[30] = $country;
                $salidaRow[38] = $country;
                $salidaRow[46] = $country;
                $salidaRow[54] = $country;

                $salidaRow[49] = $row[26] ?? null;
                $salidaRow[51] = $row[25] ?? null;
                $salidaRow[53] = $row[23] ?? null;

                $rawState = $row[24] ?? null;
                if ($rawState !== null) {
                    $salidaRow[52] = $stateCodes[$this->normalize((string) $rawState)] ?? $rawState;
                }

                // Overrides ciudad→estado desde generic_catalogs (CITY_STATE_OVERRIDE_TRAX)
                $rawCity = $row[25] ?? null;
                if ($rawCity !== null) {
                    $overrideAcronimo = $cityStateOverrides[$this->normalize((string) $rawCity)] ?? null;
                    if ($overrideAcronimo !== null) {
                        $salidaRow[52] = $overrideAcronimo;
                    }
                }

                $b400      = false;
                $colOffset = 87;
                $montos    = 0.0;

                for ($z = $x; $z < $y; $z++) {
                    $zRow       = $entrada[$z];
                    $chargeCode = $zRow[22] ?? null;
                    $montos    += (float) ($zRow[14] ?? 0);

                    if ($chargeCode == 400) {
                        $b400 = true;
                        $salidaRow[55] = $zRow[20] ?? null;
                        $salidaRow[57] = $zRow[21] ?? null;
                        $salidaRow[60] = $zRow[13] ?? null;
                        $salidaRow[85] = $zRow[14] ?? null;
                    } else {
                        $desc = $zRow[9] ?? null;
                        $qty  = $zRow[13] ?? null;

                        $specialDescs = ['Taxis', 'Air tickets expenses', 'Buses Tickets & Transportation Expenses'];
                        if (in_array($desc, $specialDescs, true)) {
                            $qty = ($zRow[12] ?? 0) * ($zRow[13] ?? 0);
                        }

                        $salidaRow[$colOffset]     = $chargeCode;
                        $salidaRow[$colOffset + 1] = $desc;
                        $salidaRow[$colOffset + 2] = round((float) ($zRow[14] ?? 0), 2);
                        $salidaRow[$colOffset + 3] = $qty;

                        $colOffset += 4;
                    }
                }

                $salidaRow[$colOffset]     = 750;
                $salidaRow[$colOffset + 1] = 'VAT';
                $salidaRow[$colOffset + 2] = round($montos * 0.16, 2);
                $salidaRow[$colOffset + 3] = 1;

                if (!$b400) {
                    $salidaRow[55] = $row[20] ?? null;
                    $salidaRow[57] = $row[21] ?? null;
                    $salidaRow[60] = $row[13] ?? null;
                }

                $zip = (string) ($salidaRow[53] ?? '');
                if ($zip !== '' && strlen($zip) < 5) {
                    $salidaRow[53] = str_pad($zip, 5, '0', STR_PAD_LEFT);
                }

                $chargeDesc1 = (string) ($salidaRow[88] ?? '');
                if (str_starts_with($chargeDesc1, 'Cross')) {
                    $maxVal = max((int) ($salidaRow[60] ?? 0), (int) ($salidaRow[90] ?? 0));
                    $salidaRow[60] = $maxVal;
                    $salidaRow[90] = $maxVal;
                }

                $salida[] = $salidaRow;
            }
        }

        return $salida;
    }

    // ── PASO 3: Exportar a .xlsx ───────────────────────────────────────────────

    private function exportSalida(array $salida, string $outputDir): array
    {
        if (empty($salida)) {
            throw new \RuntimeException('No se generaron filas de salida. Verifica el archivo de entrada.');
        }

        $spreadsheet = new Spreadsheet();
        $ws = $spreadsheet->getActiveSheet();
        $ws->setTitle('Salida');

        $ws->fromArray([$this->staticHeaders], null, 'A1');

        // Aplicar estilo a la fila de encabezados (igual que la macro)
        $lastHeaderCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($this->staticHeaders));
        $ws->getStyle('A1:' . $lastHeaderCol . '1')->applyFromArray([
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
            ],
        ]);

        // Recortar nulls del final de cada fila antes de escribir.
        // Se filtran claves string (_city_flag, _city_options) que solo son metadatos de frontend.
        // (reduce de 150 a ~92 iteraciones por fila en PhpSpreadsheet)
        $trimmedSalida = array_map(function (array $row): array {
            $numericRow = array_filter($row, fn($k) => is_int($k), ARRAY_FILTER_USE_KEY);
            $last = -1;
            foreach ($numericRow as $i => $v) {
                if ($v !== null && $v !== '') $last = $i;
            }
            return $last >= 0 ? array_slice($numericRow, 0, $last + 1) : [];
        }, $salida);

        $ws->fromArray($trimmedSalida, null, 'A2');
        unset($trimmedSalida); // liberar memoria

        $fileName = $salida[0][5] ?? 'salida_' . date('Ymd_His');
        $fileName = $this->sanitizeFilename((string) $fileName);

        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        $outputPath = rtrim($outputDir, '/') . '/' . $fileName . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false); // no recalcular fórmulas al guardar
        $writer->save($outputPath);

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet); // liberar memoria del objeto

        return [
            'path'     => $outputPath,
            'filename' => $fileName . '.xlsx',
            'rows'     => count($salida),
        ];
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Carga ciudades_costos_trax en memoria como:
     *   [ '1234.5600' => [ ['city'=>'...','equipment'=>'...','service'=>'...'], ... ] ]
     */
    private function loadCiudadesCostos(): array
    {
        $rows = DB::connection('mysql_shared')
            ->select('SELECT rate, destination_city, equipment_type, service_code FROM ciudades_costos_trax WHERE rate IS NOT NULL');

        $map = [];
        foreach ($rows as $r) {
            $key        = number_format((float) $r->rate, 4, '.', '');
            $map[$key][] = [
                'city'      => $r->destination_city,
                'equipment' => (string) ($r->equipment_type ?? ''),
                'service'   => (string) ($r->service_code   ?? ''),
            ];
        }
        return $map;
    }

    /**
     * Recorre las filas de salida y asigna la ciudad de destino según ciudades_costos_trax.
     *
     * Lógica fill-down:
     *  - Fila con Freight Charge (col 85 > 0) → ancla: busca en catálogo por rate,
     *    luego estrecha por equipment+service. Si resultado único → resuelto; si múltiple → ambiguo.
     *  - Fila sin Freight Charge + mismo estado que ancla → hereda ciudad.
     *  - Cualquier otro caso → excepción (mantiene ciudad original del input).
     *
     * Agrega a cada fila las claves string '_city_flag' y '_city_options' (solo metadatos).
     */
    private function applyCityResolution(array $salida): array
    {
        $lookup         = $this->loadCiudadesCostos();
        $anchorCity     = null;
        $anchorState    = null;
        $anchorResolved = false;

        foreach ($salida as &$row) {
            $freight   = $row[85] ?? null;
            $state     = (string) ($row[52] ?? '');
            $equipment = (string) ($row[57] ?? '');
            $service   = (string) ($row[55] ?? '');

            if ($freight !== null && (float) $freight > 0) {
                $rateKey    = number_format((float) $freight, 4, '.', '');
                $candidates = $lookup[$rateKey] ?? [];

                if (empty($candidates)) {
                    $row['_city_flag'] = 'not-found';
                    $anchorResolved    = false;
                } else {
                    // Intentar estrechar por equipment + service
                    $narrowed = array_values(array_filter($candidates, fn($c) =>
                        strcasecmp($c['equipment'], $equipment) === 0 &&
                        strcasecmp($c['service'],   $service)   === 0
                    ));
                    if (empty($narrowed)) {
                        $narrowed = $candidates; // fallback: solo por rate
                    }

                    $uniqueCities = array_values(array_unique(array_column($narrowed, 'city')));

                    if (count($uniqueCities) === 1) {
                        $row[51]           = $uniqueCities[0];
                        $row['_city_flag'] = 'resolved';
                        $anchorCity        = $uniqueCities[0];
                        $anchorResolved    = true;
                    } else {
                        $row['_city_flag']    = 'ambiguous';
                        $row['_city_options'] = $uniqueCities;
                        $anchorResolved       = false;
                    }
                }
                $anchorState = $state;

            } else {
                // Sin Freight Charge: heredar si mismo estado que ancla
                if ($anchorResolved && $state !== '' && $state === $anchorState) {
                    $row[51]           = $anchorCity;
                    $row['_city_flag'] = 'inherited';
                } else {
                    $row['_city_flag'] = 'exception';
                }
            }
        }
        unset($row);

        return $salida;
    }

    /**
     * Retorna las opciones de estado desde generic_catalogs para el frontend.
     */
    public function getStateOptions(): array
    {
        return DB::connection('mysql_shared')
            ->table('generic_catalogs')
            ->where('gntc_group', 'STATE_CODE_TRAX')
            ->where('gntc_status', 1)
            ->orderBy('gntc_value')
            ->get(['gntc_value', 'gntc_description'])
            ->map(fn($r) => ['value' => $r->gntc_value, 'description' => $r->gntc_description])
            ->values()
            ->toArray();
    }

    /**
     * Valida cada fila: compara el CP (col 53) contra codigos_postales_trax
     * y detecta incidencias con el estado (col 52) de la fila.
     *
     * Agrega a cada fila:
     *  '_zip_flag'  => 'ok'|'mismatch_state'|'not_found'|'empty'
     *  '_zip_info'  => [ estado, ciudad, municipio ] (datos agrupados del CP)
     */
    private function applyZipValidation(array $salida): array
    {
        // Precargar todos los CPs únicos de las filas
        $zips = [];
        foreach ($salida as $row) {
            $zip = trim((string) ($row[53] ?? ''));
            if ($zip !== '') $zips[$zip] = true;
        }

        if (empty($zips)) return $salida;

        // Consultar todos los CPs de una sola vez
        $zipData = DB::connection('mysql_shared')
            ->table('codigos_postales_trax')
            ->where('status', '1')
            ->whereIn('codigo_postal', array_keys($zips))
            ->select('codigo_postal', 'estado', 'municipio', 'ciudad', 'asentamiento')
            ->get()
            ->groupBy('codigo_postal');

        // Cargar mapeo de acrónimos de estado (una sola vez)
        // Un acrónimo puede tener múltiples descripciones (ej: CMX → "ciudad de mexico", "mexico")
        static $stateAcronymMap = null;
        if ($stateAcronymMap === null) {
            $stateAcronymMap = [];
            $codes = DB::connection('mysql_shared')
                ->table('generic_catalogs')
                ->where('gntc_group', 'STATE_CODE_TRAX')
                ->where('gntc_status', 1)
                ->get(['gntc_value', 'gntc_description']);
            foreach ($codes as $row) {
                $key = $this->normalize($row->gntc_value);
                $stateAcronymMap[$key][] = $this->normalize($row->gntc_description);
            }
        }

        foreach ($salida as &$row) {
            $zip   = trim((string) ($row[53] ?? ''));
            $state = trim((string) ($row[52] ?? ''));

            if ($zip === '') {
                $row['_zip_flag'] = 'empty';
                $row['_zip_info'] = [];
                continue;
            }

            $entries = $zipData->get($zip);
            if (!$entries || $entries->isEmpty()) {
                $row['_zip_flag'] = 'not_found';
                $row['_zip_info'] = [];
                continue;
            }

            // Agrupar info única del CP
            $estados       = $entries->pluck('estado')->unique()->values()->toArray();
            $ciudades      = $entries->pluck('ciudad')->unique()->values()->toArray();
            $municipios    = $entries->pluck('municipio')->unique()->values()->toArray();
            $asentamientos = $entries->pluck('asentamiento')->unique()->values()->toArray();

            $row['_zip_info'] = [
                'estados'       => $estados,
                'ciudades'      => $ciudades,
                'municipios'    => $municipios,
                'asentamientos' => $asentamientos,
            ];

            // Comparar estado: expandir acrónimo a todas sus descripciones posibles
            $stateMatch = false;
            $normalizedState = $this->normalize($state);
            $expandedNames   = $stateAcronymMap[$normalizedState] ?? [$normalizedState];

            foreach ($estados as $e) {
                $ne = $this->normalize($e);
                if ($ne === $normalizedState || in_array($ne, $expandedNames, true)) {
                    $stateMatch = true;
                    break;
                }
            }

            $row['_zip_flag'] = $stateMatch ? 'ok' : 'mismatch_state';
        }
        unset($row);

        return $salida;
    }

    public function getStaticHeaders(): array
    {
        return $this->staticHeaders;
    }

    private function buildStaticRow(): array
    {
        $row = array_fill(0, 150, null);
        foreach ($this->staticValues as $col => $val) {
            $row[$col] = $val;
        }
        return $row;
    }

    private function sanitizeFilename(string $name): string
    {
        return preg_replace('/[\/\\\\:*?"<>|]/', '_', $name);
    }
}
