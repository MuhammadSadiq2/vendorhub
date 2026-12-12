<form method="POST" action="{{route('users.update', $user->id)}}" >
    @csrf 
    @method('PUT')
    <label>Name:</label>
    <input type="text" name="name" value="{{$user->name}}">
    <br>
    <label>Email:</label>
    <input type="email" name="email" value="{{$user->email}}">
    <br>
    <label>Role:</label>
    <select name="role" id="role">
        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
    </select>
    <br>
    <button type="submit">Update</button>
</form>