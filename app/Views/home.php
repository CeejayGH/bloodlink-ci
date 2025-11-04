<?= $this->include('templates/header') ?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Save Lives, Donate Blood</h1>
        <p class="lead">Join thousands of donors helping patients in need across the country</p>
        <div class="mt-4">
            <?php if (!session()->get('logged_in')): ?>
                <a href="<?= base_url('register') ?>" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-user-plus"></i> Become a Donor
                </a>
                <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </a>
            <?php else: ?>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
                <a href="<?= base_url('search') ?>" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-search"></i> Find Donors
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-danger mb-3"></i>
                    <h3>Join Community</h3>
                    <p>Become part of our life-saving community of blood donors</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-hand-holding-heart fa-3x text-danger mb-3"></i>
                    <h3>Easy Donation</h3>
                    <p>Simple process to register and schedule blood donations</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-heartbeat fa-3x text-danger mb-3"></i>
                    <h3>Save Lives</h3>
                    <p>Your donation can save up to 3 lives. Make a difference today</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <h2>Why Donate Blood?</h2>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Save lives in your community</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Free health screening</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Help patients in emergencies</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Support cancer treatments</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Aid in surgical procedures</li>
            </ul>
        </div>
        <div class="col-md-6">
            <h2>Blood Type Compatibility</h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Can Donate To</th>
                            <th>Can Receive From</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>O+</strong></td>
                            <td>O+, A+, B+, AB+</td>
                            <td>O+, O-</td>
                        </tr>
                        <tr>
                            <td><strong>O-</strong></td>
                            <td>All Blood Types</td>
                            <td>O-</td>
                        </tr>
                        <tr>
                            <td><strong>A+</strong></td>
                            <td>A+, AB+</td>
                            <td>A+, A-, O+, O-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>