@extends('layout')

@section('content')
    <h2>Dashboard</h2>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Today's Clicks</h5>
                    <p class="card-text display-4">{{ $todayClicks }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Clicks</h5>
                    <p class="card-text display-4">{{ $totalClicks }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Active Clients</h5>
                    <p class="card-text display-4">{{ $activeClients }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Pages</h5>
                    <p class="card-text display-4">{{ $totalPages }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Top Pages (Last 30 Days)</div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Page Name</th>
                                <th>Clicks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topPages as $page)
                            <tr>
                                <td>{{ $page['name'] }}</td>
                                <td>{{ $page['total'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Recent Clicks</div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Page</th>
                                <th>Time</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLogs as $log)
                            <tr>
                                <td>{{ $log->landingPage ? $log->landingPage->name : $log->page_code }}</td>
                                <td>{{ $log->clicked_at->diffForHumans() }}</td>
                                <td>{{ $log->ip_address }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
