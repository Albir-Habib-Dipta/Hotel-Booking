<?php $__env->startSection('title', 'Dashboard - LuxStay Hotel'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card { border-radius: 14px; border: none; overflow: hidden; }
    .stat-icon { font-size: 2rem; opacity: .9; }
    .stat-number { font-size: 2.2rem; font-weight: 800; }
    .welcome-banner {
        background: linear-gradient(135deg, #1a3c5e, #2d6a9f);
        color: white;
        border-radius: 14px;
        padding: 2rem 2.5rem;
    }
    .role-badge {
        background: var(--accent);
        color: white;
        border-radius: 20px;
        padding: 3px 14px;
        font-size: .8rem;
        font-weight: 600;
    }
    .status-badge { border-radius: 20px; padding: 4px 12px; font-size: .78rem; font-weight: 600; }
    .badge-pending   { background: #fff3cd; color: #856404; }
    .badge-confirmed { background: #d1e7dd; color: #0f5132; }
    .badge-cancelled { background: #f8d7da; color: #842029; }
    .badge-completed { background: #cff4fc; color: #055160; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">

    
    <div class="welcome-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <p class="mb-1 small" style="opacity:.75">Good to see you again,</p>
            <h3 class="fw-bold mb-1"><?php echo e($user->name); ?></h3>
            <span class="role-badge"><i class="fas fa-star me-1"></i><?php echo e(ucfirst($user->role)); ?></span>
        </div>
        <a href="<?php echo e(route('bookings.create')); ?>" class="btn btn-gold">
            <i class="fas fa-plus me-2"></i>New Booking
        </a>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100" style="background:#1a3c5e; color:white;">
                <div class="stat-icon mb-2"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-number"><?php echo e($stats['total_bookings']); ?></div>
                <div class="small" style="opacity:.8">Total Bookings</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100" style="background:#c9a84c; color:white;">
                <div class="stat-icon mb-2"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?php echo e($stats['active_bookings']); ?></div>
                <div class="small" style="opacity:.8">Active Bookings</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100" style="background:#198754; color:white;">
                <div class="stat-icon mb-2"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number"><?php echo e($stats['completed_bookings']); ?></div>
                <div class="small" style="opacity:.8">Completed</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100" style="background:#0dcaf0; color:white;">
                <div class="stat-icon mb-2"><i class="fas fa-door-open"></i></div>
                <div class="stat-number"><?php echo e($stats['available_rooms']); ?></div>
                <div class="small" style="opacity:.8">Rooms Available</div>
            </div>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3"
             style="background:var(--primary); color:white; border-radius:12px 12px 0 0;">
            <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Recent Bookings</h6>
            <a href="<?php echo e(route('bookings.my')); ?>" class="btn btn-sm btn-gold">View All</a>
        </div>
        <div class="card-body p-0">
            <?php if($recentBookings->count()): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="ps-4">
                                    <strong>Room <?php echo e($booking->room->room_number ?? 'N/A'); ?></strong><br>
                                    <small class="text-muted"><?php echo e(ucfirst($booking->room->room_type ?? '')); ?></small>
                                </td>
                                <td><?php echo e(\Carbon\Carbon::parse($booking->check_in_date)->format('d M Y')); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($booking->check_out_date)->format('d M Y')); ?></td>
                                <td class="fw-semibold">$<?php echo e(number_format($booking->total_price, 2)); ?></td>
                                <td>
                                    <span class="badge status-badge badge-<?php echo e($booking->status); ?>">
                                        <?php echo e(ucfirst($booking->status)); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">You haven't made any bookings yet.</p>
                    <a href="<?php echo e(route('bookings.create')); ?>" class="btn btn-gold">
                        <i class="fas fa-calendar-plus me-2"></i>Book Your First Room
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Hotel_Management_Upgraded\Hotel_Management_Upgraded\resources\views/dashboard.blade.php ENDPATH**/ ?>