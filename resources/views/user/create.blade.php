@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div>
	<h1>Tambah User</h1>

	@if ($errors->any())
		<div>
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form method="POST" action="{{ route('user.store') }}">
		@csrf
		<div>
			<label>Nama</label>
			<input type="text" name="name" value="{{ old('name') }}">
		</div>
		<div>
			<label>Email</label>
			<input type="email" name="email" value="{{ old('email') }}">
		</div>
		<div>
			<label>Password</label>
			<input type="password" name="password">
		</div>
		<div>
			<label>Konfirmasi Password</label>
			<input type="password" name="password_confirmation">
		</div>
		<div>
			<label>Role</label>
			<select name="role">
				<option value="siswa">siswa</option>
				<option value="guru">guru</option>
				<option value="admin">admin</option>
			</select>
		</div>
		<div>
			<button type="submit">Simpan</button>
			<a href="{{ route('user.index') }}">Batal</a>
		</div>
	</form>
</div>
@endsection
