<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('user.index', compact('users'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');
        $sort = (string) $request->query('sort', 'newest');

        $query = User::query();

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        if (in_array($role, ['admin', 'guru', 'siswa'], true)) {
            $query->where('role', $role);
        }

        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $users = $query->get();

        return response()->json([
            'html' => view('user.partials.rows', compact('users'))->render(),
        ]);
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Admin is only allowed to change role (name/email are immutable here; password changes use reset flow)
        $data = $request->validate([
            'role' => 'required|in:siswa,guru,admin',
        ]);

        $user->update([
            'role' => $data['role'],
        ]);

        return redirect()->route('user.index');
    }

    public function resetPassword(Request $request, User $user)
    {
        $temporaryPassword = Str::password(12);

        $user->forceFill([
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
        ])->save();

        return redirect()
            ->route('user.index')
            ->with('temporary_password', $temporaryPassword)
            ->with('temporary_password_user', $user->email);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index');
    }
}
