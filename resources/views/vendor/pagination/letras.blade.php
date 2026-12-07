@if ($paginator->hasPages())
    <nav class="paginacion-clientes" aria-label="Paginación">
        <div class="paginacion-controles">
            @if ($paginator->onFirstPage())
                <span class="pagina-boton deshabilitado">‹ Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pagina-boton">‹ Anterior</a>
            @endif

            <span class="pagina-estado">
                Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pagina-boton">Siguiente ›</a>
            @else
                <span class="pagina-boton deshabilitado">Siguiente ›</span>
            @endif
        </div>
    </nav>
@endif