@extends('layout')

@section('content')
    <div class="flex items-center justify-between border-b pb-3 mb-4">
        <h2 class="text-2xl font-semibold">{{ __('Users (title)') }}</h2>
        <button type="button" class="rounded-md bg-gray-900 text-white px-3 py-2 text-sm" data-dialog-target="addUserModal">
            {{ __('Add User') }}
        </button>
    </div>

    <div class="rounded-xl border bg-white">
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2 pr-4">{{ __('Name') }}</th>
                        <th class="py-2 pr-4">{{ __('Email') }}</th>
                        <th class="py-2 pr-4">{{ __('Role') }}</th>
                        <th class="py-2 pr-4">{{ __('Client') }}</th>
                        <th class="py-2 pr-4">{{ __('Created At') }}</th>
                        <th class="py-2">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($users as $user)
                    <tr class="table-row-hover">
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs {{ $user->role == 'admin' ? 'bg-red-100 text-red-700' : 'bg-sky-100 text-sky-700' }}">
                                {{ __( $user->role ) }}
                            </span>
                        </td>
                        <td>{{ $user->client ? $user->client->name : '-' }}</td>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                        <td>
                            @if($user->id !== auth()->id())
                            <a href="{{ route('users.edit', $user) }}" class="rounded-md border px-2 py-1 text-xs hover:bg-blue-50 inline-block">{{ __('Edit') }}</a>
                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-md border px-2 py-1 text-xs hover:bg-red-50">{{ __('Delete') }}</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <dialog id="addUserModal" class="rounded-lg w-[90vw] max-w-md">
        <form action="{{ route('users.store') }}" method="POST" class="p-4">
            @csrf
            <div class="text-lg font-semibold mb-3">{{ __('Add User') }}</div>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm mb-1">{{ __('Name') }}</label>
                    <input type="text" name="name" class="w-full rounded-md border px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm mb-1">{{ __('Email') }}</label>
                    <input type="email" name="email" class="w-full rounded-md border px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm mb-1">{{ __('Password') }}</label>
                    <input type="password" name="password" class="w-full rounded-md border px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm mb-1">{{ __('Role') }}</label>
                    <select name="role" class="w-full rounded-md border px-3 py-2" id="roleSelect" onchange="toggleClientSelect()">
                        <option value="client">{{ __('client') }}</option>
                        <option value="admin">{{ __('admin') }}</option>
                    </select>
                </div>
                <div id="clientSelectDiv">
                    <label class="block text-sm mb-1">{{ __('Assign to Client') }}</label>
                    <select name="client_id" class="w-full rounded-md border px-3 py-2">
                        <option value="">{{ __('Select Client...') }}</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" data-dialog-close class="rounded-md border px-3 py-2 text-sm">{{ __('Close') }}</button>
                <button type="submit" class="rounded-md bg-gray-900 text-white px-3 py-2 text-sm">{{ __('Add') }}</button>
            </div>
        </form>
    </dialog>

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
