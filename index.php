<?php
 //INSERT INTO `notes` (`sno`, `title`, `description`, `tstamp`) VALUES (NULL, 'buy books', 'please by book is story', '2025-11-26 10:51:17.000000');
    $insert=false;
    $update=false;
    $delete=false;
 //connect to the database
    $servername="localhost";
    $username="root";
    $password="";
    $database="notes";

    //create a connection
    //1.mysqli connection
  //2.  pdo====php data object 
    $conn = mysqli_connect($servername,$username,$password,$database);
     //die if condition was succesfully
    if(!$conn){
        die("sorry we failed to connect ".mysqli_connect_error());
    }
    if(isset($_GET['delete'])){
    $sno = $_GET['delete'];
    $sql = "DELETE FROM `notes` WHERE `sno` = $sno";
    $result = mysqli_query($conn, $sql);

    if($result){
        $delete = true;
    }
}

    if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['snoEdit'])){
        $sno = $_POST['snoEdit'];
        $title = $_POST['titleEdit'];
        $description = $_POST['descriptionEdit'];

        $sql = "UPDATE notes SET title = '$title', description = '$description' WHERE sno = $sno";
        $result = mysqli_query($conn, $sql);

        if($result){
            $update=true;
        } else {
            echo "Update failed: " . mysqli_error($conn);
        }
    }
    else {
        $title = $_POST['title'];
        $description = $_POST['description'];

        $sql = "INSERT INTO notes (title, description) VALUES ('$title','$description')";
        $result = mysqli_query($conn,$sql);

        if($result){
            $insert = true;
        } else {
            echo "Insert error: " . mysqli_error($conn);
        }
    }
}
?>

<!doctype html>
<html lang="ar" dir="ltr">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" integrity="sha384-CfCrinSRH2IR6a4e6fy2q6ioOX7O6Mtm1L9vRvFZ1trBncWmMePhzvafv7oIcWiW" crossorigin="anonymous">
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/dataTables.dataTables.min.css">
    
     <title> iNotes -Notes taking made esay</title>
   
  </head>
  <body>
    <!-- edit modal -->
<!--<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
  Edit modal
</button>-->

<!-- edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit this Notes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form method="post">
         <input type="hidden" name="snoEdit" id="snoEdit">

  <div class="form-group mb-3">
    <label for="title" class="form-label">Note Title</label>
    <input type="text" class="form-control" id="titleEdit" name="titleEdit">
  </div>
  
  <div class ="form-group mb-3">
     <label for="description" class="form-label">Note Description</label>
     <textarea class="form-control" id="descriptionEdit" name="descriptionEdit" rows="3"></textarea>
  </div>

    <button type="submit" class="btn btn-primary">Update Notes</button>

</form>
  
      
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
   <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">iNodes</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="#"> Home<span class="sr-only"></span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact us </a>
        </li>
</ul>
 <form class="d-flex">
      <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success" type="submit">Search</button>
    </form>
      
    </div>
  </div>
</nav>

<?php
if ($insert) {
    echo "
    <div class='alert alert-success alert-dismissible fade show' role='alert'>
        <strong>Success!</strong> Note inserted successfully.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
}

?>
<?php
if ($update) {
    echo "
    <div class='alert alert-info alert-dismissible fade show' role='alert'>
        <strong>Updated!</strong> Note updated successfully.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
}




?>
<?php
if ($delete) {
    echo "
    <div class='alert alert-danger alert-dismissible fade show' role='alert'>
        <strong>Deleted!</strong> Note has been deleted successfully.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
}



?>

    <div class="container my-4">
        <h2>Add a Notes</h2>
    <form method="post">
  <div class="form-group mb-3">
    <label for="title" class="form-label">Note Title</label>
    <input type="text" class="form-control" id="title"name="title" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
  
  <div class ="form-group mb-3">
     <label for="description" class="form-label">Note Description</label>
     <textarea type="text" class="form-control" id="description" name="description"rows="3"></textarea>
</div>
<button type="submit" class="btn btn-primary">Add Notes</button>
</form>
<div class="conteiner my-4">
    
    <table class="table" id="myTable">
  <thead>
    <tr>
      <th scope="col">S.No</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
     <?php
        $sql="SELECT * FROM notes";
        $result=mysqli_query($conn,$sql);
        $sno=0;
       while($row = mysqli_fetch_assoc($result)){
    $sno = $sno + 1;

    echo "<tr>
        <th scope='row'>{$sno}</th>
        <td>{$row['title']}</td>
        <td>{$row['description']}</td>
        <td>
            <button class='edit btn btn-sm btn-primary' id='{$row['sno']}'>Edit</button>
            <button class='delete btn btn-sm btn-danger' id='d{$row['sno']}'>Delete</button>
        </td>
    </tr>";
}

        
         
    ?>
    
    
  </tbody>
</table>
<hr>
</div>

    </div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
     <script src="https://code.jquery.com/jquery-3.4.1.js" integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function () {
    $('#myTable').DataTable();
  });
</script>
  <script>
     edits = document.getElementsByClassName('edit');
     Array.from(edits).forEach((element)=>{
        element.addEventListener("click",(e)=>{
          console.log("edit",);
          tr=e.target.parentNode.parentNode;
         title = tr.getElementsByTagName("td")[0].innerText;
          description = tr.getElementsByTagName("td")[1].innerText;

          console.log(title,description);
          titleEdit.value=title;
          descriptionEdit.value=description;
          snoEdit.value=e.target.id;
          console.log(e.target.id);
          $('#editModal').modal('toggle');
        })

     })
     deletes = document.getElementsByClassName('delete');
Array.from(deletes).forEach((element) => {
    element.addEventListener("click", (e) => {
        sno = e.target.id.substring(1);

        if (confirm("Are you sure?")) {
            window.location = `/crud/index.php?delete=${sno}`;
        }
    });
});


        </script>

   


    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    -->
  </body>
</html>