<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Hash;
use Auth;
use Mail;
use App\Mail\ZulnorainSaddiqa;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role = Role::where('name', '!=', 'admin')->get();
        return view('user.add', compact('role'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.login');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Create user
        $user = User::create([
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign roles to user
        $this->assignRolesToUser($user->id, $request->role);

        // // Send OTP email
        // $otp = rand(999, 9999);
        // Mail::to($request->email)->send(new ZulnorainSaddiqa([
        //     'title' => 'Mail from project.com',
        //     'body' => $otp,
        //     'files' => [],
        // ]));

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $userData = User::all();
        $role = Role::all();
        $userRole = UserRole::all();
        return view("user.show", compact('userData', 'role', 'userRole'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $update = User::findOrFail($request->edit);
        return view('user.edit', compact('update'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = User::findOrFail($request->update);
        
        $user->update([
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'email' => $request->email,
        ]);

        return redirect()->route('userShow');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        User::destroy($request->delete);
        return redirect()->route('userShow');
    }

    /**
     * Custom login method
     */
    public function customLogin(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            return redirect()->back();
        }

        $names = $this->getUserRoles($user->id);
        return view('user.dashboard', compact('names'));
    }

    /**
     * Show roles model
     */
    public function rolesModel()
    {
        return view('user.dashboard');
    }

    /**
     * Laravel Auth login method
     */
    public function authLogin(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return redirect()->back();
        }

        $names = $this->getUserRoles(Auth::id());
        return view('user.dashboard', compact('names'));
    }

    /**
     * Get user roles by user ID
     */
    private function getUserRoles($userId)
    {
        return UserRole::where('userId', $userId)
            ->get()
            ->map(function ($userRole) {
                return Role::find($userRole->roleId)->name;
            })
            ->toArray();
    }

    /**
     * Assign roles to user
     */
    private function assignRolesToUser($userId, $roleIds)
    {
        foreach ($roleIds as $roleId) {
            UserRole::create([
                'roleId' => $roleId,
                'userId' => $userId,
            ]);
        }
    }
}
