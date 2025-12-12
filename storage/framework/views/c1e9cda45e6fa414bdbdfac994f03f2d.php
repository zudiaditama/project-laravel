

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold">Pengaduan Saya</h1>
            <a href="<?php echo e(route('citizen.complaints.create')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> Buat Pengaduan Baru
            </a>
        </div>

        <!-- Filter & Search -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form action="<?php echo e(route('citizen.complaints.index')); ?>" method="GET" class="flex gap-4 flex-wrap">
                <div class="flex-1 min-w-xs">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                        placeholder="Cari berdasarkan judul..." class="w-full px-4 py-2 border rounded-lg">
                </div>
                <select name="status" class="px-4 py-2 border rounded-lg">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="processing" <?php echo e(request('status') == 'processing' ? 'selected' : ''); ?>>Sedang Diproses</option>
                    <option value="resolved" <?php echo e(request('status') == 'resolved' ? 'selected' : ''); ?>>Selesai</option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Ditolak</option>
                </select>
                <select name="category" class="px-4 py-2 border rounded-lg">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                <a href="<?php echo e(route('citizen.complaints.index')); ?>" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    Reset
                </a>
            </form>
        </div>

        <!-- Complaints List -->
        <?php if($complaints->count()): ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h2 class="text-xl font-bold text-gray-900">
                                        <a href="<?php echo e(route('citizen.complaints.show', $complaint)); ?>" class="hover:text-blue-600">
                                            <?php echo e($complaint->title); ?>

                                        </a>
                                    </h2>
                                    <p class="text-gray-600 text-sm mt-1"><?php echo e(Str::limit($complaint->description, 100)); ?></p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-white text-sm font-semibold <?php echo e($complaint->getStatusColorAttribute()); ?>">
                                    <?php echo e($complaint->getStatusLabelAttribute()); ?>

                                </span>
                            </div>

                            <div class="flex gap-4 text-sm text-gray-600 mb-3">
                                <span>
                                    <i class="fas fa-tag mr-1"></i>
                                    <span class="bg-gray-100 px-2 py-1 rounded"><?php echo e($complaint->category->name); ?></span>
                                </span>
                                <span>
                                    <i class="fas fa-calendar mr-1"></i>
                                    <?php echo e($complaint->created_at->format('d M Y')); ?>

                                </span>
                                <span>
                                    <i class="fas fa-comments mr-1"></i>
                                    <?php echo e($complaint->comments()->count()); ?> Balasan
                                </span>
                            </div>

                            <div class="flex gap-2">
                                <a href="<?php echo e(route('citizen.complaints.show', $complaint)); ?>" class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                                </a>
                                <?php if($complaint->canBeEdited()): ?>
                                    <a href="<?php echo e(route('citizen.complaints.edit', $complaint)); ?>" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                <?php endif; ?>
                                <?php if($complaint->canBeCancelled()): ?>
                                    <form action="<?php echo e(route('citizen.complaints.cancel', $complaint)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700" onclick="return confirm('Yakin?')">
                                            <i class="fas fa-ban"></i> Batalkan
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                <?php echo e($complaints->links()); ?>

            </div>
        <?php else: ?>
            <div class="bg-gray-50 rounded-lg text-center py-12">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 mb-4">Anda belum memiliki pengaduan</p>
                <a href="<?php echo e(route('citizen.complaints.create')); ?>" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i> Buat Pengaduan Pertama
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\pengaduan-masyarakat\resources\views/citizen/complaints/index.blade.php ENDPATH**/ ?>