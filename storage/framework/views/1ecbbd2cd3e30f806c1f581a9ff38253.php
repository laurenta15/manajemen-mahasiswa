

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Tambah Program Studi</h4>
    </div>
    <div class="card-body">
        
        <form action="<?php echo e(route('prodi.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="<?php echo e(route('prodi.index')); ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\manajemen-mahasiswa\resources\views/prodi/create.blade.php ENDPATH**/ ?>