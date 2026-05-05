<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserRegistration;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        if ($search) {
            $users = UserRegistration::where('email', 'like', "%$search%")->get();
        } else {
            $users = UserRegistration::all();
        }
        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'name'      => 'required|min:3|max:50',
    'email'     => 'required|email|unique:userRegistration',
    'cnic'      => 'required|regex:/^\d{5}-\d{7}-\d$/',
    'telephone' => 'required|min:10|max:12',
    'profile_picture' => 'nullable|image|max:2048',
]);

        $data = $request->all();

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['profile_picture'] = $filename;
        }

        UserRegistration::create($data);
        return redirect()->route('users.index')->with('success', 'User registered!');
    }

    public function edit($id)
    {
        $user = UserRegistration::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = UserRegistration::findOrFail($id);
        $data = $request->except('profile_picture');

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['profile_picture'] = $filename;
        }

        $user->update($data);
        return redirect()->route('users.index')->with('success', 'User updated!');
    }

    public function destroy($id)
    {
        UserRegistration::findOrFail($id)->delete();
        return redirect()->route('users.index')->with('success', 'User deleted!');
    }
}