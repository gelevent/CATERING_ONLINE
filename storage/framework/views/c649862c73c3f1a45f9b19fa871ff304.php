

<?php $__env->startSection('title', 'Metode Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Metode Pembayaran</h1>
    </div>

    <!-- Jenis Pembayaran -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Daftar Jenis Pembayaran</h2>
        </div>
        
        <div class="p-6">
            <div class="space-y-6">
                <?php $__empty_1 = true; $__currentLoopData = $jenisPembayarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="border rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-900"><?php echo e($jenis->nama_pembayaran); ?></h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    <?php if($jenis->detailJenisPembayarans->count() > 0): ?>
                                        <?php echo e($jenis->detailJenisPembayarans->count()); ?> rekening tersedia
                                    <?php else: ?>
                                        Belum ada rekening
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="<?php echo e($jenis->aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?> px-2 py-1 rounded text-sm">
                                <?php echo e($jenis->aktif ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </div>

                        <!-- Detail Rekening -->
                        <div class="mt-4 space-y-3">
                            <?php $__empty_2 = true; $__currentLoopData = $jenis->detailJenisPembayarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="bg-gray-50 p-3 rounded">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-medium text-gray-900"><?php echo e($detail->nama_bank); ?></p>
                                            <p class="text-sm text-gray-600">No. Rek: <?php echo e($detail->nomor_rekening); ?></p>
                                            <p class="text-sm text-gray-600">Atas Nama: <?php echo e($detail->atas_nama); ?></p>
                                        </div>
                                        <span class="<?php echo e($detail->aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?> px-2 py-1 rounded text-xs">
                                            <?php echo e($detail->aktif ? 'Aktif' : 'Nonaktif'); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <p class="text-sm text-gray-500">Belum ada detail rekening</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-8 text-gray-500">
                        <p>Belum ada metode pembayaran</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\catering-online\resources\views/admin/payment/index.blade.php ENDPATH**/ ?>