    

<html>

<head>
    <title>Latihan Pencarian Tanggal</title>
    <!-- bootstrap cdn  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<style type="text/css">
    .a{margin-left:20px;}
    </style>
    </head>

<body>
    
    <?php 
        $servername     = "localhost";
        $database       = "dbarsip";
        $username       = "root";
        $password       = "";

        // membuat koneksi
        $conn = mysqli_connect($servername, $username, $password, $database);
    ?>

            </div>
        </form>

        <div class="card">
            <div class="card-body">
            <button onclick="window.print()">Data Surat Periode Tanggal &nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button>

            
                <table class="table table-striped">
                    <thead>
                        <tr>
                        <th>No</th>
                        <th>ID Surat</th>
                        <th>No Surat</th>
                        <th>Tanggal</th>
                        <th>Tentang </th>
                        <th>Jenis</th>
                        <th>Dokumen</th>
                        <th>Nama admin</th>    
                        </tr>
                    </thead>
                    <?php 
                        //jika tanggal dari dan tanggal ke ada maka
                        if(isset($_GET['dari']) && isset($_GET['ke'])){
                            // tampilkan data yang sesuai dengan range tanggal yang dicari 
                            $data = mysqli_query($conn, "SELECT * FROM tbsurat WHERE tgl
                             BETWEEN '".$_GET['dari']."' and '".$_GET['ke']."'");
                        }else{
                            //jika tidak ada tanggal dari dan tanggal ke maka tampilkan seluruh data
                            $data = mysqli_query($conn, "select * from tbsurat");		
                        }
                        // $no digunakan sebagai penomoran 
                        $no = 1;
                        // while digunakan sebagai perulangan data 
                        while($d = mysqli_fetch_array($data)){
                           
					$dokumen= $d['dokumen'];	
                    ?>
                    <tr>
                    <td><?php echo $no++; ?></td>
        <td><?php echo $d['id_surat']; ?></td>
        <td><?php echo $d['no_surat']; ?></td>
        
        <td><?php echo $d['tgl']; ?></td>
        <td><?php echo $d['tentang']; ?></td>
        <td><?php echo $d['jenis']; ?></td>
        <td><a href="berkassurat/<?php echo $dokumen; ?>"> Lihat PDF</a></td>
        <td><?php echo $d['nama_admin']; ?></td>
                    </tr>
                    <?php } ?>
                   
                </table>
                <div class="a">
                 <b>Mengetahui Pimpinan     <br>
                    Palembang,      <br>

                    <p> &nbsp;  </p>
                    <p> &nbsp;  </p>
                    <p> &nbsp;  </p>
                    <p> (&nbsp; &nbsp;&nbsp;  &nbsp; &nbsp;&nbsp; &nbsp;&nbsp;  &nbsp;&nbsp;  &nbsp;&nbsp; 
                        &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  )  </p>
            </div> </div>
        </div>
    </div>
    <script>
		window.print();
	</script>
</body>

</html>
