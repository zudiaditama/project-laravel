

<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Detail Pengaduan</h1>
            <a href="<?php echo e(route('admin.complaints.index')); ?>" class="text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Complaint Detail Card -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-2xl font-bold"><?php echo e($complaint->title); ?></h2>
                            <p class="text-gray-600 mt-2">
                                <span class="font-semibold">Kategori:</span> <?php echo e($complaint->category->name); ?>

                            </p>
                        </div>
                        <span class="px-4 py-2 rounded-full text-white text-sm font-semibold <?php echo e($complaint->getStatusColorAttribute()); ?>">
                            <?php echo e($complaint->getStatusLabelAttribute()); ?>

                        </span>
                    </div>

                    <div class="border-t pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Nomor Pengaduan</p>
                                <p class="font-semibold">#<?php echo e(str_pad($complaint->id, 6, '0', STR_PAD_LEFT)); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Dibuat Oleh</p>
                                <p class="font-semibold"><?php echo e($complaint->user->name); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Alamat</p>
                                <p class="font-semibold"><?php echo e($complaint->address ?? 'N/A'); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Nomor HP</p>
                                <p class="font-semibold">
                                    <?php if($complaint->phone): ?>
                                        <a href="tel:<?php echo e($complaint->phone); ?>" class="text-blue-600 hover:underline"><?php echo e($complaint->phone); ?></a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-600">Dibuat Pada</p>
                                <p class="font-semibold"><?php echo e($complaint->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?></p>
                            </div>
                            <?php if($complaint->processed_at): ?>
                            <div>
                                <p class="text-gray-600">Mulai Diproses</p>
                                <p class="font-semibold"><?php echo e($complaint->processed_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if($complaint->resolved_at): ?>
                            <div>
                                <p class="text-gray-600">Selesai Pada</p>
                                <p class="font-semibold"><?php echo e($complaint->resolved_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if($complaint->assigned_to): ?>
                            <div>
                                <p class="text-gray-600">Ditugaskan Ke</p>
                                <p class="font-semibold"><?php echo e($complaint->assignedAdmin->name ?? 'N/A'); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h3 class="font-bold mb-2">Deskripsi</h3>
                        <p class="text-gray-700 whitespace-pre-wrap"><?php echo e($complaint->description); ?></p>
                    </div>
                </div>

                <!-- Media -->
                <?php if($complaint->media()->count()): ?>
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Lampiran (<?php echo e($complaint->media()->count()); ?>)</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <?php $__currentLoopData = $complaint->media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative group">
                                <?php if($media->isImage()): ?>
                                    <img src="<?php echo e($media->getUrlAttribute()); ?>" alt="Complaint media" class="w-full h-40 object-cover rounded-lg">
                                <?php else: ?>
                                    <div class="w-full h-40 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-video text-3xl text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                                <a href="<?php echo e($media->getUrlAttribute()); ?>" target="_blank" class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <i class="fas fa-download text-white text-2xl"></i>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Admin Response -->
                    <?php if($complaint->admin_response): ?>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="font-bold mb-2 text-blue-900">Tanggapan Admin</h3>
                    <p class="text-gray-700 whitespace-pre-wrap"><?php echo e($complaint->admin_response); ?></p>
                    <?php if($complaint->processed_at): ?>
                        <p class="text-sm text-gray-600 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                        Diproses pada: <?php echo e($complaint->processed_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?>

                        </p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Comments Section -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4">
                        <i class="fas fa-comments mr-2"></i> Komunikasi (<?php echo e($complaint->comments()->count()); ?>)
                    </h3>

                    <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                        <?php $__empty_1 = true; $__currentLoopData = $complaint->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="border rounded-lg p-4 <?php echo e($comment->user_type === 'admin' ? 'bg-blue-50' : 'bg-gray-50'); ?>">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-semibold">
                                            <?php echo e($comment->user->name); ?>

                                            <?php if($comment->user_type === 'admin'): ?>
                                                <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded-full">Admin</span>
                                            <?php else: ?>
                                                <span class="text-xs bg-gray-200 text-gray-800 px-2 py-1 rounded-full">Masyarakat</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-sm text-gray-600"><?php echo e($comment->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?></p>
                                    </div>
                                </div>
                                <p class="text-gray-700 whitespace-pre-wrap"><?php echo e($comment->content); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-gray-600 text-center py-4">Belum ada komunikasi</p>
                        <?php endif; ?>
                    </div>

                    <!-- Add Comment Form -->
                    <div class="border-t pt-4">
                        <form action="<?php echo e(route('admin.complaints.add-response', $complaint)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <textarea name="content" rows="3" placeholder="Tulis tanggapan admin..." required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-paper-plane mr-2"></i> Kirim Tanggapan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Actions -->
            <div class="space-y-6">
                <!-- Status Update -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Ubah Status</h3>
                    <form action="<?php echo e(route('admin.complaints.update-status', $complaint)); ?>" method="POST" class="space-y-3">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">-- Pilih Status --</option>
                            <option value="pending" <?php echo e($complaint->status === 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="processing" <?php echo e($complaint->status === 'processing' ? 'selected' : ''); ?>>Sedang Diproses</option>
                            <option value="resolved" <?php echo e($complaint->status === 'resolved' ? 'selected' : ''); ?>>Selesai</option>
                            <option value="rejected" <?php echo e($complaint->status === 'rejected' ? 'selected' : ''); ?>>Ditolak</option>
                        </select>
                        <textarea name="admin_response" rows="4" placeholder="Tanggapan (opsional)" maxlength="1000"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i> Perbarui Status
                        </button>
                    </form>
                </div>

                <!-- Assign to Admin -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Tugaskan ke Admin</h3>
                    <form action="<?php echo e(route('admin.complaints.assign', $complaint)); ?>" method="POST" class="space-y-3">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <select name="assigned_to" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">-- Pilih Admin --</option>
                            <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($admin->id); ?>" <?php echo e($complaint->assigned_to === $admin->id ? 'selected' : ''); ?>>
                                    <?php echo e($admin->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-check mr-2"></i> Tugaskan
                        </button>
                    </form>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Aksi</h3>
                    <div class="space-y-2">
                        <?php if(!$complaint->is_archived): ?>
                            <form action="<?php echo e(route('admin.complaints.archive', $complaint)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="w-full px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                                    <i class="fas fa-archive mr-2"></i> Arsipkan
                                </button>
                            </form>
                        <?php else: ?>
                            <form action="<?php echo e(route('admin.complaints.restore', $complaint)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                                    <i class="fas fa-redo mr-2"></i> Pulihkan
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- History -->
                <?php if($complaint->history()->count()): ?>
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Riwayat Perubahan</h3>
                    <div class="space-y-3 text-sm max-h-64 overflow-y-auto">
                        <?php $__currentLoopData = $complaint->history()->latest()->limit(10)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border-l-2 border-gray-300 pl-3">
                                <p class="font-semibold"><?php echo e($hist->getActionLabelAttribute()); ?></p>
                                <p class="text-gray-600"><?php echo e($hist->description); ?></p>
                                <p class="text-gray-500 text-xs"><?php echo e($hist->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i')); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\pengaduan-masyarakat\resources\views/admin/complaints/show.blade.php ENDPATH**/ ?>