<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Tambah Siswa</title>
  </head>

  <body>

    <div class="container" style="margin-top: 80px">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card">
            <div class="card-header">
              TAMBAH PRODUK
            </div>
            <div class="card-body">
              <form action="simpanData.php" method="POST">

                <div class="form-group">
                  <label>Gambar Produk</label>
                  <input type="file" name="image" class="form-control">
                
                <div class="form-group">
                  <label>Kode Produk</label>
                  <input type="text" name="kode" placeholder="Masukkan Kode Produk" class="form-control">
                </div>

                <div class="form-group">
                  <label>Nama Produk</label>
                  <input type="text" name="name" placeholder="Masukkan Nama Produk" class="form-control">
                </div>
                
                 <div class="form-group">
                  <label>Satuan Produk</label>
                  <select name="satuan" class="form-control">
                    <option value="">Pilih Satuan</option>
                    <option value="pcs">Pcs</option>
                    <option value="kg">Kg</option>
                    <option value="liter">Liter</option>
                    <option value="pack">Pack</option>
                    <option value="dus">Dus</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Harga Produk</label>
                  <input type="number" name="harga" placeholder="Masukkan Harga Produk" class="form-control">
                </div>
                
                <button type="submit" class="btn btn-primary">SIMPAN</button>
                <button type="reset" class="btn btn-warning">RESET</button>
                <a href="index.php" class="btn btn-danger">CANCEL</a>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  </body>
</html>