<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-3">    
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>PASSWORD</th>
        <th>CONTACT</th>
        <th>GENDER</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "pamlian_db";


$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

  $sql = "SELECT * FROM usertbl";
  $result = mysqli_query($conn, $sql);

  if ($result) {
    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)){
        if (!is_array($row)) continue;
        $id = htmlspecialchars($row['Id'] ?? '');
        $name = htmlspecialchars($row['Name'] ?? '');
        $email = htmlspecialchars($row['Email'] ?? '');
        $password = htmlspecialchars($row['Password'] ?? '');
        $contact = htmlspecialchars($row['Contact'] ?? '');
        $gender = htmlspecialchars($row['Gender'] ?? '');

        echo "<tr>" .
           "<td>" . $id . "</td>" .
           "<td>" . $name . "</td>" .
           "<td>" . $email . "</td>" .
           "<td>" . $password . "</td>" .
           "<td>" . $contact . "</td>" .
           "<td>" . $gender . "</td>" .
           "</tr>";
      }
    } else {
      echo "<tr><td colspan='6'>No data found</td></tr>";
    }
  } else {
    $err = htmlspecialchars(mysqli_error($conn));
    echo "<tr><td colspan='6'>Query error: " . $err . "</td></tr>";
  }

  mysqli_close($conn);
    ?>
    </tbody>
  </table>
</div>

</body>
</html>