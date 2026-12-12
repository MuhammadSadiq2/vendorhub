<h1>Users Page</h1>
@foreach ($users as $user)
    <h3>user name: {{ $user->name }}</h3>
    <h3>user email: {{ $user->email }}</h3>
    <h3>user role: {{ $user->role }}</h3>
    <a href="{{route('users.edit', $user->id)}}">edit</a>
    <form action="{{route('users.destroy', $user->id)}}" method="POST">
        @csrf 
        @method('DELETE')
        <button type="submit">delete</button>
    </form>
    <hr>
@endforeach
{{ $users->links() }}
