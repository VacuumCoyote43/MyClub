<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DatabaseManagerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Mostrar lista de todas las tablas
     */
    public function index()
    {
        $tables = $this->getTables();
        return view('admin.database.index', compact('tables'));
    }

    /**
     * Mostrar registros de una tabla específica
     */
    public function show(Request $request, $table)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 15);
        $search = $request->get('search', '');
        $sortColumn = $request->get('sort', 'id');
        $sortDirection = $request->get('direction', 'asc');

        // Validar que la tabla existe
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $query = DB::table($table);

        // Aplicar búsqueda si se proporciona
        if ($search) {
            $columns = $this->getTableColumns($table);
            $query->where(function($q) use ($columns, $search) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        // Aplicar ordenamiento
        if ($this->columnExists($table, $sortColumn)) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        $records = $query->paginate($perPage, ['*'], 'page', $page);
        $columns = $this->getTableColumns($table);
        $tableInfo = $this->getTableInfo($table);

        return view('admin.database.show', compact('table', 'records', 'columns', 'tableInfo', 'search', 'sortColumn', 'sortDirection'));
    }

    /**
     * Mostrar formulario para crear nuevo registro
     */
    public function create($table)
    {
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $columns = $this->getTableColumns($table);
        $tableInfo = $this->getTableInfo($table);
        $fillableColumns = $this->getFillableColumns($table);

        return view('admin.database.create', compact('table', 'columns', 'tableInfo', 'fillableColumns'));
    }

    /**
     * Guardar nuevo registro
     */
    public function store(Request $request, $table)
    {
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $fillableColumns = $this->getFillableColumns($table);
        $data = $request->only($fillableColumns);

        // Filtrar valores vacíos
        $data = array_filter($data, function($value) {
            return $value !== null && $value !== '';
        });

        try {
            $id = DB::table($table)->insertGetId($data);
            return redirect()->route('admin.database.show', $table)
                           ->with('success', 'Registro creado exitosamente con ID: ' . $id);
        } catch (\Exception $e) {
            return back()->withInput()
                        ->with('error', 'Error al crear el registro: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar formulario para editar registro
     */
    public function edit($table, $id)
    {
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $record = DB::table($table)->where('id', $id)->first();
        
        if (!$record) {
            abort(404, 'Registro no encontrado');
        }

        $columns = $this->getTableColumns($table);
        $tableInfo = $this->getTableInfo($table);
        $fillableColumns = $this->getFillableColumns($table);

        return view('admin.database.edit', compact('table', 'record', 'columns', 'tableInfo', 'fillableColumns'));
    }

    /**
     * Actualizar registro
     */
    public function update(Request $request, $table, $id)
    {
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $record = DB::table($table)->where('id', $id)->first();
        
        if (!$record) {
            abort(404, 'Registro no encontrado');
        }

        $fillableColumns = $this->getFillableColumns($table);
        $data = $request->only($fillableColumns);

        // Filtrar valores vacíos
        $data = array_filter($data, function($value) {
            return $value !== null && $value !== '';
        });

        try {
            DB::table($table)->where('id', $id)->update($data);
            return redirect()->route('admin.database.show', $table)
                           ->with('success', 'Registro actualizado exitosamente');
        } catch (\Exception $e) {
            return back()->withInput()
                        ->with('error', 'Error al actualizar el registro: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar registro
     */
    public function destroy($table, $id)
    {
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $record = DB::table($table)->where('id', $id)->first();
        
        if (!$record) {
            abort(404, 'Registro no encontrado');
        }

        try {
            DB::table($table)->where('id', $id)->delete();
            return redirect()->route('admin.database.show', $table)
                           ->with('success', 'Registro eliminado exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar el registro: ' . $e->getMessage());
        }
    }

    /**
     * Obtener información detallada de una tabla
     */
    public function tableInfo($table)
    {
        if (!$this->tableExists($table)) {
            abort(404, 'Tabla no encontrada');
        }

        $tableInfo = $this->getTableInfo($table);
        $columns = $this->getTableColumns($table);
        $relations = $this->getTableRelations($table);
        $indexes = $this->getTableIndexes($table);

        return view('admin.database.table-info', compact('table', 'tableInfo', 'columns', 'relations', 'indexes'));
    }

    /**
     * Obtener todas las tablas de la base de datos
     */
    private function getTables()
    {
        $tables = DB::select('SHOW TABLES');
        $tableNames = [];
        
        foreach ($tables as $table) {
            $tableName = array_values((array) $table)[0];
            $tableNames[] = [
                'name' => $tableName,
                'count' => DB::table($tableName)->count(),
                'size' => $this->getTableSize($tableName),
                'created_at' => $this->getTableCreatedAt($tableName)
            ];
        }
        
        return collect($tableNames)->sortBy('name');
    }

    /**
     * Verificar si una tabla existe
     */
    private function tableExists($table)
    {
        return Schema::hasTable($table);
    }

    /**
     * Verificar si una columna existe en una tabla
     */
    private function columnExists($table, $column)
    {
        return Schema::hasColumn($table, $column);
    }

    /**
     * Obtener columnas de una tabla
     */
    private function getTableColumns($table)
    {
        return Schema::getColumnListing($table);
    }

    /**
     * Obtener información detallada de una tabla
     */
    private function getTableInfo($table)
    {
        $info = DB::select("SHOW TABLE STATUS LIKE '{$table}'");
        return $info[0] ?? null;
    }

    /**
     * Obtener columnas que se pueden llenar (excluyendo id, timestamps, etc.)
     */
    private function getFillableColumns($table)
    {
        $columns = $this->getTableColumns($table);
        $excluded = ['id', 'created_at', 'updated_at', 'deleted_at'];
        
        return array_filter($columns, function($column) use ($excluded) {
            return !in_array($column, $excluded);
        });
    }

    /**
     * Obtener relaciones de una tabla
     */
    private function getTableRelations($table)
    {
        $relations = [];
        
        // Buscar claves foráneas
        $foreignKeys = DB::select("
            SELECT 
                COLUMN_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM 
                INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE 
                TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = '{$table}' 
                AND REFERENCED_TABLE_NAME IS NOT NULL
        ");
        
        foreach ($foreignKeys as $fk) {
            $relations[] = [
                'column' => $fk->COLUMN_NAME,
                'referenced_table' => $fk->REFERENCED_TABLE_NAME,
                'referenced_column' => $fk->REFERENCED_COLUMN_NAME
            ];
        }
        
        return $relations;
    }

    /**
     * Obtener índices de una tabla
     */
    private function getTableIndexes($table)
    {
        return DB::select("SHOW INDEX FROM {$table}");
    }

    /**
     * Obtener tamaño de una tabla
     */
    private function getTableSize($table)
    {
        $result = DB::select("
            SELECT 
                ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
            FROM 
                information_schema.TABLES 
            WHERE 
                table_schema = DATABASE() 
                AND table_name = '{$table}'
        ");
        
        return $result[0]->size_mb ?? 0;
    }

    /**
     * Obtener fecha de creación de una tabla
     */
    private function getTableCreatedAt($table)
    {
        $result = DB::select("
            SELECT 
                create_time
            FROM 
                information_schema.TABLES 
            WHERE 
                table_schema = DATABASE() 
                AND table_name = '{$table}'
        ");
        
        return $result[0]->create_time ?? null;
    }
}