@extends('admin.layout')

@section('title')
    Médicos | Admin
@stop

@section('content')
<div class="container-fluid mb-4">
    <div class="card">
        <div class="card-body">
            @if(Session::has('message'))
                <div class="alert {{ Session::get('alert-class', 'alert-info') }} alert-dismissible fade show">
                    {{ Session::get('message') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <h4 class="float-left">Lista de Médicos</h4>
            <a class="btn btn-primary float-right" href="{{ url('backend/savedoctor/0') }}">Agregar Médico</a>

            <div class="table-responsive mt-3">
                <table id="doctorstable" class="table table-bordered dt-responsive">
                    <thead class="thead-light">
                        <tr>
                            <th>Id</th>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Correo Electrónico</th>
                            <th>Teléfono</th>
                            <th>Servicio</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
$(document).ready(function() {
    $('#doctorstable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ url("backend/doctorstable") }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone', defaultContent: "" }, // Corregido con defaultContent
            { data: 'service', name: 'service', defaultContent: "" },
            { data: 'home_consultations', name: 'home_consultations', defaultContent: "" },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json'
        }
    });
});

// Función eliminar doctor
function delete_record(url) {
    if (confirm('¿Seguro que desea eliminar este médico?')) {
        window.location.href = url;
    }
}
</script>
@stop



