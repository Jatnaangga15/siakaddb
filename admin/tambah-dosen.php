<main class="app-main">
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Tambah Dosen</h3>
            </div>
            <div class="card-body">

<?php
require_once '../config.php';

// inisialisasi variabel agar tidak error saat pertama kali load
$nidn = $nama = $jk = $alamat = $matkul = "";

// ketika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $nidn    = $_POST['nidn'];
    $nama    = $_POST['nama'];
    $jk      = $_POST['jk'];
    $alamat  = $_POST['alamat'];
    $matkul  = $_POST['matkul'];

    $waktu = date("Y-m-d H:i:s");

    // query SQL benar
    $sql = "INSERT INTO dsn (nidn, nama, gender, alamat, matkul, waktu)
            VALUES ('$nidn', '$nama', '$jk', '$alamat', '$matkul', '$waktu')";
    
    $tes = $db->query($sql);

    if ($tes) {
        echo "<div class='alert alert-success'>
                Data berhasil disimpan! <br>
                <a href='./?p=dosen' class='btn btn-link'>Lihat Data</a>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menyimpan data: " . $db->error . "</div>";
    }
}
?>

<form method="post" action="#">
  <table>
    <tr>
      <td>NIDN</td>
      <td><input type="number" name="nidn" class="form-control" value="<?=$nidn?>"></td>
    </tr>
    <tr>
      <td>Nama Lengkap</td>
      <td><input type="text" name="nama" class="form-control" value="<?=$nama?>"></td>
    </tr>
    <tr>
      <td>Jenis Kelamin</td>
      <td>
        <input type="radio" name="jk" value="L" id="jkL" class="form-check-input" <?php if($jk=="L") echo "checked"; ?>>
        <label for="jkL">Laki-laki</label>
        <input type="radio" name="jk" value="P" id="jkP" class="form-check-input" <?php if($jk=="P") echo "checked"; ?>>
        <label for="jkP">Perempuan</label>
      </td>
    </tr>
    <tr>
      <td valign="top">Alamat</td>
      <td>
        <textarea name="alamat" class="form-control" style="width:300px"><?=$alamat?></textarea>
      </td>
    </tr>
    <tr>
      <td>Program Studi</td>
      <td>
        <select class="form-control" name="matkul">
          <option value="">-- Pilih Program Studi --</option>
          <option value="1" <?php if($matkul=="1") echo "selected";?>>Informatika</option>
          <option value="2" <?php if($matkul=="2") echo "selected";?>>Arsitektur</option>
          <option value="3" <?php if($matkul=="3") echo "selected";?>>Ilmu Lingkungan</option>
        </select>
      </td>
    </tr>
    <tr>
      <td></td>
      <td><input type="submit" name="simpan" value="Simpan" class="btn btn-primary"></td>
    </tr>
  </table>
</form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
