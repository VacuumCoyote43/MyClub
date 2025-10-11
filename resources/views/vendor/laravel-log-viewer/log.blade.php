@extends('layouts.app')

@section('title', 'Log Viewer - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-file-alt me-1"></i>Log Viewer
    </li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Controles -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">
                            <i class="fas fa-cog me-2"></i>Controles
                        </h5>
                        <small class="text-muted">Gestiona los archivos de log</small>
                    </div>
                    <div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="darkSwitch">
                            <label class="form-check-label" for="darkSwitch">
                                <i class="fas fa-moon me-1"></i>Modo Oscuro
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Viewer -->
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-folder me-2"></i>Archivos de Log
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush" style="max-height: 70vh; overflow-y: auto;">
                        @foreach($folders as $folder)
                            <div class="list-group-item">
                                <?php
                                \Rap2hpoutre\LaravelLogViewer\LaravelLogViewer::DirectoryTreeStructure( $storage_path, $structure );
                                ?>
                            </div>
                        @endforeach
                        @foreach($files as $file)
                            <a href="?l={{ \Illuminate\Support\Facades\Crypt::encrypt($file) }}"
                               class="list-group-item list-group-item-action @if ($current_file == $file) active @endif">
                                <i class="fas fa-file-alt me-2"></i>{{$file}}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Contenido del Log
                    </h6>
                    @if($current_file)
                        <div class="btn-group" role="group">
                            <a href="?dl={{ \Illuminate\Support\Facades\Crypt::encrypt($current_file) }}{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download me-1"></i>Descargar
                            </a>
                            <a href="?clean={{ \Illuminate\Support\Facades\Crypt::encrypt($current_file) }}{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}" 
                               class="btn btn-outline-warning btn-sm" onclick="return confirm('¿Estás seguro de limpiar el archivo?')">
                                <i class="fas fa-sync me-1"></i>Limpiar
                            </a>
                            <a href="?del={{ \Illuminate\Support\Facades\Crypt::encrypt($current_file) }}{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}" 
                               class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar el archivo?')">
                                <i class="fas fa-trash me-1"></i>Eliminar
                            </a>
                            @if(count($files) > 1)
                                <a href="?delall=true{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}" 
                                   class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar todos los archivos?')">
                                    <i class="fas fa-trash-alt me-1"></i>Eliminar Todos
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if ($logs === null)
                        <div class="alert alert-warning m-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            El archivo de log es mayor a 50MB, por favor descárgalo para verlo.
                        </div>
                    @else
                        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
                            <table id="table-log" class="table table-striped table-hover mb-0" data-ordering-index="{{ $standardFormat ? 2 : 0 }}">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        @if ($standardFormat)
                                            <th>Nivel</th>
                                            <th>Contexto</th>
                                            <th>Fecha</th>
                                        @else
                                            <th>Línea</th>
                                        @endif
                                        <th>Contenido</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($logs as $key => $log)
                                        <tr data-display="stack{{{$key}}}" class="log-row">
                                            @if ($standardFormat)
                                                <td class="nowrap text-{{{$log['level_class']}}}">
                                                    <span class="fas fa-{{{$log['level_img']}}} me-1"></span>{{$log['level']}}
                                                </td>
                                                <td class="text">{{$log['context']}}</td>
                                            @endif
                                            <td class="date">{{{$log['date']}}}</td>
                                            <td class="text">
                                                @if ($log['stack'])
                                                    <button type="button"
                                                            class="float-end expand btn btn-outline-info btn-sm mb-2 ms-2"
                                                            data-display="stack{{{$key}}}">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                @endif
                                                <div class="log-content">{{{$log['text']}}}</div>
                                                @if (isset($log['in_file']))
                                                    <small class="text-muted">{{{$log['in_file']}}}</small>
                                                @endif
                                                @if ($log['stack'])
                                                    <div class="stack mt-2 p-3 bg-light rounded" id="stack{{{$key}}}"
                                                         style="display: none; white-space: pre-wrap; font-family: monospace; font-size: 0.85rem;">{{{ trim($log['stack']) }}}
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables JS -->
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<style>
.log-row {
    cursor: pointer;
}

.log-row:hover {
    background-color: rgba(0, 123, 255, 0.1);
}

.log-content {
    word-break: break-word;
    line-height: 1.4;
}

.stack {
    border-left: 3px solid #007bff;
    background-color: #f8f9fa !important;
}

.date {
    min-width: 150px;
    font-size: 0.85rem;
}

.nowrap {
    white-space: nowrap;
}

/* Modo oscuro */
body[data-theme="dark"] {
    background-color: #1a1a1a;
    color: #e0e0e0;
}

[data-theme="dark"] .card {
    background-color: #2d2d2d;
    border-color: #444;
}

[data-theme="dark"] .table-dark {
    background-color: #343a40;
}

[data-theme="dark"] .list-group-item {
    background-color: #2d2d2d;
    border-color: #444;
    color: #e0e0e0;
}

[data-theme="dark"] .list-group-item.active {
    background-color: #007bff;
    border-color: #007bff;
}

[data-theme="dark"] .list-group-item:hover {
    background-color: #3d3d3d;
}

[data-theme="dark"] .stack {
    background-color: #3d3d3d !important;
    color: #e0e0e0;
}

[data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > td {
    background-color: #2d2d2d;
}

[data-theme="dark"] .table-hover > tbody > tr:hover > td {
    background-color: #3d3d3d;
}
</style>

<script type="module">
// Modo oscuro
const darkSwitch = document.getElementById('darkSwitch');

function initTheme() {
    const darkThemeSelected = localStorage.getItem('darkSwitch') !== null && localStorage.getItem('darkSwitch') === 'dark';
    darkSwitch.checked = darkThemeSelected;
    darkThemeSelected ? document.body.setAttribute('data-theme', 'dark') : document.body.removeAttribute('data-theme');
}

function resetTheme() {
    if (darkSwitch.checked) {
        document.body.setAttribute('data-theme', 'dark');
        localStorage.setItem('darkSwitch', 'dark');
    } else {
        document.body.removeAttribute('data-theme');
        localStorage.removeItem('darkSwitch');
    }
}

// Inicializar tema
initTheme();

window.addEventListener('load', () => {
    if (darkSwitch) {
        darkSwitch.addEventListener('change', () => {
            resetTheme();
        });
    }
});

// DataTable y funcionalidad
$(document).ready(function () {
    // Toggle stack trace
    $('.log-row').on('click', function () {
        const stackId = $(this).data('display');
        $('#' + stackId).toggle();
    });

    // Inicializar DataTable
    $('#table-log').DataTable({
        "order": [$('#table-log').data('orderingIndex'), 'desc'],
        "stateSave": true,
        "stateSaveCallback": function (settings, data) {
            window.localStorage.setItem("datatable", JSON.stringify(data));
        },
        "stateLoadCallback": function (settings) {
            var data = JSON.parse(window.localStorage.getItem("datatable"));
            if (data) data.start = 0;
            return data;
        },
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
        },
        "columnDefs": [
            { "orderable": false, "targets": -1 }
        ]
    });

    // Confirmaciones para acciones destructivas
    $('.btn-outline-danger').click(function () {
        return confirm('¿Estás seguro de realizar esta acción?');
    });
});
</script>
@endsection