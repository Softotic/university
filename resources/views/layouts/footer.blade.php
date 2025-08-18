{{-- resources/views/layouts/footer.blade.php --}}
<footer class="pt-4 pb-3 mt-auto" style="background-color: #f8b739;">
    <div class="container">
        <div class="row gy-3 align-items-center">

            {{-- Logo / About --}}
            <div class="col-md-4">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-mortarboard-fill"></i> University Portal
                </h5>
            </div>

            {{-- Social Media --}}
            <div class="col-md-4 text-center">
                <h6 class="fw-bold mb-3 text-dark">Connect With Us</h6>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="text-dark fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-dark fs-5"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-dark fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-dark fs-5"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            {{-- Empty Column (for balance) --}}
            <div class="col-md-4"></div>

        </div>

        <hr class="border-dark my-3">

        {{-- Copyright --}}
        <div class="text-center small text-dark">
            <span>&copy; {{ date('Y') }} University Portal. All rights reserved.</span>
        </div>
    </div>
</footer>
