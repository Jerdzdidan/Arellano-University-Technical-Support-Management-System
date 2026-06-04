<!-- Tickets Dashboard Tab -->
<div class="tab-pane fade" id="tickets" role="tabpanel" aria-labelledby="tickets-tab">
    <div class="container px-3 pt-3">
      <div class="d-flex border-bottom justify-content-between align-items-center mb-3">
        <h4>Tickets Dashboard</h4>
      </div>
      <div class="row mb-4">
            <div class="col-12">
                <div class="card dashboard-card text-white bg-success">
                    <div class="card-body d-flex align-items-center">
                        <i class="ri-ticket-line me-2" style="font-size: 2rem;"></i>
                        <div>
                            <h5 class="card-title mb-0">Total Tickets</h5>
                            <h3><?php echo $totalTickets; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Recent Tickets Section -->
        <div class="row">
            <!-- Tickets by Problem Chart -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-secondary-subtle text-center">
                        Tickets by Problem
                    </div>
                    <div class="card-body p-3">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="chartTicketProblem"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Recent Tickets Table -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-secondary-subtle text-center">
                        Most Recent Tickets
                    </div>
                    <div class="card-body p-0" style="height: 300px; display: flex; flex-direction: column;">
                        <div class="table-responsive flex-fill" style="overflow-y: auto;">
                            <table class="table table-striped table-hover table-bordered table-sm mb-0" style="height: 100%;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="myPrimary text-white align-middle py-3 fw-semibold text-center">Ticket #</th>
                                        <th class="myPrimary text-white align-middle py-3 fw-semibold text-center">Problem</th>
                                        <th class="myPrimary text-white align-middle py-3 fw-semibold text-center">Status</th>
                                        <th class="myPrimary text-white align-middle py-3 fw-semibold text-center">Date Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($ticket = mysqli_fetch_assoc($resultRecentTickets)): ?>
                                    <tr>
                                        <td class="align-middle text-center"><?php echo htmlspecialchars($ticket['ticket_number']); ?></td>
                                        <td class="align-middle text-center"><?php echo htmlspecialchars($ticket['problem']); ?></td>
                                        <td class="align-middle text-center"><span class="badge p-2 fw-bold <?php if($ticket['status'] == 'PENDING') {echo 'bg-warning';}else if($ticket['status'] == 'ON-GOING') {echo 'bg-info';}else if($ticket['status'] == 'WAITING-FOR-APPROVAL') {echo 'bg-success text-white';}else{echo 'bg-danger text-white';} ?> border border-dark text-dark"><?php echo htmlspecialchars($ticket['status']); ?></span></td>
                                        <td class="align-middle text-center"><?php echo htmlspecialchars($ticket['date_created']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
