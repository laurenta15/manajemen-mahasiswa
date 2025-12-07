

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Daftar Mahasiswa</h4>
    </div>
    <div class="card-body">
        <a href="<?php echo e(route('mahasiswa.create')); ?>" class="btn btn-success mb-3">+ Tambah Mahasiswa</a>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Prodi</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>

            <?php $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($m->nama); ?></td>
                <td><?php echo e($m->npm); ?></td>
                <td><?php echo e($m->prodi->nama_prodi); ?></td>
                <td><?php echo e($m->alamat); ?></td>
                <td><?php echo e($m->email); ?></td>
                <td>
                    <a href="<?php echo e(route('mahasiswa.edit', $m->id)); ?>" class="btn btn-sm btn-warning">Edit</a>

                    
                    <form action="<?php echo e(route('mahasiswa.destroy', $m->id)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\manajemen-mahasiswa\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>