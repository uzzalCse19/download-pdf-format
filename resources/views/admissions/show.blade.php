@extends('admissions.layout')

@section('title', 'Admission Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Admission Acknowledgement Slip</h4>
                    <div>
                        <a href="{{ route('admissions.download-pdf', $admission->id) }}" 
                           class="btn btn-pdf me-2">Download PDF</a>
                        <a href="{{ route('admissions.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- This is the same content as the PDF view -->
                @include('admissions.pdf-content')
            </div>
        </div>
    </div>
</div>
@endsection