@include('components.header');
<!-- Include jQuery (if not already loaded) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


            <!-- User Personal Account Summary Start -->
        <div class="container-fluid pt-4 px-4">
            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="col-sm-12 col-xl-6 mx-auto mt-4">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Transfer to Another Account</h6>
                    <form method="POST" action="{{ route('transfer') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Bank Name</label>
                            <select id="bank-select" name="bank_name" class="form-control" required>
                                <option value="" disabled selected>Select a Bank</option>
                                <option data-image="/bank-logos/access.png" value="Access Bank">Access Bank</option>
                                <option data-image="/bank-logos/citibank.png" value="Citibank">Citibank</option>
                                <option data-image="/bank-logos/uba.png" value="United Bank for Africa (UBA)">United Bank for Africa (UBA)</option>
                                <option data-image="/bank-logos/gtb.png" value="Guaranty Trust Bank (GTB)">Guaranty Trust Bank (GTB)</option>
                                <option data-image="/bank-logos/firstbank.png" value="First Bank of Nigeria">First Bank of Nigeria</option>
                                <!-- Add all remaining banks here with logo URLs -->
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recipient Account Number</label>
                            <input type="text" name="recipient_account" id="recipient_account" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recipient Name</label>
                            <input type="text" id="recipient_name" class="form-control" readonly>
                        </div>

                      <button type="button" class="btn btn-primary" id="proceedTransferBtn" style="display:none;" data-bs-toggle="modal" data-bs-target="#confirmTransferModal">
                        Continue
                    </button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Content End -->

<!-- Transfer Confirmation Modal -->
<div class="modal fade" id="confirmTransferModal" tabindex="-1" aria-labelledby="confirmTransferModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('transfer') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Confirm Transfer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="bank_name" id="confirm_bank">
        <input type="hidden" name="recipient_account" id="confirm_account">

        <p><strong>Bank:</strong> <span id="confirm_bank_text"></span></p>
        <p><strong>Recipient:</strong> <span id="confirm_name_text"></span></p>
        <p><strong>Account:</strong> <span id="confirm_account_text"></span></p>

        <div class="mb-3">
          <label class="form-label">Amount (₦)</label>
          <input type="number" name="amount" class="form-control" required min="1">
        </div>

        <div class="mb-3">
          <label class="form-label">Your Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Confirm Transfer</button>
      </div>
    </form>
  </div>
</div>

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

<script>
$('#recipient_account').on('blur', function () {
    const account = $(this).val();
    const bank = $('#bank-select').val();

    if (account && bank) {
        $('#recipient_name').val('Checking account...'); // 👈 Show loading text
        $('#proceedTransferBtn').hide(); // Hide button until verified

        $.ajax({
            url: '{{ route("resolve.account") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                account: account,
                bank: bank
            },
            success: function (res) {
                if (res.name) {
                    $('#recipient_name').val(res.name);
                    $('#proceedTransferBtn').show();

                    // Fill modal fields
                    $('#confirm_name_text').text(res.name);
                    $('#confirm_account_text').text(account);
                    $('#confirm_bank_text').text(bank);
                    $('#confirm_account').val(account);
                    $('#confirm_bank').val(bank);
                } else {
                    $('#recipient_name').val('Account not found');
                    $('#proceedTransferBtn').hide();
                }
            },
            error: function () {
                $('#recipient_name').val('Error resolving account');
                $('#proceedTransferBtn').hide();
            }
        });
    }
});

</script>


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