<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * List all users
     */
    public function index(Request $request): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('viewAny', User::class);

        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $query = User::with('roles:name')
                    ->select('id', 'name', 'email', 'created_at')
                    ->latest();

        // Search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate($perPage, ['*'], 'page', $page);
        
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Create a new user
     */
    public function store(Request $request): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('create', User::class);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'sometimes|string|exists:roles,name'
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be valid.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
            'role.exists' => 'The selected role does not exist.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign role if provided, default 'user'
        $role = $request->get('role', 'user');
        $user->assignRole($role);

        $user->load('roles:name');

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User created successfully'
        ], 201);
    }

    /**
     * Show a specific user
     */
    public function show(User $user): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('view', $user);

        $user->load('roles:name', 'posts');
        
        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Update a user completely (PUT)
     */
    public function update(Request $request, User $user): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('update', $user);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'sometimes|string|exists:roles,name'
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be valid.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
            'role.exists' => 'The selected role does not exist.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $updateData = $request->only(['name', 'email']);
        
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        // Update role if provided and user has permission
        if ($request->filled('role') && $request->user()->can('edit users')) {
            $user->syncRoles([$request->role]);
        }

        $user->load('roles:name');

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User updated successfully'
        ]);
    }

    /**
     * Partially update a user (PATCH)
     */
    public function partialUpdate(Request $request, User $user): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('update', $user);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|string|min:8|confirmed',
            'role' => 'sometimes|string|exists:roles,name'
        ], [
            'name.required' => 'Name cannot be empty.',
            'email.required' => 'Email cannot be empty.',
            'email.email' => 'Email must be valid.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
            'role.exists' => 'The selected role does not exist.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check that at least one field was sent
        if (!$request->hasAny(['name', 'email', 'password', 'role'])) {
            return response()->json([
                'success' => false,
                'message' => 'You must provide at least one field to update.'
            ], 422);
        }

        $updateData = [];
        
        if ($request->has('name')) {
            $updateData['name'] = $request->name;
        }
        
        if ($request->has('email')) {
            $updateData['email'] = $request->email;
        }
        
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        if (!empty($updateData)) {
            $user->update($updateData);
        }

        // Update role if provided and user has permission
        if ($request->filled('role') && $request->user()->can('edit users')) {
            $user->syncRoles([$request->role]);
        }

        $user->load('roles:name');

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User partially updated successfully'
        ]);
    }

    /**
     * Delete a user
     */
    public function destroy(User $user): JsonResponse
    {
        // Manually check authorization
        Gate::authorize('delete', $user);

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    /**
     * Change user role (super-admin only)
     */
    public function updateRole(Request $request, User $user): JsonResponse
    {
        // Only super-admin can change roles
        if (!$request->user()->hasRole('super-admin')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to change user roles.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'role' => 'required|string|exists:roles,name'
        ], [
            'role.required' => 'Role is required.',
            'role.exists' => 'The selected role does not exist.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Do not allow changing own role
        if ($request->user()->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot change your own role.'
            ], 422);
        }

        $user->syncRoles([$request->role]);
        $user->load('roles:name');

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Role updated successfully'
        ]);
    }
}