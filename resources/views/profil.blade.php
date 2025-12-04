<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-KTP Digital</title>
<style>
  body {
    font-family: "Segoe UI", sans-serif;
    background-color: #d9d9d9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  .ktp {
    width: 480px;
    height: 300px;
    border-radius: 12px;
    background: #b2ebf2;
    position: relative;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    padding: 18px 25px;
    color: #000;
    overflow: hidden;
  }

  .ktp::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url('https://upload.wikimedia.org/wikipedia/commons/5/59/Map_of_Indonesia_blank.svg');
    opacity: 0.07;
    background-size: cover;
    background-position: center;
  }

  .header {
    text-align: center;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 10px;
    z-index: 2;
    position: relative;
  }

  .content {
    display: flex;
    justify-content: space-between;
    position: relative;
    z-index: 2;
  }

  .left {
    width: 70%;
    font-size: 12px;
    line-height: 1.5;
  }

  .right {
    width: 25%;
    text-align: center;
  }

  .photo {
    width: 100px;
    height: 130px;
    border: 1px solid #000;
    background-image: url('https://i.ibb.co/DGvF6Nh/sample-photo.jpg'); /* ganti foto di sini */
    background-size: cover;
    background-position: center;
    border-radius: 2px;
  }

  .signature {
    margin-top: 10px;
    font-size: 10px;
  }

  .label {
    font-weight: bold;
  }

  .footer {
    position: absolute;
    bottom: 10px;
    left: 25px;
    font-size: 10px;
    z-index: 2;
  }

</style>
</head>
<body>

  <div class="ktp">
    <div class="header">
      PROVINSI DKI JAKARTA<br>
      JAKARTA BARAT
    </div>

    <div class="content">
      <div class="left">
        <div><span class="label">NIK</span> : 3171234567890123</div>
        <div><span class="label">Nama</span> : WIRA SETIAWAN</div>
        <div><span class="label">Tempat/Tgl Lahir</span> : JAKARTA, 18-02-1986</div>
        <div><span class="label">Jenis Kelamin</span> : PEREMPUAN &nbsp;&nbsp;&nbsp; Gol. Darah : B</div>
        <div><span class="label">Alamat</span> : JL. PASTI CEPAT A/766</div>
        <div>&nbsp;&nbsp;RT/RW : 007/008</div>
        <div>&nbsp;&nbsp;Kel/Desa : PEGADUNGAN</div>
        <div>&nbsp;&nbsp;Kecamatan : KALIDERES</div>
        <div><span class="label">Agama</span> : ISLAM</div>
        <div><span class="label">Status Perkawinan</span> : KAWIN</div>
        <div><span class="label">Pekerjaan</span> : PEGAWAI SWASTA</div>
        <div><span class="label">Kewarganegaraan</span> : WNI</div>
        <div><span class="label">Berlaku Hingga</span> : 22-02-2017</div>
      </div>

      <div class="right">
        <div class="photo"></div>
        <div class="signature">
          JAKARTA BARAT<br>
          02-12-2012<br><br>
          (ttd)
        </div>
      </div>
    </div>
  </div>

</body>
</html>