<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sistem Pengaduan Masyarakat'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-2 font-bold text-xl text-blue-600">
                        <i class="fas fa-megaphone"></i>
                        <span>Pengaduan</span>
                    </a>
                </div>

                <!-- Menu -->
                <?php if(auth()->guard()->check()): ?>
                    <div class="flex items-center space-x-8">
                        <?php if(auth()->user()->isAdmin()): ?>
                            <!-- Admin Menu -->
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-chart-line mr-2"></i><span>Dashboard</span>
                            </a>
                            <a href="<?php echo e(route('admin.complaints.index')); ?>" class="text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-inbox mr-2"></i><span>Pengaduan</span>
                            </a>
                            <a href="<?php echo e(route('admin.users.index')); ?>" class="text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-users mr-2"></i><span>Pengguna</span>
                            </a>
                            <a href="<?php echo e(route('admin.categories.index')); ?>" class="text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-folder mr-2"></i><span>Kategori</span>
                            </a>
                        <?php else: ?>
                            <!-- Citizen Menu -->
                            <a href="<?php echo e(route('citizen.dashboard')); ?>" class="text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-home mr-2"></i><span>Beranda</span>
                            </a>
                            <a href="<?php echo e(route('citizen.complaints.index')); ?>" class="text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-list mr-2"></i><span>Laporan</span>
                            </a>
                            <a href="<?php echo e(route('citizen.complaints.create')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-plus mr-2"></i><span>Laporan Baru</span>
                            </a>
                        <?php endif; ?>

                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="relative text-gray-600 hover:text-gray-900 transition">
                                <i class="fas fa-bell text-lg"></i>
                                <?php
                                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                                ?>
                                <?php if($unreadCount > 0): ?>
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                        <?php echo e(min($unreadCount, 9)); ?>

                                    </span>
                                <?php endif; ?>
                            </button>

                            <!-- Notification Dropdown -->
                            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl max-h-96 overflow-hidden flex flex-col">
                                <div class="p-4 border-b border-gray-200 bg-gray-50">
                                    <h3 class="font-semibold text-gray-900">Notifikasi Terbaru</h3>
                                </div>
                                <div class="overflow-y-auto flex-1">
                                    <?php $__empty_1 = true; $__currentLoopData = auth()->user()->notifications()->latest()->limit(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <a href="<?php echo e(route(auth()->user()->isCitizen() ? 'citizen.complaints.show' : 'admin.complaints.show', $notif->complaint_id)); ?>" 
                                           class="block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 transition <?php echo e(!$notif->is_read ? 'bg-blue-50' : ''); ?>">
                                            <p class="text-sm font-semibold text-gray-900"><?php echo e($notif->title); ?></p>
                                            <p class="text-sm text-gray-600 line-clamp-2"><?php echo e($notif->message); ?></p>
                                            <p class="text-xs text-gray-400 mt-1"><?php echo e($notif->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?></p>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="px-4 py-8 text-center text-gray-500">
                                            <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                            <p>Tidak ada notifikasi</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if(auth()->user()->notifications()->count() > 0): ?>
                                    <a href="<?php echo e(route(auth()->user()->isCitizen() ? 'citizen.notifications' : '#')); ?>" 
                                       class="block px-4 py-2 text-center text-blue-600 hover:bg-gray-50 border-t border-gray-200 text-sm font-semibold transition">
                                        Lihat Semua Notifikasi
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-600 hover:text-gray-900 transition">
                                <?php if(auth()->user()->photo): ?>
                                    <img src="<?php echo e(asset('storage/' . auth()->user()->photo)); ?>" alt="Profil" class="w-8 h-8 rounded-full object-cover">
                                <?php else: ?>
                                    <i class="fas fa-user-circle text-2xl"></i>
                                <?php endif; ?>
                                <span><?php echo e(auth()->user()->name); ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>

                            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl">
                                <?php if(auth()->user()->isCitizen()): ?>
                                    <a href="<?php echo e(route('citizen.profile.show')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 border-b border-gray-200 transition">
                                        <i class="fas fa-user mr-2"></i>Profil Saya
                                    </a>
                                    <a href="<?php echo e(route('citizen.profile.edit')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 border-b border-gray-200 transition">
                                        <i class="fas fa-edit mr-2"></i>Edit Profil
                                    </a>
                                    <a href="<?php echo e(route('citizen.profile.edit-password')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 border-b border-gray-200 transition">
                                        <i class="fas fa-key mr-2"></i>Ubah Password
                                    </a>
                                <?php endif; ?>

                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 transition">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex items-center space-x-4">
                        <a href="<?php echo e(route('login')); ?>" class="text-gray-600 hover:text-gray-900 transition">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if($message = session('success')): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 mx-auto max-w-7xl mt-4 rounded" role="alert">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800"><?php echo e($message); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($message = session('error')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 mx-auto max-w-7xl mt-4 rounded" role="alert">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800"><?php echo e($message); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Validation Errors -->
    <?php if($errors->any()): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 mx-auto max-w-7xl mt-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 mb-2">Terjadi kesalahan pada form</h3>
                    <ul class="text-sm text-red-700 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-center">
                                <i class="fas fa-circle text-xs mr-2"></i>
                                <?php echo e($error); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-white font-semibold mb-4 flex items-center">
                        <i class="fas fa-megaphone mr-2"></i>Tentang Kami
                    </h3>
                    <p class="text-sm">Sistem Pengaduan Masyarakat membantu warga dalam menyampaikan keluhan secara transparan dan efisien.</p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Navigasi</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition">Beranda</a></li>
                        <?php if(auth()->guard()->check()): ?>
                            <li><a href="<?php echo e(auth()->user()->isCitizen() ? route('citizen.complaints.index') : route('admin.complaints.index')); ?>" class="hover:text-white transition">Pengaduan</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Dukungan</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Kontak</h3>
                    <p class="text-sm">
                        <i class="fas fa-phone mr-2"></i>021-XXXX-XXXX<br>
                        <i class="fas fa-envelope mr-2"></i>info@example.com
                    </p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 flex flex-col sm:flex-row justify-between items-center">
                <p class="text-sm">&copy; 2025 Sistem Pengaduan Masyarakat. Hak Cipta Dilindungi.</p>
                <div class="flex space-x-4 mt-4 sm:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook text-lg"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter text-lg"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram text-lg"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>

<?php /**PATH C:\pengaduan-masyarakat\resources\views/layouts/app.blade.php ENDPATH**/ ?>