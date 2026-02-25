<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>

	<h3>Data Siswa</h3>
 
	<a href="/crud"> Kembali</a>
	
	<br/>
	<br/>
 
	<form action="/crud/store" method="POST">
        @csrf
		Nama <input type="text" name="nama" required="required"> <br/>
		Umur <input type="number" name="umur" required="required"> <br/>
		Nilai <textarea name="nilai" required="required"></textarea> <br/>
		<input type="submit" value="Simpan Data">
	</form>
 
</body>
</html>