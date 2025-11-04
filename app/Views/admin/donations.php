<?php $page_title = "Donation Statistics - BloodLink"; ?>
<?= $this->include('includes/header') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">Donation Statistics</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Donations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_donations ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hand-holding-heart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Completed Donations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $completed_donations ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Units Collected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_units ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tint fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Active Donors</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php
                                $active_donors = db_connect()->table('users')
                                    ->where('is_donor', 1)
                                    ->where('status', 'active')
                                    ->countAllResults();
                                echo $active_donors;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Blood Type Statistics -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Donations by Blood Type</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Blood Type</th>
                                    <th>Donations</th>
                                    <th>Units</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($blood_type_stats as $stat): 
                                    $percentage = $completed_donations > 0 ? ($stat['count'] / $completed_donations) * 100 : 0;
                                ?>
                                    <tr>
                                        <td><span class="blood-badge"><?= $stat['blood_type'] ?></span></td>
                                        <td><?= $stat['count'] ?></td>
                                        <td><?= $stat['units'] ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: <?= $percentage ?>%;" 
                                                     aria-valuenow="<?= $percentage ?>" 
                                                     aria-valuemin="0" aria-valuemax="100">
                                                    <?= number_format($percentage, 1) ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Donations</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Donor</th>
                                    <th>Blood Type</th>
                                    <th>Units</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_donations as $donation): ?>
                                    <tr>
                                        <td><?= $donation['donor_name'] ?></td>
                                        <td><span class="blood-badge"><?= $donation['blood_type'] ?></span></td>
                                        <td><?= $donation['units_donated'] ?></td>
                                        <td><?= date('M j, Y', strtotime($donation['donation_date'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $donation['status'] == 'completed' ? 'success' : 
                                                       ($donation['status'] == 'scheduled' ? 'warning' : 'secondary'); 
                                            ?>">
                                                <?= ucfirst($donation['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Statistics -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Monthly Donation Trends</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Donations</th>
                                    <th>Units Collected</th>
                                    <th>Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $prev_count = 0;
                                foreach ($monthly_stats as $monthly): 
                                    $trend = $prev_count > 0 ? (($monthly['donation_count'] - $prev_count) / $prev_count) * 100 : 0;
                                    $prev_count = $monthly['donation_count'];
                                ?>
                                    <tr>
                                        <td><?= date('F Y', strtotime($monthly['month'] . '-01')) ?></td>
                                        <td><?= $monthly['donation_count'] ?></td>
                                        <td><?= $monthly['units'] ?></td>
                                        <td>
                                            <?php if ($trend > 0): ?>
                                                <span class="text-success">
                                                    <i class="fas fa-arrow-up"></i> +<?= number_format($trend, 1) ?>%
                                                </span>
                                            <?php elseif ($trend < 0): ?>
                                                <span class="text-danger">
                                                    <i class="fas fa-arrow-down"></i> <?= number_format($trend, 1) ?>%
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('includes/footer') ?>