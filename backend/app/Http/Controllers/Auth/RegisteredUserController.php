<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $src = $request->src ?? null;
        $uid = $request->uid ?? null;
        $update = null;

        $roles = Role::orderBy('name', 'asc')->get();
        
        $items = User::where('role', 'admin')
        ->when($src, function ($q) use ($src) {
            $q->where('email', 'like', "%$src%");
        })->get();

        if ($uid) {
            return $update = $items->find($uid);
        }

        return view('auth.register', compact('src', 'uid', 'items', 'update', 'roles'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'admin',
            'password' => Hash::make('12345678'),
        ]);

        flash()->option('timeout', 1500)->success('Admin added successfully.');
        return Redirect::route('admins.create');
    }

    /**
     * Resets the password of the admin with the given ID.
     *
     * @param string $id The ID of the admin to reset the password for.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset($id): RedirectResponse
    {
        $id = decrypt($id);
        $user = User::findorFail($id);
        $user->password = Hash::make('12345678');
        $user->save();

        flash()->option('timeout', 1500)->success('Password reset successful.');
        return Redirect::route('admins.create');
    }
    
    /**
     * Delete an admin with the given ID.
     *
     * @param string $id The ID of the admin to delete.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $id = decrypt($id);
        User::find($id)?->delete();
        flash()->option('timeout', 1500)->success('Admin deleted successfully.');
        return Redirect::route('admins.create');
    }
}
