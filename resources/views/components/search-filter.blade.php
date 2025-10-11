@props([
    'placeholder' => 'Buscar...',
    'filters' => [],
    'sortOptions' => []
])

<div class="row mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="form-control" placeholder="{{ $placeholder }}" id="searchInput">
        </div>
    </div>
    
    @if(count($filters) > 0)
        <div class="col-md-3">
            <select class="form-select" id="filterSelect">
                <option value="">Todos los filtros</option>
                @foreach($filters as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    @endif
    
    @if(count($sortOptions) > 0)
        <div class="col-md-3">
            <select class="form-select" id="sortSelect">
                <option value="">Ordenar por...</option>
                @foreach($sortOptions as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    @endif
</div>

@push('scripts')
<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterSelect = document.getElementById('filterSelect');
    const sortSelect = document.getElementById('sortSelect');
    
    function filterItems() {
        const searchTerm = searchInput.value.toLowerCase();
        const filterValue = filterSelect ? filterSelect.value : '';
        const sortValue = sortSelect ? sortSelect.value : '';
        
        // Implementar lógica de filtrado según el contexto
        console.log('Filtrando:', { searchTerm, filterValue, sortValue });
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', filterItems);
    }
    
    if (filterSelect) {
        filterSelect.addEventListener('change', filterItems);
    }
    
    if (sortSelect) {
        sortSelect.addEventListener('change', filterItems);
    }
});
</script>
@endpush
