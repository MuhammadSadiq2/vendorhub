<x-site-layout title="Users" :admin="true">
    <header class="mb-6">
        <h1 class="vh-heading">Users</h1>
        <p class="mt-2 text-sm text-slate-600">Manage customer and administrator accounts.</p>
    </header>

    @if ($users->isEmpty())
        <x-empty-state title="No users found" />
    @else
        <x-management-table label="User accounts">
            <thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Actions</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <th scope="row">
                            {{ $user->name }}
                            @if ($user->id === auth()->id())
                                <span class="ml-1 text-xs font-normal text-slate-500">(you)</span>
                            @endif
                        </th>
                        <td>{{ $user->email }}</td>
                        <td><x-status-label :value="$user->role === 'admin' ? 'admin' : 'customer'" /></td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="vh-row-action" aria-label="Edit {{ $user->name }}">Edit</a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="vh-row-action text-rose-700" type="submit" aria-label="Delete {{ $user->name }}"
                                                onclick="return confirm('Delete this user account?')">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-management-table>
        <div class="mt-5">{{ $users->links() }}</div>
    @endif
</x-site-layout>