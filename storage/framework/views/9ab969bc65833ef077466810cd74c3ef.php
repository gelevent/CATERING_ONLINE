<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Catering Online'); ?> - <?php echo e(config('app.name', 'Laravel')); ?></title>
    
    <!-- Tailwind CSS via CDN (untuk development) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar-hidden {
            transform: translateX(-100%);
        }
        .main-content {
            transition: margin-left 0.3s ease;
        }
        .main-content-sidebar-closed {
            margin-left: 0;
        }
        .main-content-sidebar-open {
            margin-left: 256px;
        }
        .dropdown-menu {
            display: none;
        }
        .dropdown-menu.show {
            display: block;
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-100">
    
    <!-- Sidebar -->
    <?php if(auth()->check()): ?>
    <div id="sidebar" class="sidebar fixed top-0 left-0 h-full w-64 bg-gray-800 text-white z-50">
        <div class="p-4 border-b border-gray-700">
            <h1 class="text-xl font-bold"><?php echo e(config('app.name')); ?></h1>
            <p class="text-sm text-gray-400 capitalize"><?php echo e(auth()->user()->role); ?></p>
        </div>
        
        <nav class="mt-4">
            <!-- Dashboard Link -->
            <a href="<?php echo e(route('dashboard')); ?>" 
               class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('dashboard') ? 'bg-gray-700' : ''); ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <?php
                $userRole = auth()->user()->role;
            ?>

            <!-- Admin & Owner Menu -->
            <?php if(in_array($userRole, ['admin', 'owner'])): ?>
                <div class="px-4 py-2 text-xs text-gray-400 uppercase">Manajemen</div>
                
                <a href="<?php echo e(route('admin.paket.index')); ?>" 
                   class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.paket.*') ? 'bg-gray-700' : ''); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Paket Catering
                </a>

                <a href="<?php echo e(route('admin.order.index')); ?>" 
                   class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.order.*') ? 'bg-gray-700' : ''); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Pesanan
                </a>

                <a href="<?php echo e(route('admin.payment.index')); ?>" 
                   class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.payment.*') ? 'bg-gray-700' : ''); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    Metode Pembayaran
                </a>
            <?php endif; ?>

            <!-- Customer Menu -->
            <?php if($userRole === 'pelanggan'): ?>
                <div class="px-4 py-2 text-xs text-gray-400 uppercase">Pemesanan</div>
                
                <a href="<?php echo e(route('customer.order.index')); ?>" 
                   class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('customer.order.index') || request()->routeIs('customer.order.checkout') ? 'bg-gray-700' : ''); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Pilih Paket
                </a>

                <a href="<?php echo e(route('customer.order.history')); ?>" 
                   class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('customer.order.history') || request()->routeIs('customer.order.show') ? 'bg-gray-700' : ''); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Riwayat Pesanan
                </a>
            <?php endif; ?>

            <!-- Kurir Menu -->
            <?php if($userRole === 'kurir'): ?>
                <div class="px-4 py-2 text-xs text-gray-400 uppercase">Pengiriman</div>
                
                <a href="<?php echo e(route('kurir.delivery.index')); ?>" 
                   class="flex items-center px-4 py-3 hover:bg-gray-700 <?php echo e(request()->routeIs('kurir.delivery.index') || request()->routeIs('kurir.delivery.show') ? 'bg-gray-700' : ''); ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Pengiriman Saya
                </a>
            <?php endif; ?>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-700">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-600 rounded">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="min-h-screen <?php echo e(auth()->check() ? 'main-content-sidebar-open' : ''); ?>" id="main-content">
        
        <?php if(auth()->check()): ?>
        <!-- Top Navigation -->
        <nav class="bg-white shadow-md sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <button id="sidebar-toggle" class="md:hidden text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="ml-4 relative">
                            <button class="flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
                                <span><?php echo e(auth()->user()->name); ?></span>
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <?php endif; ?>

        <!-- Page Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <?php if(session('success')): ?>
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Sidebar toggle for mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const mainContent = document.getElementById('main-content');

            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('sidebar-hidden');
                    if (sidebar.classList.contains('sidebar-hidden')) {
                        mainContent.classList.remove('main-content-sidebar-open');
                        mainContent.classList.add('main-content-sidebar-closed');
                    } else {
                        mainContent.classList.remove('main-content-sidebar-closed');
                        mainContent.classList.add('main-content-sidebar-open');
                    }
                });
            }

            // Close sidebar when clicking outside (mobile)
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 768 && sidebar && !sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.add('sidebar-hidden');
                    mainContent.classList.remove('main-content-sidebar-open');
                    mainContent.classList.add('main-content-sidebar-closed');
                }
            });
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\catering-online\resources\views/layouts/app.blade.php ENDPATH**/ ?>