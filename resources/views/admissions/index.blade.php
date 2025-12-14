@extends('admissions.layout')

@section('title', 'Admission Records')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Admission Records</h4>
            <a href="{{ route('admissions.create') }}" class="btn btn-primary">Create New</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>GST Roll</th>
                        <th>Candidate Name</th>
                        <th>Unit</th>
                        <th>Quota</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admissions as $admission)
                    <tr>
                        <td>{{ $admission->id }}</td>
                        <td>{{ $admission->gst_roll }}</td>
                        <td>{{ $admission->candidate_name }}</td>
                        <td>{{ $admission->unit }}</td>
                        <td>{{ $admission->quota }}</td>
                        <td>{{ $admission->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('admissions.show', $admission->id) }}" 
                               class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('admissions.download-pdf', $admission->id) }}" 
                               class="btn btn-sm btn-pdf">Download PDF</a>
                            <a href="{{ route('admissions.view-pdf', $admission->id) }}" 
                               target="_blank"
                               class="btn btn-sm btn-warning">View PDF</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No admission records found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection