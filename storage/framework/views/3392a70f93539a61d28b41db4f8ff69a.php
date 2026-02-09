

<?php $__env->startSection('title', 'Detail Pengiriman'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('kurir.delivery.index')); ?>" class="text-blue-600 hover:text-blue-800">&larr; Kembali ke Daftar Pengiriman</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Detail Pengiriman #<?php echo e(str_pad($pengiriman->pemesanan->id, 6, '0', STR_PAD_LEFT)); ?></h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Order Information -->
        <div class="space-y-6">
            <!-- Delivery Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Pengiriman</h2>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Status Saat Ini</p>
                        <p class="mt-1">
                            <?php
                                $statusClass = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'in_transit' => 'bg-orange-100 text-orange-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                ][$pengiriman->status_pengiriman] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full <?php echo e($statusClass); ?>">
                                <?php echo e($pengiriman->status_pengiriman_label); ?>

                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Tanggal Kirim</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->tanggal_kirim ? $pengiriman->tanggal_kirim->format('d/m/Y H:i') : '-'); ?>

                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Tanggal Terima</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->tanggal_terima ? $pengiriman->tanggal_terima->format('d/m/Y H:i') : '-'); ?>

                        </p>
                    </div>

                    <?php if($pengiriman->catatan_kurir): ?>
                        <div>
                            <p class="text-sm text-gray-600">Catatan Kurir</p>
                            <p class="mt-1 font-medium text-gray-900"><?php echo e($pengiriman->catatan_kurir); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                
                <div class="space-y-4">
                    <?php $__currentLoopData = $pengiriman->pemesanan->detailPemesanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between border-b border-gray-200 pb-4 last:border-0">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900"><?php echo e($detail->paket->nama_paket); ?></h3>
                                <p class="text-sm text-gray-600 mt-1"><?php echo e(Str::limit($detail->paket->deskripsi, 50)); ?></p>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-600">Qty: <?php echo e($detail->jumlah); ?></span>
                                    <span class="mx-2 text-gray-400">|</span>
                                    <span class="text-sm text-gray-600"><?php echo e($detail->paket->harga_formatted); ?></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-gray-900"><?php echo e($detail->subtotal_formatted); ?></span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <hr class="my-4">

                <div class="flex justify-between items-center">
                    <span class="text-lg font-bold text-gray-900">Total Pembayaran</span>
                    <span class="text-xl font-bold text-green-600">
                        <?php echo e($pengiriman->pemesanan->total_harga_formatted); ?>

                    </span>
                </div>
            </div>
        </div>

        <!-- Customer & Payment Info -->
        <div class="space-y-6">
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h2>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="mt-1 font-medium text-gray-900"><?php echo e($pengiriman->pemesanan->pelanggan->nama); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="mt-1 font-medium text-gray-900"><?php echo e($pengiriman->pemesanan->pelanggan->email); ?></p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600">Alamat</p>
                        <p class="mt-1 font-medium text-gray-900"><?php echo e($pengiriman->pemesanan->pelanggan->alamat ?? '-'); ?></p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600">No. Telepon</p>
                        <p class="mt-1 font-medium text-gray-900"><?php echo e($pengiriman->pemesanan->pelanggan->no_telp ?? '-'); ?></p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600">Tanggal Pesan</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->pemesanan->tanggal_pemesanan->format('d/m/Y')); ?>

                        </p>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembayaran</h2>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Status Pembayaran</p>
                        <p class="mt-1">
                            <?php
                                $paymentStatusClass = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'paid' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ][$pengiriman->pemesanan->status_pembayaran] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full <?php echo e($paymentStatusClass); ?>">
                                <?php echo e($pengiriman->pemesanan->status_pembayaran_label); ?>

                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Metode Pembayaran</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->pemesanan->jenisPembayaran->nama_pembayaran ?? '-'); ?>

                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Bank / E-Wallet</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->pemesanan->detailJenisPembayaran->nama_bank ?? '-'); ?>

                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">No. Rekening</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->pemesanan->detailJenisPembayaran->nomor_rekening ?? '-'); ?>

                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Atas Nama</p>
                        <p class="mt-1 font-medium text-gray-900">
                            <?php echo e($pengiriman->pemesanan->detailJenisPembayaran->atas_nama ?? '-'); ?>

                        </p>
                    </div>
                </div>
            </div>

            <!-- Customer Notes -->
            <?php if($pengiriman->pemesanan->catatan_pelanggan): ?>
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Catatan Pelanggan</h2>
                    <p class="text-gray-700"><?php echo e($pengiriman->pemesanan->catatan_pelanggan); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Update Status Form -->
    <?php if(in_array($pengiriman->status_pengiriman, ['pending', 'in_transit'])): ?>
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Status Pengiriman</h2>
            
            <form action="<?php echo e(route('kurir.delivery.update-status', $pengiriman)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pengiriman</label>
                    <select name="status_pengiriman" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 <?php $__errorArgs = ['status_pengiriman'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <option value="">-- Pilih Status --</option>
                        <?php if($pengiriman->status_pengiriman === 'pending'): ?>
                            <option value="in_transit">Dalam Pengiriman</option>
                            <option value="failed">Gagal</option>
                        <?php elseif($pengiriman->status_pengiriman === 'in_transit'): ?>
                            <option value="delivered">Terkirim</option>
                            <option value="failed">Gagal</option>
                        <?php endif; ?>
                    </select>
                    <?php $__errorArgs = ['status_pengiriman'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-4">
                    <label for="catatan_kurir" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                    <textarea name="catatan_kurir" id="catatan_kurir" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Paket sudah diterima pelanggan, atau alasan gagal pengiriman"></textarea>
                    <?php $__errorArgs = ['catatan_kurir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Update Status Pengiriman
                </button>
            </form>
        </div>
    <?php else: ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-6">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">Pengiriman sudah selesai</p>
                    <p class="mt-1 text-sm text-green-700">
                        Status: <strong><?php echo e($pengiriman->status_pengiriman_label); ?></strong><br>
                        Tanggal Terima: <strong><?php echo e($pengiriman->tanggal_terima ? $pengiriman->tanggal_terima->format('d/m/Y H:i') : '-'); ?></strong>
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\catering-online\resources\views/kurir/delivery/show.blade.php ENDPATH**/ ?>