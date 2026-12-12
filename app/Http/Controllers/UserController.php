<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Http\Requests\UpdateUserRequest;


class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->select(['id', 'name', 'email', 'role'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('users.index', ['users' => $users]);
    }

    public function edit(User $user){
        return view("users.edit", compact('user'));
    }
    
    public function update(UpdateUserRequest $request,User $user){
        $validated = $request->validated();
        if ($user->id === auth()->id() && $validated['role'] === 'user') {
            return redirect()->route('users.index')
                ->with('error', 'You cannot remove your own admin privileges.');
        }
        $user->update($validated);
        return redirect()->route('users.index');
    }



    public function destroy(User $user){
        if($user->id === auth()->id()){
            return redirect()->route('users.index')->with('error','You cannot delete your own account');
        }
        $user->delete();
        return redirect()->route('users.index');
    }

}