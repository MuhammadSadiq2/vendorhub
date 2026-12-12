<x-site-layout title="Users" :admin="true">
    <div class="vh-existing">
        <h1>Users Page</h1>
        @foreach ($users as $user)
            <h3>user name: {{ $user->name }}</h3>
            <h3>user email: {{ $user->email }}</h3>
            <h3>user role: {{ $user->role }}</h3>
            <a href="{{route('users.edit', $user->id)}}">edit</a>
            @if ($user->id !== auth()->id())
            <form action="{{route('users.destroy', $user->id)}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">delete</button>
            </form>
            @endif
            <hr>
        @endforeach
        @if ($users->isEmpty())
            <x-empty-state title="No users found" />
        @endif
        {{ $users->links() }}
    </div>
</x-site-layout>
