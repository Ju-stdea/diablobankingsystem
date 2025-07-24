<?php
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Account;#

$account = Account::where('user_id', Auth::id())->first();
$transactions = $account->transactions()->latest()->get();
?>
@include('components.header');
            <!-- User Personal Account Summary Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <!-- Account Balance -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-wallet fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Account Balance</p>
                                <h6 class="mb-0">₦{{ $account->balance }}</h6>
                            </div>
                           <a href="{{ route('deposit.form') }}"> <button type="button" class="btn btn-primary m-2">Add Money</button></a>
                        </div>
                    </div>

                    <!-- Last Transaction -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-exchange-alt fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Last Transaction</p>
                                <h6 class="mb-0">₦0.00 - Debit</h6>
                            </div>
                             <a href="{{ route('withdraw.form') }}"> <button type="button" class="btn btn-primary m-2">Transfer</button></a>
                        </div>
                    </div>

                    <!-- Loan Status -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-hand-holding-usd fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Loan Status</p>
                                <h6 class="mb-0">₦0.00 Remaining</h6>
                            </div>
                        </div>
                    </div>

                    <!-- Last Login -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-clock fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Last Login</p>
                                <h6 class="mb-0">08 Jul 2025, 10:23 AM</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- User Personal Account Summary End -->


            <!-- Recent Sales Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Recent Salse</h6>
                        <a href="">Show All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-dark">
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $txn)
                                    <tr>
                                        <td>{{ $txn->created_at->format('d M Y') }}</td>
                                        <td>{{ ucfirst($txn->type) }}</td>
                                        <td>₦{{ number_format($txn->amount, 2) }}</td>
                                        <td>{{ $txn->description ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No transactions yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Recent Sales End -->
        </div>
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