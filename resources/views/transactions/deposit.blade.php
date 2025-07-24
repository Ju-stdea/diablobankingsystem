@include('components.header');
            <!-- User Personal Account Summary Start -->
<div class="container-fluid pt-4 px-4">
    <div class="col-sm-12 col-xl-6 mx-auto mt-4">
        <div class="bg-light rounded h-100 p-4">
            <h6 class="mb-4">Your Account Details</h6>

            <div class="mb-3">
                <label class="form-label">Account Name</label>
                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Account Number</label>
                <div class="input-group">
                    <input type="text" id="accountNumber" class="form-control" value="{{ Auth::user()->account->account_number }}" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="copyAccountNumber()">Copy</button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Account Balance</label>
                <input type="text" class="form-control" value="₦{{ number_format(Auth::user()->account->balance, 2) }}" readonly>
            </div>
        </div>
    </div>
</div>

<script>
    function copyAccountNumber() {
        const accountInput = document.getElementById('accountNumber');
        accountInput.select();
        accountInput.setSelectionRange(0, 99999); // for mobile
        document.execCommand('copy');

        // Optional: show success message
        alert('Account number copied to clipboard!');
    }
</script>

        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>