<?php include 'session.php'; ?>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <script>
  function markAsRead(queryId) {
    if(confirm('Are you sure you want to mark this query as read?')) {
      $.ajax({
        url: 'update_query_status.php',
        type: 'POST',
        data: {
          id: queryId,
          status: 1
        },
        dataType: 'json',
        success: function(response) {
          if(response.status === 'success') {
            $('#status_' + queryId).parent().html('Read');
          } else {
            alert('Failed to update status: ' + response.message);
          }
        },
        error: function(xhr, status, error) {
          alert('Failed to update status. Error: ' + error);
        }
      });
    }
    return false;
  }
  </script>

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
      <?php include 'header.php'; ?>
    </div>
    <div id="sidebar">
      <?php $active="query"; include 'sidebar.php'; ?>
    </div>
    <div id="content">
      <div class="content-wrapper">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12 lg-12 sm-12">
              <h1 class="page-title">User Query</h1>
            </div>
          </div>
          <hr>
          
          <?php
            include 'conn.php';
            
            // Debug connection
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Get all queries with pagination
            $limit = 10;
            $page = isset($_GET['page']) ? $_GET['page'] : 1;
            $offset = ($page - 1) * $limit;
            
            // Get total records for pagination
            $total_records_sql = "SELECT COUNT(*) FROM contact_query";
            $total_result = mysqli_query($conn, $total_records_sql);
            $total_records = mysqli_fetch_array($total_result)[0];
            $total_pages = ceil($total_records / $limit);
            
            // Get queries for current page
            $sql = "SELECT * FROM contact_query ORDER BY query_date DESC LIMIT $offset, $limit";
            $result = mysqli_query($conn, $sql);
            
            if (!$result) {
                die("Query failed: " . mysqli_error($conn));
            }
            
            if (mysqli_num_rows($result) > 0) {
          ?>
              <div class="table-responsive">
                <table class="table table-bordered" style="text-align:center">
                  <thead>
                    <tr>
                      <th style="text-align:center">S.no</th>
                      <th style="text-align:center">Name</th>
                      <th style="text-align:center">Email Id</th>
                      <th style="text-align:center">Mobile Number</th>
                      <th style="text-align:center">Message</th>
                      <th style="text-align:center">Posting Date</th>
                      <th style="text-align:center">Status</th>
                      <th style="text-align:center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $count = $offset + 1;
                    while($row = mysqli_fetch_assoc($result)) {
                    ?>
                      <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo htmlspecialchars($row['query_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['query_mail']); ?></td>
                        <td><?php echo htmlspecialchars($row['query_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['query_message']); ?></td>
                        <td><?php echo htmlspecialchars($row['query_date']); ?></td>
                        <td>
                          <?php if($row['query_status'] == 1): ?>
                            Read
                          <?php else: ?>
                            <a href="query.php?id=<?php echo $row['query_id']; ?>" onclick="return markAsRead(<?php echo $row['query_id']; ?>)">
                              <b id="status_<?php echo $row['query_id']; ?>">Pending</b>
                            </a>
                          <?php endif; ?>
                        </td>
                        <td>
                          <a href="delete_query.php?id=<?php echo $row['query_id']; ?>" onclick="return confirm('Are you sure you want to delete this query?')"> Delete </a>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
          <?php } ?>
          
          <div class="table-responsive"style="text-align:center;align:center">
            <?php
            $sql1 = "SELECT * FROM contact_query";
            $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");
            
            if(mysqli_num_rows($result1) > 0){
            
              $total_records = mysqli_num_rows($result1);
            
              $total_page = ceil($total_records / $limit);
            
              echo '<ul class="pagination admin-pagination">';
              if($page > 1){
                echo '<li><a href="query.php?page='.($page - 1).'">Prev</a></li>';
              }
              for($i = 1; $i <= $total_page; $i++){
                if($i == $page){
                  $active = "active";
                }else{
                  $active = "";
                }
                echo '<li class="'.$active.'"><a href="query.php?page='.$i.'">'.$i.'</a></li>';
              }
              if($total_page > $page){
                echo '<li><a href="query.php?page='.($page + 1).'">Next</a></li>';
              }
            
              echo '</ul>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>
<?php } else {
    echo '<div class="alert alert-danger"><b> Please Login First To Access Admin Portal.</b></div>';
    ?>
    <form method="post" name="" action="login.php" class="form-horizontal">
      <div class="form-group">
        <div class="col-sm-8 col-sm-offset-4" style="float:left">
          <button class="btn btn-primary" name="submit" type="submit">Go to Login Page</button>
        </div>
      </div>
    </form>
<?php } ?>
</body>
</html>
