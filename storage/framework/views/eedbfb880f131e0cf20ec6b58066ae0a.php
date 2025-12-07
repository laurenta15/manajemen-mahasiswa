

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">Edit Program Studi</h4>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('prodi.update', $prodi->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>   
    
    <div class="form-group">
        <label for="nama_prodi">Nama Prodi</label>
        <input type="text" name="nama_prodi" id="nama_prodi" value="<?php echo e($prodi->nama_prodi); ?>" class="form-control" required>
    </div>

    <div class="form-group mt-3">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\manajemen-mahasiswa\resources\views/prodi/edit.blade.php ENDPATH**/ ?>