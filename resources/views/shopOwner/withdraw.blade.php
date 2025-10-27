@extends('shopOwner.layout.app')

@section('content')
    <!-- Header Section -->
    <div class="bg-primary bg-gradient text-white p-3 p-md-4 p-lg-5 mb-3 mb-md-4 mb-lg-5 mx-n3 mx-md-n4 px-3 px-md-4">
        <div class="row align-items-center">
            <div class="col-12">
                <h1 class="m-0 mb-1 mb-md-2 fs-2 fs-md-1 fs-lg-3 fw-bold">
                    <i class="bi bi-wallet me-2"></i>Withdrawal
                </h1>
                <p class="m-0 fs-6 fs-md-5">Manage your earnings and payouts</p>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12 col-sm-6">
            <div class="card border-0 h-100" style="border-radius: 20px; background: linear-gradient(135deg, #2ECC71, #27AE60);">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-graph-up-arrow text-white fs-4 me-3"></i>
                        <div>
                            <p class="text-white-50 small mb-0">Total Earnings</p>
                            <h3 class="text-white fw-bold mb-0">₹85,420</h3>
                        </div>
                    </div>
                    <p class="text-white-50 small mb-0">All time</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6">
            <div class="card border-0 h-100" style="border-radius: 20px; background: linear-gradient(135deg, #0D6EFD, #0056D2);">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-wallet text-white fs-4 me-3"></i>
                        <div>
                            <p class="text-white-50 small mb-0">This Week</p>
                            <h3 class="text-white fw-bold mb-0">₹14,250</h3>
                        </div>
                    </div>
                    <p class="text-white-50 small mb-0">
                        <i class="bi bi-arrow-up"></i> +18% vs last week
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Available for Withdrawal -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
        <div class="card-body p-3 p-md-4">
            <h5 class="fw-bold mb-3">Available for Withdrawal</h5>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="fw-bold mb-0">₹36,750</h2>
                </div>
                <div class="bg-info bg-opacity-10 rounded-circle p-3">
                    <i class="bi bi-wallet text-info fs-4"></i>
                </div>
            </div>
            <button class="btn btn-primary btn-lg w-100 rounded-pill py-3" data-bs-toggle="modal" data-bs-target="#withdrawModal">
                Request Withdrawal
            </button>
        </div>
    </div>

    <!-- Bank Account Section -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px;">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Bank Account</h5>
                <button class="btn btn-outline-secondary btn-sm">Change</button>
            </div>
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                    <i class="bi bi-building text-primary fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">State Bank of India</h6>
                    <p class="text-muted small mb-0">Account: ****6789</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal History -->
    <div class="mb-4">
        <h4 class="fw-bold mb-3">Withdrawal History</h4>
        
        <div class="card border-0 shadow-sm mb-2" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">₹12,500</h5>
                        <p class="text-muted small mb-0">WD001</p>
                        <p class="text-muted small mb-0">2025-10-12 • TXN123456789</p>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i>Completed
                    </span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-2" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">₹8,200</h5>
                        <p class="text-muted small mb-0">WD002</p>
                        <p class="text-muted small mb-0">2025-10-08 • TXN123456788</p>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i>Completed
                    </span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-2" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">₹15,000</h5>
                        <p class="text-muted small mb-0">WD003</p>
                        <p class="text-muted small mb-0">2025-10-15 • TXN123456787</p>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                        <i class="bi bi-clock-fill me-1"></i>Pending
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Modal -->
    <div class="modal fade" id="withdrawModal" tabindex="-1" aria-labelledby="withdrawModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-3">
                    <h5 class="modal-title fw-bold" id="withdrawModalLabel">Request Withdrawal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Available Balance -->
                    <div class="bg-light rounded p-3 mb-3">
                        <p class="text-muted small mb-1">Available Balance</p>
                        <h4 class="text-primary fw-bold mb-0">₹36,750</h4>
                    </div>

                    <!-- Withdrawal Amount -->
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-2">Withdrawal Amount</label>
                        <input type="number" class="form-control form-control-lg" placeholder="Enter amount" id="withdrawAmount">
                        
                        <!-- Quick Selection Buttons -->
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-light border rounded-pill" onclick="setAmount(5000)">₹5k</button>
                            <button type="button" class="btn btn-light border rounded-pill" onclick="setAmount(10000)">₹10k</button>
                            <button type="button" class="btn btn-light border rounded-pill" onclick="setAmount(20000)">₹20k</button>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="mb-3">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <small class="text-muted">• Withdrawals are processed within 2-3 business days</small>
                            </li>
                            <li>
                                <small class="text-muted">• Minimum withdrawal amount: ₹500</small>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setAmount(amount) {
            document.getElementById('withdrawAmount').value = amount;
        }
    </script>
@endsection

