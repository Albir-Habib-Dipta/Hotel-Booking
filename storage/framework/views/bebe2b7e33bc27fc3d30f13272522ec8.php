<?php $__env->startSection('title', 'LuxStay Hotel - Welcome'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .hero {
        background: linear-gradient(135deg, #1a3c5e 0%, #2d6a9f 100%);
        color: white;
        padding: 100px 0 80px;
        text-align: center;
    }
    .hero h1 { font-size: 3rem; font-weight: 800; letter-spacing: 1px; }
    .hero p  { font-size: 1.2rem; opacity: .85; }
    .hero .btn-gold { font-size: 1.1rem; padding: 12px 36px; border-radius: 50px; }

    .room-card { transition: transform .25s, box-shadow .25s; }
    .room-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .room-card .badge { font-size: .8rem; }
    .price-tag { font-size: 1.4rem; font-weight: 700; color: var(--accent); }

    .feature-icon { font-size: 2.5rem; color: var(--accent); margin-bottom: 1rem; }

    .amenity-badge {
        display: inline-block;
        background: #e9f0f8;
        color: #1a3c5e;
        border-radius: 20px;
        padding: 3px 10px;
        font-size: .75rem;
        margin: 2px;
        font-weight: 500;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<section class="hero">
    <div class="container">
        <p class="text-uppercase small mb-2" style="letter-spacing:3px; color: var(--accent);">Welcome to LuxStay</p>
        <h1>Experience Luxury <br>Like Never Before</h1>
        <p class="mt-3 mb-4">Premium rooms, world-class service, and unforgettable memories await you.</p>
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('bookings.create')); ?>" class="btn btn-gold btn-lg">
                <i class="fas fa-calendar-plus me-2"></i>Book Your Stay
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-gold btn-lg me-3">
                <i class="fas fa-user-plus me-2"></i>Get Started
            </a>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-light btn-lg">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </a>
        <?php endif; ?>
    </div>
</section>


<section class="py-5 bg-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="feature-icon"><i class="fas fa-wifi"></i></div>
                <h5>Free High-Speed WiFi</h5>
                <p class="text-muted">Stay connected throughout your stay with complimentary ultra-fast WiFi.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon"><i class="fas fa-concierge-bell"></i></div>
                <h5>24/7 Room Service</h5>
                <p class="text-muted">Our dedicated staff are available around the clock for your every need.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h5>Safe & Secure Booking</h5>
                <p class="text-muted">Your bookings and personal data are fully protected and encrypted.</p>
            </div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:var(--primary)">Our Rooms & Suites</h2>
            <p class="text-muted">Choose from our selection of premium accommodations</p>
        </div>

        <?php if($featuredRooms->count()): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $featuredRooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="card room-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1 fw-bold">Room <?php echo e($room->room_number); ?></h5>
                                <span class="badge bg-primary"><?php echo e(ucfirst($room->room_type)); ?></span>
                            </div>
                            <div class="text-end">
                                <div class="price-tag">$<?php echo e(number_format($room->price_per_night, 0)); ?></div>
                                <small class="text-muted">/ night</small>
                            </div>
                        </div>

                        <p class="text-muted small mb-3"><?php echo e($room->description); ?></p>

                        <div class="mb-3">
                            <small class="text-muted"><i class="fas fa-users me-1"></i>Up to <?php echo e($room->capacity); ?> guests</small>
                        </div>

                        <?php if($room->amenities): ?>
                        <div class="mb-3">
                            <?php $__currentLoopData = json_decode($room->amenities, true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="amenity-badge"><i class="fas fa-check me-1"></i><?php echo e($amenity); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>

                        <div class="mt-auto pt-2">
                            <?php if(auth()->guard()->check()): ?>
                                <a href="<?php echo e(route('bookings.create')); ?>?room=<?php echo e($room->id); ?>" class="btn btn-gold w-100">
                                    <i class="fas fa-calendar-check me-1"></i>Book Now
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Book
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-door-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No rooms available at the moment. Please check back soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Hotel_Management_Upgraded\Hotel_Management_Upgraded\resources\views/home.blade.php ENDPATH**/ ?>