<?php $__env->startSection('title'); ?>
    Médicos | Admin
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mb-4">
    <div class="card">
        <div class="card-body">
            <?php if(Session::has('message')): ?>
                <div class="alert <?php echo e(Session::get('alert-class', 'alert-info')); ?> alert-dismissible fade show">
                    <?php echo e(Session::get('message')); ?>

                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <h4 class="float-left">Lista de Médicos</h4>
            <a class="btn btn-primary float-right" href="<?php echo e(url('backend/savedoctor/0')); ?>">Agregar Médico</a>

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
                            <th>Título Universitario</th>
                            <th>ID Colegio Médico</th>
                            <th>Registro Colegio Médico</th>
                            <th>Registro INSAI</th>
                            <th>Registro MPPS</th>
                            <th>Consultas a domicilio</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
$(document).ready(function() {
    $('#doctorstable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '<?php echo e(url("backend/doctorstable")); ?>',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone', defaultContent: "" }, // Corregido con defaultContent
            { data: 'service', name: 'service', defaultContent: "" },
            { data: 'university_title', name: 'university_title', defaultContent: "" },
            { data: 'medical_college_id', name: 'medical_college_id', defaultContent: "" },
            { data: 'medical_college_reg', name: 'medical_college_reg', defaultContent: "" },
            { data: 'insai_reg', name: 'insai_reg', defaultContent: "" },
            { data: 'mpps_reg', name: 'mpps_reg', defaultContent: "" },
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/olesocia/doctor1.aiban.com.mx/resources/views/admin/doctor/default.blade.php ENDPATH**/ ?>