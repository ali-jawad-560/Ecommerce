<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Str;

class UserController extends Controller
{
    public function users()
    {
        $users = User::all()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'userType' => $user->userType,
                'status' => $user->status,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ];
        });

        return response()->json($users);
    }

    public function toggleStatus(Request $request, $id)
    {
        // Optional: Ensure only admins can toggle user status if required
        // Gate::authorize('isAdmin');

        $targetUser = User::find($id);

        if (!$targetUser) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Toggle the boolean/integer status value
        $targetUser->status = !$targetUser->status;
        $targetUser->save();

        return response()->json([
            'message' => 'User status updated successfully',
            'status' => $targetUser->status,
            'user' => $targetUser
        ], 200);
    }

    public function edit($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'userType' => $user->userType,
        ]);
    }

    // Process update request from React
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $request->validate([
            'edit_user_name' => 'required|string|max:255',
            'edit_user_email' => 'required|email|unique:users,email,' . $id,
            'edit_user_type' => 'required|string|in:buyer,seller,admin',
        ]);

        $user->name = $request->edit_user_name;
        $user->email = $request->edit_user_email;
        $user->userType = $request->edit_user_type;
        $user->save();

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ], 200);
    }
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $user->update([
            'name' => 'Deleted User',
            'email' => 'deleted_' . $user->id . '_' . time() . '@deleted.local',
            'password' => bcrypt(Str::random(32))
        ]);


        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }

}
