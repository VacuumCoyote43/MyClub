<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\ImportacionJugador;
use App\Models\Jugador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelImportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar formulario de importación
     */
    public function index(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $importaciones = ImportacionJugador::where('equipo_id', $equipo->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jugadores.import.index', compact('equipo', 'importaciones'));
    }

    /**
     * Mostrar plantilla de ejemplo
     */
    public function plantilla(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Encabezados
        $headers = [
            'A1' => 'Nombre',
            'B1' => 'Apellido',
            'C1' => 'Posición',
            'D1' => 'Número Camiseta',
            'E1' => 'Fecha Nacimiento (YYYY-MM-DD)',
            'F1' => 'Nacionalidad',
            'G1' => 'Altura (cm)',
            'H1' => 'Peso (kg)',
            'I1' => 'Pie Dominante',
            'J1' => 'Biografía'
        ];
        
        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }
        
        // Datos de ejemplo
        $ejemplos = [
            ['Juan', 'Pérez', 'Delantero', '9', '1995-03-15', 'España', '180', '75', 'Derecho', 'Delantero centro con gran capacidad goleadora'],
            ['Carlos', 'García', 'Mediocampista', '10', '1992-07-22', 'España', '175', '70', 'Derecho', 'Mediocampista creativo y técnico'],
            ['Miguel', 'López', 'Defensa', '4', '1988-11-10', 'España', '185', '80', 'Izquierdo', 'Defensa central sólido y experimentado']
        ];
        
        $row = 2;
        foreach ($ejemplos as $jugador) {
            $col = 'A';
            foreach ($jugador as $valor) {
                $sheet->setCellValue($col . $row, $valor);
                $col++;
            }
            $row++;
        }
        
        // Estilos
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);
        $sheet->getStyle('A1:J1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('4CAF50');
        $sheet->getStyle('A1:J1')->getFont()->getColor()->setRGB('FFFFFF');
        
        // Autoajustar columnas
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $filename = 'plantilla_jugadores_' . $equipo->id . '.xlsx';
        $filepath = storage_path('app/temp/' . $filename);
        
        // Crear directorio si no existe
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        
        $writer = new Xlsx($spreadsheet);
        $writer->save($filepath);
        
        return response()->download($filepath, $filename)->deleteFileAfterSend(true);
    }

    /**
     * Procesar archivo Excel
     */
    public function import(Request $request, Equipo $equipo)
    {
        $this->authorize('update', $equipo);
        
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls|max:10240', // 10MB max
        ]);
        
        $archivo = $request->file('archivo');
        $filename = time() . '_' . $archivo->getClientOriginalName();
        
        // Crear directorio si no existe
        $importDir = storage_path('app/public/importaciones');
        if (!file_exists($importDir)) {
            mkdir($importDir, 0755, true);
        }
        
        // Guardar archivo usando el disco public
        $filepath = $archivo->storeAs('importaciones', $filename, 'public');
        
        if (!$filepath) {
            throw new \Exception('No se pudo guardar el archivo en el servidor.');
        }
        
        $fullPath = storage_path('app/public/' . $filepath);
        
        // Log para debugging
        \Log::info('Archivo subido', [
            'original_name' => $archivo->getClientOriginalName(),
            'filename' => $filename,
            'filepath' => $filepath,
            'storage_path' => storage_path('app/' . $filepath),
            'exists' => Storage::exists($filepath),
            'file_exists' => file_exists(storage_path('app/' . $filepath))
        ]);
        
        // Crear registro de importación
        $importacion = ImportacionJugador::create([
            'equipo_id' => $equipo->id,
            'user_id' => Auth::id(),
            'archivo_nombre' => $archivo->getClientOriginalName(),
            'archivo_ruta' => $filepath,
            'estado' => 'procesando'
        ]);
        
        try {
            // Verificar que el archivo existe
            if (!Storage::disk('public')->exists($filepath)) {
                throw new \Exception('El archivo no se encontró en el servidor: ' . $filepath);
            }
            
            // Verificar también con file_exists
            if (!file_exists($fullPath)) {
                throw new \Exception('El archivo no existe en la ruta: ' . $fullPath);
            }
            

            // Procesar archivo Excel
            $spreadsheet = IOFactory::load($fullPath);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            
            $importacion->update(['total_filas' => $highestRow - 1]); // -1 por el encabezado
            
            $jugadoresCreados = 0;
            $errores = [];
            
            DB::beginTransaction();
            
            for ($row = 2; $row <= $highestRow; $row++) {
                try {
                    $data = [
                        'equipo_id' => $equipo->id,
                        'nombre' => $sheet->getCell('A' . $row)->getValue(),
                        'apellido' => $sheet->getCell('B' . $row)->getValue(),
                        'posicion' => $sheet->getCell('C' . $row)->getValue(),
                        'numero_camiseta' => $sheet->getCell('D' . $row)->getValue(),
                        'fecha_nacimiento' => $sheet->getCell('E' . $row)->getValue(),
                        'nacionalidad' => $sheet->getCell('F' . $row)->getValue(),
                        'altura' => $sheet->getCell('G' . $row)->getValue(),
                        'peso' => $sheet->getCell('H' . $row)->getValue(),
                        'pie_dominante' => $sheet->getCell('I' . $row)->getValue(),
                        'biografia' => $sheet->getCell('J' . $row)->getValue(),
                        'activo' => true
                    ];
                    
                    // Validar datos
                    $validator = \Validator::make($data, [
                        'nombre' => 'required|string|max:255',
                        'apellido' => 'required|string|max:255',
                        'posicion' => 'required|string|max:255',
                        'numero_camiseta' => 'required|integer|min:1|max:99',
                        'fecha_nacimiento' => 'required|date',
                        'nacionalidad' => 'nullable|string|max:255',
                        'altura' => 'nullable|integer|min:100|max:250',
                        'peso' => 'nullable|integer|min:30|max:200',
                        'pie_dominante' => 'nullable|string|in:Derecho,Izquierdo,Ambos',
                        'biografia' => 'nullable|string|max:1000'
                    ]);
                    
                    if ($validator->fails()) {
                        $errores[] = [
                            'fila' => $row,
                            'errores' => $validator->errors()->all()
                        ];
                        $importacion->incrementarProcesados(0, 1);
                        continue;
                    }
                    
                    // Verificar número de camiseta único
                    $numeroExiste = Jugador::where('equipo_id', $equipo->id)
                        ->where('numero_camiseta', $data['numero_camiseta'])
                        ->exists();
                    
                    if ($numeroExiste) {
                        $errores[] = [
                            'fila' => $row,
                            'errores' => ['El número de camiseta ya existe en el equipo']
                        ];
                        $importacion->incrementarProcesados(0, 1);
                        continue;
                    }
                    
                    // Crear jugador
                    Jugador::create($data);
                    $jugadoresCreados++;
                    $importacion->incrementarProcesados(1, 0);
                    
                } catch (\Exception $e) {
                    $errores[] = [
                        'fila' => $row,
                        'errores' => [$e->getMessage()]
                    ];
                    $importacion->incrementarProcesados(0, 1);
                }
            }
            
            DB::commit();
            
            // Actualizar estado de importación
            if (count($errores) > 0) {
                $importacion->update([
                    'errores_detalle' => $errores,
                    'estado' => count($errores) == ($highestRow - 1) ? 'error' : 'completado'
                ]);
            } else {
                $importacion->marcarCompletada();
            }
            
            $mensaje = "Importación completada. Se crearon {$jugadoresCreados} jugadores.";
            if (count($errores) > 0) {
                $mensaje .= " Se encontraron " . count($errores) . " errores.";
            }
            
            // Solo eliminar archivo si la importación fue exitosa
            if ($importacion->estado === 'completado') {
                Storage::disk('public')->delete($filepath);
            }
            
            return redirect()->route('equipos.jugadores.import.index', $equipo)
                ->with('success', $mensaje);
                
        } catch (\Exception $e) {
            DB::rollBack();
            $importacion->marcarError([['error' => $e->getMessage()]]);
            
            // No eliminar archivo en caso de error para poder investigar
            // Storage::delete($filepath);
            
            return redirect()->route('equipos.jugadores.import.index', $equipo)
                ->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar detalles de una importación
     */
    public function show(Equipo $equipo, ImportacionJugador $importacion)
    {
        $this->authorize('view', $equipo);
        
        if ($importacion->equipo_id !== $equipo->id) {
            abort(403);
        }
        
        return view('jugadores.import.show', compact('equipo', 'importacion'));
    }
}