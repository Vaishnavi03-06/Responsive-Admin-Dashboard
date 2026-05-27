<?php
$conn=mysqli_connect("localhost","root","","labella");
?>
<!doctype html>
<!-- <body> -->
    <head>
        <title>La Bella - Dashboard</title>
        <link rel="stylesheet" href="dashboard.css">
        </head>
        <body>
            <div class="page-header">
                <img src="banner.png" alt="La Bella Banner">
                <div class="header-overlay">
                    <h1>La Bella</h1>
                    <!-- <p>Admin Dashboard</p> -->
                </div>
            </div>
        <div class="wrapper">
            <!--addinf sidebar-->
            <div class="sidebar">
                <div class="sidebar-logo">La Bella</div>
                <ul>
                    <li><a href="dashboard.php">🏠Dashboard</a></li>
                    <li><a href="index.php">📋Bookings</a></li>
                    <li><a href="#">💅Beauticians</a></li>
                    <li><a href="#">📊Reports</a></li>

                </ul>
                </div>

                <!--now the main content-->
                <div class="main">
                    <div class="topnav">
                        <h3>Dashboard</h3>
                        <div class="admin">Admin</div>
                        </div>
                        <div class="cards">
                            <div class="card">
                                <h4>📅Total bookings</h4>
                                <p>25</p>
                        </div>
                        <div class="card">
                            <h4>🕐Today's Appointments</h4>
                            <p>6</p>
                            </div>
                            <div class="card">
                                <h4>💅Beauticians</h4>
                                <p>8</p>
</div>
<div class="card">
    <h4>✨Services</h4>
    <p>7</p>
    </div>
    </div>
    <div class="table-section">
        <h3>Recent Bookings</h3>
        <table border="1">
            <tr>
                <th> ID</th>
                <th>Customer</th>
                <th>Service</th>
                <!-- <th>Data</th> -->
                 <th>date</th>
                <th>Mobile</th>
                <th>Beautician</th>
                </tr>
                <?php $result=mysqli_query($conn,"SELECT * FROM bookings ORDER BY id DESC LIMIT 5");
                while($row=mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id']?> </td>
                    <td><?= $row['customer_name']?></td>
                    <td><?= $row['service_name'] ?></td>
                    <td><?= $row['appointment_date'] ?></td>
                    <td><?= $row['mobile'] ?></td>
                    <td><?= $row['beautician_name'] ?></td>
                    </tr>
                    <?php endwhile; ?>
        </table>
        </div>

        <div class="footer">
            <p>&copy;2026 La Bella. All rights reserved.</p>
            </div>
            </div>
            </div>

</body>
        </html>
