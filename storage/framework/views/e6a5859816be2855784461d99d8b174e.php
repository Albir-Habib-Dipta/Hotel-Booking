<?php $__env->startSection('title', 'Book a Room - LuxStay Hotel'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .booking-header {
        background: linear-gradient(135deg, #1a3c5e, #2d6a9f);
        color: white;
        padding: 3rem 0 2rem;
        text-align: center;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 .2rem rgba(201,168,76,.25);
    }
    .room-option { cursor: pointer; transition: all .2s; }
    .room-option:hover { border-color: var(--accent) !important; background: #fffbf0; }
    .room-option.selected { border-color: var(--accent) !important; background: #fffbf0; }
    .price-summary { background: #f8f5ef; border-radius: 10px; padding: 1.5rem; }
    .price-total { font-size: 1.6rem; font-weight: 800; color: var(--primary); }
    .section-title { color: var(--primary); font-weight: 700; border-bottom: 2px solid var(--accent); padding-bottom: .4rem; margin-bottom: 1.5rem; display: inline-block; }
    .amenity-tag { background:#e9f0f8; border-radius:20px; padding:2px 10px; font-size:.75rem; color:#1a3c5e; margin:2px; display:inline-block; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="booking-header">
    <h2 class="fw-bold"><i class="fas fa-calendar-plus me-2"></i>Book Your Room</h2>
    <p style="opacity:.8">Choose your room and fill in your details</p>
</div>

<div class="container py-5">

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('bookings.store')); ?>" method="POST" id="bookingForm">
        <?php echo csrf_field(); ?>
        <div class="row g-4">

            
            <div class="col-lg-8">

                
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title">Step 1 — Select a Room</h5>
                        <?php if($rooms->count()): ?>
                        <div class="row g-3">
                            <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6">
                                <div class="card room-option border <?php echo e(old('room_id') == $room->id || request('room') == $room->id ? 'selected' : ''); ?>"
                                     onclick="selectRoom(<?php echo e($room->id); ?>, <?php echo e($room->price_per_night); ?>)">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong>Room <?php echo e($room->room_number); ?></strong>
                                            <span class="badge bg-primary"><?php echo e(ucfirst($room->room_type)); ?></span>
                                        </div>
                                        <p class="text-muted small mb-2"><?php echo e($room->description); ?></p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small><i class="fas fa-users me-1 text-muted"></i><?php echo e($room->capacity); ?> guests</small>
                                            <strong style="color:var(--accent)">$<?php echo e(number_format($room->price_per_night, 0)); ?>/night</strong>
                                        </div>
                                        <?php if($room->amenities): ?>
                                        <div class="mt-2">
                                            <?php $__currentLoopData = array_slice(json_decode($room->amenities, true), 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="amenity-tag"><?php echo e($a); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <input type="hidden" name="room_id" id="room_id" value="<?php echo e(old('room_id', request('room'))); ?>" required>
                        <?php else: ?>
                            <p class="text-muted">No rooms are currently available.</p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title">Step 2 — Dates & Guests</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-in Date</label>
                                <input type="date" name="check_in_date" id="check_in_date"
                                       class="form-control <?php $__errorArgs = ['check_in_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('check_in_date')); ?>"
                                       min="<?php echo e(date('Y-m-d')); ?>" required onchange="calcPrice()">
                                <?php $__errorArgs = ['check_in_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-out Date</label>
                                <input type="date" name="check_out_date" id="check_out_date"
                                       class="form-control <?php $__errorArgs = ['check_out_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('check_out_date')); ?>"
                                       min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" required onchange="calcPrice()">
                                <?php $__errorArgs = ['check_out_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Number of Guests</label>
                                <input type="number" name="num_guests"
                                       class="form-control <?php $__errorArgs = ['num_guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('num_guests', 1)); ?>" min="1" max="10" required>
                                <?php $__errorArgs = ['num_guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title">Step 3 — Guest Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="guest_name"
                                       class="form-control <?php $__errorArgs = ['guest_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('guest_name', Auth::user()->name)); ?>" required>
                                <?php $__errorArgs = ['guest_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="guest_email"
                                       class="form-control <?php $__errorArgs = ['guest_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('guest_email', Auth::user()->email)); ?>" required>
                                <?php $__errorArgs = ['guest_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" name="guest_phone"
                                       class="form-control <?php $__errorArgs = ['guest_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('guest_phone', Auth::user()->phone ?? '')); ?>" required>
                                <?php $__errorArgs = ['guest_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Special Requests <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea name="special_requests" class="form-control" rows="3"
                                          placeholder="Any special requirements, dietary needs, or accessibility requests..."><?php echo e(old('special_requests')); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 90px;">
                    <div class="card-header py-3" style="background:var(--primary); color:white; border-radius:12px 12px 0 0;">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-receipt me-2"></i>Booking Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="price-summary mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Room:</span>
                                <strong id="summary-room">Not selected</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Rate:</span>
                                <span id="summary-rate">—</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Nights:</span>
                                <span id="summary-nights">—</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Total:</span>
                                <span class="price-total" id="summary-total">$0</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold" id="submitBtn">
                            <i class="fas fa-check-circle me-2"></i>Confirm Booking
                        </button>
                        <p class="text-muted small text-center mt-2 mb-0">
                            <i class="fas fa-shield-alt me-1"></i>Your booking is secure
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let selectedRoomId   = <?php echo e(old('room_id', request('room', 'null'))); ?>;
    let selectedRoomRate = 0;
    const roomPrices = {
        <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($room->id); ?>: { price: <?php echo e($room->price_per_night); ?>, number: '<?php echo e($room->room_number); ?>', type: '<?php echo e(ucfirst($room->room_type)); ?>' },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    };

    function selectRoom(id, price) {
        selectedRoomId   = id;
        selectedRoomRate = price;
        document.getElementById('room_id').value = id;
        document.querySelectorAll('.room-option').forEach(el => el.classList.remove('selected'));
        event.currentTarget.classList.add('selected');
        updateSummary();
    }

    function calcPrice() { updateSummary(); }

    function updateSummary() {
        const checkIn  = document.getElementById('check_in_date').value;
        const checkOut = document.getElementById('check_out_date').value;

        if (selectedRoomId && roomPrices[selectedRoomId]) {
            const r = roomPrices[selectedRoomId];
            document.getElementById('summary-room').textContent = 'Room ' + r.number + ' (' + r.type + ')';
            document.getElementById('summary-rate').textContent = '$' + r.price.toFixed(2) + '/night';
        }

        if (checkIn && checkOut) {
            const nights = Math.round((new Date(checkOut) - new Date(checkIn)) / 86400000);
            if (nights > 0 && selectedRoomRate > 0) {
                const total = nights * selectedRoomRate;
                document.getElementById('summary-nights').textContent = nights + ' night(s)';
                document.getElementById('summary-total').textContent  = '$' + total.toFixed(2);
            }
        }
    }

    // Init on load if values exist
    if (selectedRoomId && roomPrices[selectedRoomId]) {
        selectedRoomRate = roomPrices[selectedRoomId].price;
        document.querySelectorAll('.room-option').forEach(el => {
            if (el.dataset && el.getAttribute('onclick') && el.getAttribute('onclick').includes(selectedRoomId + ',')) {
                el.classList.add('selected');
            }
        });
        updateSummary();
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Hotel_Management_Upgraded\Hotel_Management_Upgraded\resources\views/booking/create.blade.php ENDPATH**/ ?>