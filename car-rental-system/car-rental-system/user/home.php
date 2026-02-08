<?php
// user/home.php
// Include common header (navigation, CSS, etc.)
include "../include/header.php";
?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left: Hero Text -->
            <div class="col-md-7">
                <p class="text-uppercase">New In Stock</p>
                <h1>Upgrade Your Driving Experience</h1>
                <p>
                    Rent premium cars at affordable prices with secure booking,
                    <strong>refundable deposit</strong> and real-time availability.
                </p>

                <!-- About Us button -->
                <a href="about_us.php" class="btn btn-light me-2">
                    About Us
                </a>
            </div>

            <!-- Right: Quick Booking Box -->
            <div class="col-md-5">
                <div class="booking-box">
                    <h5 class="mb-3">Quick Booking</h5>

                    <!-- Quick booking form -->
                    <form action="car_list.php" method="GET">

                        <!-- Rental date input -->
                        <div class="mb-2">
                            <label class="form-label">Rental Date</label>
                            <input type="date"
                                   id="rental_date"
                                   name="rental_date"
                                   class="form-control"
                                   required>
                        </div>

                        <!-- Rental time input -->
                        <div class="mb-2">
                            <label class="form-label">Rental Time</label>
                            <input type="time"
                                   id="rental_time"
                                   name="rental_time"
                                   class="form-control"
                                   required>
                        </div>

                        <!-- Rental duration input -->
                        <div class="mb-3">
                            <label class="form-label">Duration (Days)</label>
                            <input type="number"
                                   id="duration_days"
                                   name="duration_days"
                                   class="form-control"
                                   min="1"
                                   max="14"
                                   value="1"
                                   required>
                        </div>

                        <!-- Rental summary (updated by JavaScript) -->
                        <div id="rental_result"
                             class="mb-3 text-center fw-bold"
                             style="display:none;">
                        </div>

                        <!-- Hidden values calculated by JavaScript -->
                        <input type="hidden" name="start_datetime" id="start_datetime">
                        <input type="hidden" name="end_datetime" id="end_datetime">

                        <!-- Submit booking form -->
                        <button type="submit"
                                class="btn btn-primary w-100">
                            Choose Car
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Booking logic JavaScript -->
<script src="../assets/js/booking.js"></script>

<?php
// Include common footer
include "../include/footer.php";
?>