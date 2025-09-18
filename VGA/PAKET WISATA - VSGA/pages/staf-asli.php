<div id="label-page"><h3>Tampil Data staf</h3></div>
<div id="content">
	<p id="tombol-tambah-container"><a href="index.php?p=staf-input" class="tombol">Tambah staf</a></p>
	<table id="tabel-tampil">
		<tr>
			<th id="label-tampil-no">No</td>
			<th>ID staf</th>
			<th>Nama</th>
			<th>Jenis Kelamin</th>
			<th>Alamat</th>
			<th id="label-opsi">Opsi</th>
		</tr>
		

		
		<?php
		$sql="SELECT * FROM tbstaf ORDER BY idstaf DESC";
		$q_tampil_staf = mysqli_query($db, $sql);
		
		$nomor=1;
		while($r_tampil_staf=mysqli_fetch_array($q_tampil_staf)){
		?>
		<tr>
			<td><?php echo $nomor++; ?></td>
			<td><?php echo $r_tampil_staf['idstaf']; ?></td>
			<td><?php echo $r_tampil_staf['nama']; ?></td>
			<td><?php echo $r_tampil_staf['jeniskelamin']; ?></td>
			<td><?php echo $r_tampil_staf['alamat']; ?></td>
			<td>
				<div class="tombol-opsi-container"><a href="cetak/cetak-kartu-identitas-staf.php?id=<?php echo $r_tampil_staf['dstaf]; ?>" 
					target="_blank" class="tombol">Cetak Kartu</a></div>

				<div class="tombol-opsi-container"><a href="index.php?p=staf-edit&id=<?php echo $r_tampil_staf['idstaf'];?>" class="tombol">Edit</a></div>
				<div class="tombol-opsi-container"><a href="proses/staf-hapus.php?id=<?php echo $r_tampil_staf['idstaf']; ?>" class="tombol">Hapus</a></div>
			</td>
		</tr>
		<?php } ?>
	</table>
</div>