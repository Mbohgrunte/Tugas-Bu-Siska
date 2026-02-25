<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>

	<h3>Edit Siswa</h3>
 
	<a href="/crud"> Kembali</a>
	
	<br/>
	<br/>
 
	@foreach($siswa as $p)
	<form action="/crud/update" method="post">
		{{ csrf_field() }}
		<input type="hidden" name="id" value="{{ $p->id }}"> <br/>
		Nama <input type="text" required="required" name="nama" value="{{ $p->nama }}"> <br/>
		Umur <input type="number" required="required" name="umur" value="{{ $p->umur }}"> <br/>
		Nilai <textarea required="required" name="nilai">{{ $p->nilai }}</textarea> <br/>
		<input type="submit" value="Simpan Data">
	</form>
	@endforeach
		
 
</body>
</html>