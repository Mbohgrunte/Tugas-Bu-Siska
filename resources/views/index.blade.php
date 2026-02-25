<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
 
	<h3>Data Siswa</h3>
 
	<a href="/crud/tambah"> + Tambah pelajar Baru</a>
	
	<br/>
	<br/>
 
	<table border="1">
		<tr>
			<th>Id</th>
			<th>Nama</th>
			<th>Umur</th>
			<th>Nilai</th>
		</tr>
		@foreach($siswa as $p)
		<tr>
			<td>{{ $p->id }}</td>
			<td>{{ $p->nama }}</td>
			<td>{{ $p->umur }}</td>
			<td>{{ $p->nilai }}</td>
			<td>
				<a href="/crud/edit/{{ $p->id }}">Edit</a>
				|
				<a href="/crud/hapus/{{ $p->id }}">Hapus</a>
			</td>
		</tr>
		@endforeach
	</table>
 
 
</body>
</html>