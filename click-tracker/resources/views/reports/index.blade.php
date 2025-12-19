@extends('layout')

@section('content')
    <div class="flex items-center justify-between border-b pb-3 mb-4">
        <h2 class="text-2xl font-semibold">{{ __('Reports') }}</h2>
    </div>

    <div class="rounded-xl border bg-white p-4 mb-4">
        <form method="GET" action="{{ route('reports.index') }}" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium mb-1">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-md border px-3 py-2">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium mb-1">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-md border px-3 py-2">
            </div>
            <div>
                <button type="submit" class="rounded-md bg-gray-900 text-white px-4 py-2 text-sm">{{ __('Filter') }}</button>
            </div>
            <div>
                <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="inline-block rounded-md bg-emerald-600 text-white px-4 py-2 text-sm">{{ __('Export CSV') }}</a>
            </div>
        </form>
    </div>

    <div class="rounded-xl border bg-white">
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="py-2 pr-4">{{ __('Date/Time') }}</th>
                        <th class="py-2 pr-4">{{ __('Page Code') }}</th>
                        <th class="py-2 pr-4">{{ __('Page Name') }}</th>
                        @if(auth()->user()->isAdmin())
                        <th class="py-2 pr-4">{{ __('Client') }}</th>
                        @endif
                        <th class="py-2 pr-4">{{ __('IP Address') }}</th>
                        <th class="py-2">{{ __('User Agent') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($logs as $log)
                    <tr class="table-row-hover">
                        <td class="py-2 pr-4">{{ $log->clicked_at->format('Y-m-d H:i:s') }}</td>
                        <td class="py-2 pr-4">{{ $log->page_code }}</td>
                        <td class="py-2 pr-4">{{ $log->landingPage ? $log->landingPage->name : '-' }}</td>
                        @if(auth()->user()->isAdmin())
                        <td class="py-2 pr-4">{{ $log->landingPage && $log->landingPage->client ? $log->landingPage->client->name : '-' }}</td>
                        @endif
                        <td class="py-2 pr-4">{{ $log->ip_address }}</td>
                        <td class="py-2 text-xs">{{ Str::limit($log->user_agent, 50) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-500">{{ __('No data found for the selected date range.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="p-4 border-t">
            {{ $logs->appends(['start_date' => $startDate, 'end_date' => $endDate])->links() }}
        </div>
        @endif
    </div>
@endsection
