@extends('layout')

@section('content')
    <div class="flex items-center justify-between border-b pb-3 mb-4">
        <h2 class="text-2xl font-semibold">{{ __('My Profile') }}</h2>
    </div>

    <div class="rounded-xl border bg-white p-6 max-w-2xl">
        <form action="{{ route('profile.update') }}" method="POST">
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
                
                <div class="border-t pt-4 mt-6">
                    <h3 class="text-lg font-medium mb-3">{{ __('Change Password') }}</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">{{ __('Current Password') }}</label>
                            <input type="password" name="current_password" class="w-full rounded-md border px-3 py-2">
                            @error('current_password')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">{{ __('New Password') }}</label>
                            <input type="password" name="new_password" class="w-full rounded-md border px-3 py-2">
                            @error('new_password')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">{{ __('Confirm New Password') }}</label>
                            <input type="password" name="new_password_confirmation" class="w-full rounded-md border px-3 py-2">
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="rounded-md bg-gray-900 text-white px-4 py-2 text-sm">{{ __('Update Profile') }}</button>
            </div>
        </form>
    </div>
@endsection
