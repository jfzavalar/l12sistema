{{-- @extends('layouts.bootstrap5.index') --}}
@extends('layouts.adminlte.app')

@section('title', 'INF-Tickets')

@section('content')
    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        @can('mpfn.intranet.atenciones.index')
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button"
                    role="tab" aria-controls="pills-home" aria-selected="true">
                    <i class="fa-solid fa-house"></i> HOME
                </button>
            </li>
        @endcan
        {{-- @can('mpfn.intranet.atencionesincidencias.index')
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                    type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                    <i class="fa-solid fa-gear"></i> ADMINISTRAR INCIDENCIAS/SOLICITUDES
                </button>
            </li>
        @endcan --}}
    </ul>
    <hr>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
            tabindex="0">
            @can('mpfn.intranet.atenciones.index')
                <livewire:intranet.atenciones.activos />
            @endcan
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
            {{-- @can('mpfn.intranet.atencionesincidencias.index')
                <livewire:intranet.atenciones.serviciosdetalles-component />
            @endcan --}}
        </div>
    </div>
@endsection

@section('css')
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop


@section('js')
    <script>
        function copiarTexto() {
            const textarea = document.getElementById("textoCopiar");

            textarea.focus();
            textarea.select();

            try {
                const ok = document.execCommand('copy');

                if (ok) {
                    alert('Copiado correctamente');
                } else {
                    alert('No se pudo copiar');
                }

            } catch (err) {
                console.error(err);
                alert('Error al copiar');
            }
        }
    </script>
@stop
