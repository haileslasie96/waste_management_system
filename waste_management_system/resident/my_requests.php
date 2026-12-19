<?php

require_once '../config/auth.php';

requireRole('resident');

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM waste_requests
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$user_id]);

$requests = $stmt->fetchAll();

$progressSteps = [
    'pending' => 'Submitted',
    'approved' => 'Approved',
    'assigned' => 'Worker assigned',
    'in_progress' => 'In progress',
    'completed' => 'Completed',
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Requests | EcoSodo</title>

<link rel="stylesheet" href="../assets/resident.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

    <div class="brand">
        <i class="fas fa-leaf"></i>
        EcoSodo
    </div>

    <ul>

        <li>
            <a href="dashboard.php">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="pickup_request.php">
                <i class="fas fa-trash"></i>
                Request Pickup
            </a>
        </li>

        <li class="active">
            <a href="my_requests.php">
                <i class="fas fa-list"></i>
                My Requests
            </a>
        </li>

    </ul>

    <div class="sidebar-bottom">

        <a href="../auth/logout.php">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>

    </div>

</div>


<div class="main-content">

    <header>

        <div>

            <h2>My Pickup Requests</h2>

            <p>Monitor your waste collection requests</p>

        </div>

    </header>


    <section class="recent-section">

        <div class="section-title">

            <h2>Request History</h2>

            <a href="pickup_request.php">
                + New Request
            </a>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>Request ID</th>

                        <th>Waste Type</th>

                        <th>Neighborhood</th>

                        <th>Preferred Date</th>

                        <th>Submission Date</th>

                        <th>Status</th>

                        <th>Progress</th>

                    </tr>

                </thead>

                <tbody>

                <?php if ($requests): ?>

                    <?php foreach ($requests as $request): ?>

                    <tr>

                        <td>
                            #<?= $request['request_id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['waste_type']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['neighborhood']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $request['preferred_date'] ?? 'Not specified'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['created_at']) ?>
                        </td>

                        <td>

                            <span class="status <?= htmlspecialchars($request['status']) ?>">

                                <?= ucfirst(htmlspecialchars($request['status'])) ?>

                            </span>

                        </td>

                        <td class="progress-cell">
                            <?php if ($request['status'] === 'rejected'): ?>
                                <span class="progress-rejected">
                                    <i class="fas fa-circle-xmark" aria-hidden="true"></i>
                                    Request rejected
                                </span>
                            <?php else: ?>
                                <?php
                                $currentStep = array_search(
                                    $request['status'],
                                    array_keys($progressSteps),
                                    true
                                );
                                $currentStep = $currentStep === false ? 0 : $currentStep;
                                ?>
                                <div class="request-progress" role="list" aria-label="Request progress">
                                    <?php $stepIndex = 0; ?>
                                    <?php foreach ($progressSteps as $stepStatus => $stepLabel): ?>
                                        <div class="progress-step <?= $stepIndex <= $currentStep ? 'is-complete' : '' ?> <?= $stepIndex === $currentStep ? 'is-current' : '' ?>" role="listitem">
                                            <span class="progress-dot" aria-hidden="true"></span>
                                            <span class="progress-label"><?= htmlspecialchars($stepLabel) ?></span>
                                        </div>
                                        <?php $stepIndex++; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7">
                            You have not submitted any requests yet.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

</body>

</html>
