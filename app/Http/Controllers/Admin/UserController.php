<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewUserRegistered;
use App\Notifications\UserActivation;
use App\Notifications\UserStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');

        $query = User::orderBy('created_at', 'desc');

        // Apply status filter if not 'all'
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $users = $query->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'string', 'in:' . implode(',', array_column(UserStatus::cases(), 'value'))],
            'role' => ['required', 'string', 'in:' . implode(',', array_column(UserRole::cases(), 'value'))],
        ]);

        $oldStatus = $user->status;
        $oldRole = $user->role;

        $user->update($request->all());

        // Send notification if status has changed
        if ($oldStatus !== $user->status) {
            $user->notify(new UserStatusChanged($user, $oldStatus, $user->status));
        }

        return redirect()->route('admin.users.index')
            ->with('status', 'User updated successfully.');
    }

    /**
     * Change the status of a user.
     */
    public function changeStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', array_column(UserStatus::cases(), 'value'))],
        ]);

        $oldStatus = $user->status;
        $newStatus = $request->status;

        $user->status = $newStatus;
        $user->save();

        // Send notification to user about status change
        if ($oldStatus !== $newStatus) {
            $oldStatus = $user->status instanceof UserStatus ? $user->status->value : $user->status;
            $newStatus = $user->status instanceof UserStatus ? $user->status->value : $user->status;

            $user->notify(new UserStatusChanged($user, $oldStatus, $newStatus));
        }

        return redirect()->route('admin.users.index')
            ->with('status', 'User status updated successfully.');
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['nullable', 'string', 'max:20'],
        ]);

        // Generate activation token
        $token = Str::random(64);

        DB::beginTransaction();
        try {
            // Create the user
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'company' => $request->company,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'role' => UserRole::USER,
                'status' => UserStatus::PENDING,
                'password' => bcrypt(Str::random(16)), // Temporary password
                'remember_token' => $token,
            ]);

            // Send activation email to the user
            $user->notify(new UserActivation($token));

            // Send notification to all admins
            foreach (User::admins() as $admin) {
                $admin->notify(new NewUserRegistered($user));
            }

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('status', 'User created successfully. An activation email has been sent to the user.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Failed to create user. ' . $e->getMessage()]);
        }
    }
}
