@extends('layout')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Landing Pages</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPageModal">
            Add Landing Page
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Page Code</th>
                        <th>Name</th>
                        <th>Client</th>
                        <th>Target URL</th>
                        <th>Total Clicks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pages as $page)
                    <tr>
                        <td><code>{{ $page->page_code }}</code></td>
                        <td>{{ $page->name }}</td>
                        <td>{{ $page->client->name }}</td>
                        <td><a href="{{ $page->target_url }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 150px;">{{ $page->target_url }}</a></td>
                        <td>{{ $page->click_logs_count }}</td>
                        <td>
                            <form action="{{ route('pages.destroy', $page) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addPageModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('pages.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Landing Page</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Client</label>
                            <select name="client_id" class="form-select" required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Page Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Campaign A" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Page Code (Unique ID)</label>
                            <input type="text" name="page_code" class="form-control" placeholder="e.g. client1_page1" required>
                            <div class="form-text">This is the ID you will use in the landing page JS.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Target URL (Optional)</label>
                            <input type="url" name="target_url" class="form-control" placeholder="https://wa.me/...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Page</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
