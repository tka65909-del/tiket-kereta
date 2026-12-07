<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <!-- Header dengan Gradasi Warna Biru KAI -->
     <?php $__env->slot('header', null, []); ?> 
        <div class="bg-gradient-to-r from-blue-700 to-blue-500 -m-6 p-6 text-white shadow-md flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl leading-tight">
                    <?php echo e(__('Detail & Kelola Pemesanan Tiket')); ?>

                </h2>
                <p class="text-blue-100 text-sm mt-1">Informasi lengkap detail perjalanan kereta api Anda.</p>
            </div>
            <div>
                <a href="<?php echo e(route('bookings.index')); ?>" class="bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition duration-150 text-sm">
                    &larr; Kembali ke Riwayat
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <!-- Konten Utama -->
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Card Utama -->
            <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-blue-600 space-y-6">
                
                <div class="flex justify-between items-center border-b pb-4">
                    <div>
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            Kode Booking: TRK-<?php echo e($booking->id); ?>842
                        </span>
                        <h3 class="text-2xl font-bold text-blue-900 mt-2">
                            <?php echo e($booking->schedule->train->name ?? 'Kereta'); ?> 
                            <span class="text-gray-500 font-normal text-lg">(<?php echo e($booking->schedule->train->code ?? '-'); ?>)</span>
                        </h3>
                    </div>
                    <div>
                        <span class="px-3 py-1.5 text-xs rounded-full font-bold uppercase tracking-wider 
                            <?php echo e($booking->status == 'cancelled' ? 'bg-red-100 text-red-800 border border-red-300' : 'bg-green-100 text-green-800 border border-green-300'); ?>">
                            <?php echo e(ucfirst($booking->status)); ?>

                        </span>
                    </div>
                </div>

                <!-- Informasi Detail Perjalanan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-blue-50 p-6 rounded-xl">
                    <div class="space-y-3">
                        <p class="text-sm text-gray-600">Rute Perjalanan:</p>
                        <p class="text-lg font-bold text-gray-800">
                            🚉 <?php echo e($booking->schedule->departure_station); ?> &nbsp;&rarr;&nbsp; <?php echo e($booking->schedule->arrival_station); ?>

                        </p>
                        <p class="text-sm text-gray-600">Jadwal Keberangkatan:</p>
                        <p class="text-base font-semibold text-gray-800">🕒 <?php echo e($booking->schedule->departure_time); ?></p>
                    </div>

                    <div class="space-y-3">
                        <p class="text-sm text-gray-600">Informasi Kursi & Penumpang:</p>
                        <p class="text-base font-semibold text-gray-800">💺 <?php echo e($booking->carriage ?? 'Gerbong 1'); ?> - Kursi <?php echo e($booking->seat_number ?? '1A'); ?></p>
                        <p class="text-base font-semibold text-gray-800">👤 <?php echo e($booking->seat_booked); ?> Penumpang Dewasa</p>
                    </div>
                </div>

                <!-- Total Pembayaran -->
                <div class="flex justify-between items-center pt-2 border-t">
                    <span class="text-gray-600 font-medium">Total Pembayaran:</span>
                    <span class="text-green-600 font-bold text-2xl">
                        Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?>

                    </span>
                </div>

                <!-- Tombol Navigasi Bawah -->
                <div class="pt-4 flex gap-3">
                    <a href="<?php echo e(route('bookings.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow transition">
                        &larr; Kembali ke Riwayat
                    </a>
                    <a href="<?php echo e(route('bookings.download', $booking->id)); ?>" class="bg-blue-600 text-white text-center px-4 py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 shadow transition">
    📥 Unduh PDF
</a>
                </div>

            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\tiket-kereta\resources\views/bookings/show.blade.php ENDPATH**/ ?>