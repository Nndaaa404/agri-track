@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div>
	<h1>Users</h1>
	<a href="{{ route('user.create') }}">Tambah User</a>
	<table>
		<thead>
			<tr>
				<th>Nama</th>
				<th>Email</th>
				<th>Role</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			@foreach($users as $u)
				<tr>
					<td>{{ $u->name }}</td>
					<td>{{ $u->email }}</td>
					<td>{{ $u->role }}</td>
					<td>
						<a href="{{ route('user.edit', $u->id) }}">Edit</a>
						<form action="{{ route('user.destroy', $u->id) }}" method="POST" style="display:inline">
							@csrf
							@method('DELETE')
							<button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
						</form>
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection
