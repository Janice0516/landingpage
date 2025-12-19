@extends('layout')

@section('content')
    <div class="flex items-center justify-between border-b pb-3 mb-4">
        <h2 class="text-2xl font-semibold">{{ __('Clients') }}</h2>
        <button type="button" class="rounded-md bg-gray-900 text-white px-3 py-2 text-sm" data-dialog-target="addClientModal">
            {{ __('Add Client') }}
        </button>
    </div>

    <div class="rounded-xl border bg-white">
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2 pr-4">ID</th>
                        <th class="py-2 pr-4">{{ __('Name') }}</th>
                        <th class="py-2 pr-4">{{ __('Status') }}</th>
                        <th class="py-2 pr-4">{{ __('Landing Pages (count)') }}</th>
                        <th class="py-2 pr-4">{{ __('Created At') }}</th>
                        <th class="py-2">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td class="py-2 pr-4">{{ $client->id }}</td>
                        <td class="py-2 pr-4">{{ $client->name }}</td>
                        <td class="py-2 pr-4">
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs {{ $client->status == 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ __($client->status) }}
                            </span>
                        </td>
                        <td class="py-2 pr-4">{{ $client->landing_pages_count }}</td>
                        <td class="py-2 pr-4">{{ $client->created_at->format('Y-m-d') }}</td>
                        <td class="py-2">
                            <button class="rounded-md border px-2 py-1 text-xs hover:bg-gray-50" data-dialog-target="editClientModal{{ $client->id }}">{{ __('Edit') }}</button>
                        </td>
                    </tr>

                    <dialog id="editClientModal{{ $client->id }}" class="rounded-lg w-[90vw] max-w-md">
                        <form action="{{ route('clients.update', $client) }}" method="POST" class="p-4">
                            @csrf
                            @method('PUT')
                            <div class="text-lg font-semibold mb-3">{{ __('Edit Client') }}</div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm mb-1">{{ __('Name') }}</label>
                                    <input type="text" name="name" class="w-full rounded-md border px-3 py-2" value="{{ $client->name }}" required>
                                </div>
                                <div>
                                    <label class="block text-sm mb-1">{{ __('Status') }}</label>
                                    <select name="status" class="w-full rounded-md border px-3 py-2">
                                        <option value="active" {{ $client->status == 'active' ? 'selected' : '' }}>{{ __('active') }}</option>
                                        <option value="suspended" {{ $client->status == 'suspended' ? 'selected' : '' }}>{{ __('suspended') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" data-dialog-close class="rounded-md border px-3 py-2 text-sm">{{ __('Close') }}</button>
                                <button type="submit" class="rounded-md bg-gray-900 text-white px-3 py-2 text-sm">{{ __('Save changes') }}</button>
                            </div>
                        </form>
                    </dialog>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <dialog id="addClientModal" class="rounded-lg w-[90vw] max-w-md">
        <form action="{{ route('clients.store') }}" method="POST" class="p-4">
            @csrf
            <div class="text-lg font-semibold mb-3">{{ __('Add Client') }}</div>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm mb-1">{{ __('Client Name') }}</label>
                    <input type="text" name="name" class="w-full rounded-md border px-3 py-2" required>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" data-dialog-close class="rounded-md border px-3 py-2 text-sm">{{ __('Close') }}</button>
                <button type="submit" class="rounded-md bg-gray-900 text-white px-3 py-2 text-sm">{{ __('Add Client') }}</button>
            </div>
        </form>
    </dialog>
@endsection
