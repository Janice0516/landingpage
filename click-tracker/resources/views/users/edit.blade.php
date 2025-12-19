@extends('layout')

@section('content')
    <div class="flex items-center justify-between border-b pb-3 mb-4">
        <h2 class="text-2xl font-semibold">{{ __('Edit User') }}</h2>
        <a href="{{ route('users.index') }}" class="rounded-md border px-3 py-2 text-sm">{{ __('Back') }}</a>
    </div>

    <div class="rounded-xl border bg-white p-6 max-w-2xl">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-md border px-3 py-2" required>
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-md border px-3 py-2" required>
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Password') }}</label>
                    <input type="password" name="password" class="w-full rounded-md border px-3 py-2" placeholder="{{ __('Leave blank to keep current password') }}">
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Role') }}</label>
                    <select name="role" class="w-full rounded-md border px-3 py-2" id="roleSelect" onchange="toggleClientSelect()">
                        <option value="client" {{ old('role', $user->role) == 'client' ? 'selected' : '' }}>{{ __('client') }}</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>{{ __('admin') }}</option>
                    </select>
                    @error('role')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div id="clientSelectDiv" style="{{ old('role', $user->role) == 'admin' ? 'display:none' : '' }}">
                    <label class="block text-sm font-medium mb-1">{{ __('Assign to Client') }}</label>
                    <select name="client_id" class="w-full rounded-md border px-3 py-2">
                        <option value="">{{ __('Select Client...') }}</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $user->client_id) == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <a href="{{ route('users.index') }}" class="rounded-md border px-4 py-2 text-sm">{{ __('Cancel') }}</a>
                <button type="submit" class="rounded-md bg-gray-900 text-white px-4 py-2 text-sm">{{ __('Update') }}</button>
            </div>
        </form>
    </div>

    <script>
        function toggleClientSelect() {
            const role = document.getElementById('roleSelect').value;
            const clientDiv = document.getElementById('clientSelectDiv');
            if (role === 'admin') {
                clientDiv.style.display = 'none';
            } else {
                clientDiv.style.display = 'block';
            }
        }
    </script>
@endsection
