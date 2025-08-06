<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <title>SMK ANTARTIKA 1 SIDOARJO</title>
  </head>

  <body>

    <div class="container" style="margin-top: 80px">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              SMART FARM
              <h3 class="text-center">SMK ANTARTIKA 1 SIDOARJO</h3>
            </div>
            <div class="card-body">
              <a href="TambahProduk.php" class="btn btn-md btn-success" style="margin-bottom: 10px">TAMBAH DATA</a>
              <table class="table table-bordered" id="myTable">
                <thead>
                  <tr>
                    <th scope="col">kode</th>
                    <th scope="col">name</th>
                    <th scope="col">satuan</th>
                    <th scope="col">harga</th>
                    <th scope="col">image</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                      include('../DataBase/Koneksi.php');
                      $no = 1;
                      $query = mysqli_query($connection,"SELECT * FROM produk");
                      while($row = mysqli_fetch_array($query)){
                  ?>

                  <tr>
                      <td><?php echo $row['kode'] ?></td>
                      <td><?php echo $row['name'] ?></td>
                      <td><?php echo $row['satuan'] ?></td>
                      <td><?php echo $row['harga'] ?></td>
                      <td><?php echo $row['image'] ?></td>
                  </tr>

                <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script>
      $(document).ready( function () {
          $('#myTable').DataTable();
      } );
    </script>
  </body>
</html>