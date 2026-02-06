

<?php $__env->startSection('title', 'Checkout'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('customer.order.index')); ?>" class="text-blue-600 hover:text-blue-800">&larr; Kembali ke Paket</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Checkout Pesanan</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                
                <?php $totalItems = 0; ?>
                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paketId => $quantity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $paket = $pakets[$paketId] ?? null;
                        if (!$paket) continue;
                        $subtotal = $paket->harga * $quantity;
                        $totalItems += $quantity;
                    ?>

                    <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4 last:border-0 last:mb-0">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900"><?php echo e($paket->nama_paket); ?></h3>
                            <p class="text-sm text-gray-600 mt-1"><?php echo e(Str::limit($paket->deskripsi, 50)); ?></p>
                            <div class="mt-2 flex items-center space-x-4">
                                <span class="text-sm text-gray-600">Qty: <?php echo e($quantity); ?></span>
                                <span class="text-sm text-gray-600">x <?php echo e('Rp ' . number_format($paket->harga, 0, ',', '.')); ?></span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-gray-900"><?php echo e('Rp ' . number_format($subtotal, 0, ',', '.')); ?></span>
                            <form action="<?php echo e(route('customer.order.remove-from-cart', $paketId)); ?>" method="POST" class="mt-2">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($totalItems === 0): ?>
                    <div class="text-center py-8 text-gray-500">
                        <p>Keranjang belanja kosong</p>
                        <a href="<?php echo e(route('customer.order.index')); ?>" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Pilih paket dulu</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Metode Pembayaran</h2>
                
                <div class="space-y-4">
                    <?php $__currentLoopData = $jenisPembayarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e($jenis->nama_pembayaran); ?></label>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <?php $__empty_1 = true; $__currentLoopData = $jenis->detailJenisPembayarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <label class="flex items-start p-3 border border-gray-300 rounded-lg cursor-pointer hover:border-blue-500">
                                        <input type="radio" 
                                               name="payment_method" 
                                               value="<?php echo e($detail->id); ?>"
                                               data-jenis="<?php echo e($jenis->id); ?>"
                                               class="form-radio h-5 w-5 text-blue-600 mt-1 payment-radio">
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-900"><?php echo e($detail->nama_bank); ?></p>
                                            <p class="text-sm text-gray-600">No. Rek: <?php echo e($detail->nomor_rekening); ?></p>
                                            <p class="text-sm text-gray-600">a/n: <?php echo e($detail->atas_nama); ?></p>
                                        </div>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <p class="text-sm text-gray-500 col-span-full">Tidak ada rekening tersedia</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Item</span>
                        <span class="font-medium"><?php echo e($totalItems); ?> item</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Total Harga</span>
                        <span class="font-bold text-lg text-gray-900"><?php echo e('Rp ' . number_format($totalHarga, 0, ',', '.')); ?></span>
                    </div>
                </div>

                <hr class="my-4">

                <div class="mb-4">
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Catatan Pesanan (Opsional)</label>
                    <textarea id="catatan" 
                              name="catatan" 
                              rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Alamat lengkap, jam pengiriman, dll."></textarea>
                </div>

                <form id="checkoutForm" method="POST" action="<?php echo e(route('customer.order.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id_jenis_pembayaran" id="hidden_jenis_pembayaran">
                    <input type="hidden" name="id_detail_jenis_pembayaran" id="hidden_detail_pembayaran">
                    <input type="hidden" name="catatan_pelanggan" id="hidden_catatan">

                    <button type="submit" id="checkoutButton" disabled 
                            class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:bg-gray-400 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Bayar Sekarang (<?php echo e('Rp ' . number_format($totalHarga, 0, ',', '.')); ?>)
                    </button>
                </form>

                <p class="mt-3 text-xs text-gray-500 text-center">
                    Setelah bayar, Anda akan diarahkan untuk upload bukti transfer.
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentRadios = document.querySelectorAll('.payment-radio');
        const checkoutButton = document.getElementById('checkoutButton');
        const checkoutForm = document.getElementById('checkoutForm');
        const catatanTextarea = document.getElementById('catatan');

        // Enable button when payment selected
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                checkoutButton.disabled = false;
            });
        });

        // Form submit handler
        checkoutForm.addEventListener('submit', function(e) {
            const selectedRadio = document.querySelector('input[name="payment_method"]:checked');
            
            if (!selectedRadio) {
                e.preventDefault();
                alert('Pilih metode pembayaran terlebih dahulu!');
                return;
            }

            // Set hidden values
            document.getElementById('hidden_jenis_pembayaran').value = selectedRadio.getAttribute('data-jenis');
            document.getElementById('hidden_detail_pembayaran').value = selectedRadio.value;
            document.getElementById('hidden_catatan').value = catatanTextarea.value;
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\catering-online\resources\views/customer/order/checkout.blade.php ENDPATH**/ ?>