<?php 
include 'session.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<style>
#sidebar{position:relative;margin-top:-20px}
#content{position:relative;margin-left:210px}
@media screen and (max-width: 600px) {
  #content {
    position:relative;margin-left:auto;margin-right:auto;
  }
}
</style>
</head>

<body style="color:black">
  <?php
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
?>
    <div id="header">
        <?php include 'header.php';?>
    </div>
    <div id="sidebar">
        <?php $active="query"; include 'sidebar.php'; ?>
    </div>
    <div id="content">
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 lg-12 sm-12">
                        <h1 class="page-title">Contact Us Query</h1>
                    </div>
                </div>
                <hr>
                <?php
                // Database connection test
                include 'conn.php';
                if (!$conn) {
                    echo "<div class='alert alert-danger'>Database connection failed: " . mysqli_connect_error() . "</div>";
                } else {
                    echo "<div class='alert alert-info'>Database connection successful</div>";
                    
                    // First, let's check all queries in the table
                    $check_query = "SELECT COUNT(*) as total FROM contact_query";
                    $check_result = mysqli_query($conn, $check_query);
                    $total_rows = mysqli_fetch_assoc($check_result)['total'];
                    echo "<div class='alert alert-info'>Total queries in database: " . $total_rows . "</div>";
                    
                    // Now let's check queries with status = 0
                    $check_pending = "SELECT COUNT(*) as pending FROM contact_query WHERE query_status=0";
                    $pending_result = mysqli_query($conn, $check_pending);
                    $pending_rows = mysqli_fetch_assoc($pending_result)['pending'];
                    echo "<div class='alert alert-info'>Pending queries (status=0): " . $pending_rows . "</div>";
                    
                    // Main query to display results
                    $sql = "SELECT * FROM contact_query ORDER BY query_id DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    if (!$result) {
                        echo "<div class='alert alert-danger'>Query failed: " . mysqli_error($conn) . "</div>";
                    } else {
                        ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Query ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Contact Number</th>
                                                <th>Message</th>
                                                <th>Status</th>
                                                <th>Posting Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        if(mysqli_num_rows($result) > 0) {
                                            while($row = mysqli_fetch_assoc($result)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['query_id']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['query_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['query_mail']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['query_number']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['query_message']); ?></td>
                                                    <td><?php echo ($row['query_status'] == 0) ? 'Pending' : 'Read'; ?></td>
                                                    <td><?php echo htmlspecialchars($row['query_date']); ?></td>
                                                    <td>
                                                        <?php if($row['query_status'] == 0): ?>
                                                            <a href="query_status.php?id=<?php echo $row['query_id']; ?>" 
                                                               class="btn btn-success">Mark as Read</a>
                                                        <?php endif; ?>
                                                        <a href="delete_query.php?id=<?php echo $row['query_id']; ?>" 
                                                           onclick="return confirm('Are you sure you want to delete this query?');" 
                                                           class="btn btn-danger">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="8" class="text-center">No queries found</td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
<?php
} else {
    echo '<div class="alert alert-danger"><b> Please Login First To Access Admin Portal.</b></div>';
    ?>
    <form method="post" name="" action="login.php" class="form-horizontal">
        <div class="form-group">
            <div class="col-sm-8 col-sm-offset-4" style="float:left">
                <button class="btn btn-primary" name="submit" type="submit">Go to Login Page</button>
            </div>
        </div>
    </form>
<?php 
}
?>
</body>
</html>
