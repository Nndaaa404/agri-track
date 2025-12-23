@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div>
	<h1>Edit User</h1>

	@if ($errors->any())
		<div>
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form method="POST" action="{{ route('user.update', $user->id) }}">
		@csrf
		@method('PUT')
		<div>
			<label>Nama</label>
			<input type="text" name="name" value="{{ old('name', $user->name) }}">
		</div>
		<div>
			<label>Email</label>
			<input type="email" name="email" value="{{ old('email', $user->email) }}">
		</div>
		<div>
			<label>Password (isi jika ingin mengganti)</label>
			<input type="password" name="password">
		</div>
		<div>
			<label>Konfirmasi Password</label>
			<input type="password" name="password_confirmation">
		</div>
		<div>
			<label>Role</label>
			<select name="role">
				<option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>siswa</option>
				<option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>guru</option>
				<option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>admin</option>
			</select>
		</div>
		<div>
			<button type="submit">Update</button>
			<a href="{{ route('user.index') }}">Batal</a>
		</div>
	</form>
</div>
@endsection
