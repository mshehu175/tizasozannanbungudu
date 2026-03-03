<?php session_start(); if(!isset($_SESSION['admin'])) header('Location: admin_login.php'); include 'db.php';
$result=$conn->query("SELECT * FROM members ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Members</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3>Registered Members</h3>
<table class="table table-bordered">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Action</th></tr>
<?php while($r=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['full_name']; ?></td>
<td><?php echo $r['phone']; ?></td>
<td>
<a href="delete_member.php?id=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>