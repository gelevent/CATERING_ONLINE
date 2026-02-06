

<?php $__env->startSection('title', 'Pilih Paket'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Pilih Paket Catering</h1>
        <a href="<?php echo e(route('customer.order.checkout')); ?>" class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            Keranjang (<?php echo e($cartCount ?? 0); ?>)
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $pakets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="p-4">
                    <h3 class="font-semibold text-lg text-gray-900"><?php echo e($paket->nama_paket); ?></h3>
                    <p class="text-sm text-gray-600 mt-2"><?php echo e(Str::limit($paket->deskripsi, 80)); ?></p>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-lg font-bold text-green-600"><?php echo e($paket->harga_formatted); ?></span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm"><?php echo e(number_format($paket->stok)); ?> tersedia</span>
                    </div>

                    <form action="<?php echo e(route('customer.order.add-to-cart', $paket)); ?>" method="POST" class="mt-4">
                        <?php echo csrf_field(); ?>
                        <div class="flex items-center space-x-2">
                            <input type="number" 
                                   name="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="<?php echo e($paket->stok); ?>" 
                                   class="w-16 px-2 py-1 border border-gray-300 rounded text-center">
                            <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-12 text-gray-500">
                <p>Belum ada paket tersedia</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($pakets->hasPages()): ?>
    <div class="bg-white rounded-lg shadow p-4">
        <?php echo e($pakets->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\catering-online\resources\views/customer/order/index.blade.php ENDPATH**/ ?>