@extends('layout')

@section('content')
    <div class="flex items-center justify-between border-b pb-3 mb-4">
        <h2 class="text-2xl font-semibold">{{ __('System Settings') }}</h2>
    </div>

    <div class="rounded-xl border bg-white p-6 max-w-2xl">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Site Name') }}</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" class="w-full rounded-md border px-3 py-2" required>
                    @error('site_name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Default Language') }}</label>
                    <select name="default_language" class="w-full rounded-md border px-3 py-2">
                        <option value="zh_CN" {{ old('default_language', $settings['default_language']) == 'zh_CN' ? 'selected' : '' }}>中文</option>
                        <option value="en" {{ old('default_language', $settings['default_language']) == 'en' ? 'selected' : '' }}>English</option>
                    </select>
                    @error('default_language')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="rounded-md bg-gray-900 text-white px-4 py-2 text-sm">{{ __('Save Settings') }}</button>
            </div>
        </form>
    </div>
@endsection
