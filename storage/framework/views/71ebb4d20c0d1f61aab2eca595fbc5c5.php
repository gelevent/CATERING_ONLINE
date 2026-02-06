

<?php $__env->startSection('title', 'Detail Pesanan'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto">
        <div class="mb-6">
            <a href="<?php echo e(route('admin.order.index')); ?>" class="text-blue-600 hover:text-blue-800">&larr; Kembali ke Daftar
                Pesanan</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Detail Pesanan
                #<?php echo e(str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT)); ?></h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Details -->
            <div class="lg:col-span-2">
                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>

                    <div class="space-y-4">
                        <?php $__currentLoopData = $pemesanan->detailPemesanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between border-b border-gray-200 pb-4 last:border-0">
                                <div>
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
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h2>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nama</p>
                            <p class="mt-1 font-medium text-gray-900"><?php echo e($pemesanan->pelanggan->nama); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="mt-1 font-medium text-gray-900"><?php echo e($pemesanan->pelanggan->email); ?></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">Alamat</p>
                            <p class="mt-1 font-medium text-gray-900"><?php echo e($pemesanan->pelanggan->alamat ?? '-'); ?></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">No. Telepon</p>
                            <p class="mt-1 font-medium text-gray-900"><?php echo e($pemesanan->pelanggan->no_telp ?? '-'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Delivery Status -->
                <?php if($pemesanan->pengiriman): ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Pengiriman</h2>

                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
                                <p class="mt-1">
                                    <?php
                                        $deliveryStatusClass = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'in_transit' => 'bg-orange-100 text-orange-800',
                                            'delivered' => 'bg-green-100 text-green-800',
                                            'failed' => 'bg-red-100 text-red-800',
                                        ][$pemesanan->pengiriman->status_pengiriman] ?? 'bg-gray-100 text-gray-800';
                                    ?>
                                    <span
                                        class="px-3 py-1 inline-flex text-sm font-semibold rounded-full <?php echo e($deliveryStatusClass); ?>">
                                        <?php echo e($pemesanan->pengiriman->status_pengiriman_label); ?>

                                    </span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Kurir</p>
                                <p class="mt-1 font-medium text-gray-900"><?php echo e($pemesanan->pengiriman->nama_kurir); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment & Actions -->
            <div class="lg:col-span-1">
                <!-- Payment Info -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembayaran</h2>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Metode</p>
                            <p class="mt-1 font-medium text-gray-900">
                                <?php echo e($pemesanan->jenisPembayaran->nama_pembayaran ?? '-'); ?>

                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Bank</p>
                            <p class="mt-1 font-medium text-gray-900">
                                <?php echo e($pemesanan->detailJenisPembayaran->nama_bank ?? '-'); ?>

                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">No. Rekening</p>
                            <p class="mt-1 font-medium text-gray-900">
                                <?php echo e($pemesanan->detailJenisPembayaran->nomor_rekening ?? '-'); ?>

                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Atas Nama</p>
                            <p class="mt-1 font-medium text-gray-900">
                                <?php echo e($pemesanan->detailJenisPembayaran->atas_nama ?? '-'); ?>

                            </p>
                        </div>
                        <hr class="my-3">
                        <div>
                            <p class="text-sm text-gray-600">Total Pembayaran</p>
                            <p class="mt-1 text-2xl font-bold text-gray-900"><?php echo e($pemesanan->total_harga_formatted); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Payment Proof -->
                <?php if($pemesanan->payment_proof): ?>
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-3">Bukti Pembayaran</h2>
                        <a href="<?php echo e($pemesanan->payment_proof_url); ?>" target="_blank" class="block">
                            <img src="<?php echo e($pemesanan->payment_proof_url); ?>" alt="Bukti Pembayaran"
                                class="w-full h-48 object-cover rounded-lg border">
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Validate Payment Form -->
                <?php if($pemesanan->status_pembayaran === 'pending' && $pemesanan->payment_proof): ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Validasi Pembayaran</h2>

                        <form action="<?php echo e(route('admin.order.validate-payment', $pemesanan)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran</label>
                                <select name="status_pembayaran" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">Pilih Status</option>
                                    <option value="paid">Lunas (Validasi Sukses)</option>
                                    <option value="rejected">Ditolak (Bukti Tidak Valid)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="catatan_admin" class="block text-sm font-medium text-gray-700 mb-2">Catatan
                                    (Opsional)</label>
                                <textarea name="catatan_admin" id="catatan_admin" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                    placeholder="Catatan untuk pelanggan"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                                <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Validasi Pembayaran
                            </button>
                        </form>
                    </div>
                <?php elseif($pemesanan->status_pembayaran === 'paid'): ?>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">Pembayaran telah divalidasi.</p>
                                <p class="mt-1 text-sm text-green-700">Pesanan siap diproses untuk pengiriman.</p>
                            </div>
                        </div>
                    </div>
                <?php elseif($pemesanan->status_pembayaran === 'rejected'): ?>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">Pembayaran ditolak.</p>
                                <p class="mt-1 text-sm text-red-700">Pelanggan perlu upload ulang bukti pembayaran.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- ASSIGN KURIR SECTION -->
                <?php if($pemesanan->status_pembayaran === 'paid' && $pemesanan->pengiriman): ?>
                    <?php if(!$pemesanan->pengiriman->id_kurir): ?>
                        <!-- Belum ada kurir yang di-assign -->
                        <div class="bg-white rounded-lg shadow p-6 mt-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Assign Kurir</h2>
                            <p class="text-sm text-gray-600 mb-4">Pilih kurir untuk mengirim pesanan ini.</p>

                            <form action="<?php echo e(route('admin.order.assign-kurir', $pemesanan->pengiriman)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Kurir</label>
                                    <select name="id_kurir" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 <?php $__errorArgs = ['id_kurir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <option value="">-- Pilih Kurir --</option>
                                        <?php $__currentLoopData = $availableKurirs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kurir): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($kurir->id); ?>" <?php echo e(old('id_kurir') == $kurir->id ? 'selected' : ''); ?>>
                                                <?php echo e($kurir->name); ?> (<?php echo e($kurir->email); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['id_kurir'];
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

                                <button type="submit"
                                    class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition">
                                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    Assign Kurir ke Pesanan Ini
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <!-- Kurir sudah di-assign -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-6">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">✅ Kurir sudah di-assign</p>
                                    <p class="mt-1 text-sm text-green-700">
                                        <strong>Nama Kurir:</strong> <?php echo e($pemesanan->pengiriman->nama_kurir); ?><br>
                                        <strong>Tanggal Kirim:</strong>
                                        <?php echo e($pemesanan->pengiriman->tanggal_kirim ? $pemesanan->pengiriman->tanggal_kirim->format('d/m/Y H:i') : '-'); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\catering-online\resources\views/admin/order/show.blade.php ENDPATH**/ ?>