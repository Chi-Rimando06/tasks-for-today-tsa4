<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        // return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'full_name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $manager = new ImageManager(new Driver());

            $image = $manager->read($request->file('avatar'));
            $image->cover(300, 300);

            $filename = 'avatars/' . uniqid('avatar_') . '.jpg';

            Storage::disk('public')->put(
                $filename,
                (string) $image->toJpeg(80)
            );

            $data['avatar'] = $filename;
        }

        User::create($data);

        // return redirect()
        //     ->route('users.index')
        //     ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'full_name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $manager = new ImageManager(new Driver());

            $image = $manager->read($request->file('avatar'));
            $image->cover(300, 300);

            $filename = 'avatars/' . uniqid('avatar_') . '.jpg';

            Storage::disk('public')->put(
                $filename,
                (string) $image->toJpeg(80)
            );

            $data['avatar'] = $filename;
        }

        $user->update($data);

        // return redirect()
        //     ->route('users.index')
        //     ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        // return redirect()
        //     ->route('users.index')
        //     ->with('success', 'User deleted successfully.');
    }
}
