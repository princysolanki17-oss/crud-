<?php
// ===== CONFIG =====
$insert = false;
$update = false;
$delete = false;

$conn = mysqli_connect("localhost","root","","notes");
if(!$conn){
    die("DB Connection Failed");
}

// PAGE LOGIC
$page = isset($_GET['page']) ? $_GET['page'] : 'notes';

// DELETE
if(isset($_GET['delete'])){
    $sno = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM notes WHERE sno=$sno");
    $delete = true;
}

// INSERT / UPDATE
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['snoEdit'])){
        $sno = $_POST['snoEdit'];
        $title = $_POST['titleEdit'];
        $description = $_POST['descriptionEdit'];
        mysqli_query($conn,"UPDATE notes SET title='$title', description='$description' WHERE sno=$sno");
        $update = true;
    } else {
        $title = $_POST['title'];
        $description = $_POST['description'];
        mysqli_query($conn,"INSERT INTO notes (title,description) VALUES ('$title','$description')");
        $insert = true;
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>iNotes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
<a class="navbar-brand" href="index.php?page=home">iNotes</a>
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link" href="index.php?page=home">Home</a>
</li>
<li class="nav-item">
<a class="nav-link" href="index.php?page=notes">Notes</a>
</li>
</ul>
</div>
</nav>

<!-- ALERTS -->
<?php if($insert){ ?>
<div class="alert alert-success">Note Added</div>
<?php } ?>
<?php if($update){ ?>
<div class="alert alert-info">Note Updated</div>
<?php } ?>
<?php if($delete){ ?>
<div class="alert alert-danger">Note Deleted</div>
<?php } ?>

<?php if($page == 'home'){ ?>
    <div class="container mt-5">
  <h1>Welcome to iNotes 📝</h1>
  <p class="text-muted">Quickly add notes from Home</p>

  <!-- QUICK ADD FORM -->
  <div class="card mb-4">
    <div class="card-header bg-success text-white">
      ➕ Quick Add Note
    </div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">
          Add Note
        </button>
      </form>
    </div>
  </div>

  <!-- DASHBOARD -->
  <div class="row">

    <div class="col-md-4">
      <div class="card text-bg-primary mb-3">
        <div class="card-body">
          <h5>Total Notes</h5>
          <p class="fs-2">
            <?php
              $r = mysqli_query($conn,"SELECT COUNT(*) AS total FROM notes");
              $d = mysqli_fetch_assoc($r);
              echo $d['total'];
            ?>
          </p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-bg-info mb-3">
        <div class="card-body">
          <h5>Latest Note</h5>
          <p>
            <?php
              $r = mysqli_query($conn,"SELECT title FROM notes ORDER BY sno DESC LIMIT 1");
              if(mysqli_num_rows($r)>0){
                $d = mysqli_fetch_assoc($r);
                echo $d['title'];
              } else {
                echo "No notes yet";
              }
            ?>
          </p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-bg-dark mb-3">
        <div class="card-body">
          <h5>Manage</h5>
          <a href="index.php?page=notes" class="btn btn-light btn-sm">
            Open Notes Page
          </a>
        </div>
      </div>
    </div>

  </div>
</div>


<!-- ================= HOME PAGE ================= -->
<div class="container mt-5">
<h1>Welcome to iNotes 📝</h1>
<p>This is Home Page (Same file)</p>

<div class="card text-bg-primary" style="width:18rem;">
<div class="card-body">
<h5>Total Notes</h5>
<p class="fs-3">
<?php
$r = mysqli_query($conn,"SELECT COUNT(*) AS total FROM notes");
$d = mysqli_fetch_assoc($r);
echo $d['total'];
?>
</p>
</div>
</div>

<a href="index.php?page=notes" class="btn btn-success mt-3">Open Notes</a>
</div>

<?php } else { ?>

<!-- ================= NOTES PAGE ================= -->

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="post">
<div class="modal-header">
<h5>Edit Note</h5>
</div>
<div class="modal-body">
<input type="hidden" name="snoEdit" id="snoEdit">
<input type="text" name="titleEdit" id="titleEdit" class="form-control mb-2">
<textarea name="descriptionEdit" id="descriptionEdit" class="form-control"></textarea>
</div>
<div class="modal-footer">
<button class="btn btn-primary">Update</button>
</div>
</form>
</div>
</div>
</div>

<div class="container mt-4">
<h2>Add Note</h2>
<form method="post">
<input type="text" name="title" class="form-control mb-2" required>
<textarea name="description" class="form-control mb-2" required></textarea>
<button class="btn btn-primary">Add</button>
</form>

<hr>

<table class="table" id="myTable">
<thead>
<tr>
<th>#</th><th>Title</th><th>Description</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM notes");
$i=1;
while($row=mysqli_fetch_assoc($res)){
echo "<tr>
<td>$i</td>
<td>{$row['title']}</td>
<td>{$row['description']}</td>
<td>
<button class='edit btn btn-sm btn-primary' id='{$row['sno']}'>Edit</button>
<button class='btn btn-sm btn-danger' onclick=\"location.href='index.php?delete={$row['sno']}'\">Delete</button>
</td>
</tr>";
$i++;
}
?>
</tbody>
</table>
</div>

<?php } ?>

<script src="https://code.jquery.com/jquery-3.4.1.js"></script>
<script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
$('#myTable').DataTable();
$('.edit').click(function(){
let tr = $(this).closest('tr');
$('#titleEdit').val(tr.find('td:eq(1)').text());
$('#descriptionEdit').val(tr.find('td:eq(2)').text());
$('#snoEdit').val(this.id);
$('#editModal').modal('show');
});
</script>

</body>
</html>
