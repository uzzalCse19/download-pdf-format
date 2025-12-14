@extends('admissions.layout')

@section('title', 'Create Admission Record')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Create New Admission Record</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admissions.store') }}" method="POST" id="admissionForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unit" class="form-label">Unit *</label>
                            <input type="text" class="form-control" id="unit" name="unit" 
                                   value="{{ old('unit') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="gst_roll" class="form-label">GST Roll No. *</label>
                            <input type="text" class="form-control" id="gst_roll" name="gst_roll" 
                                   value="{{ old('gst_roll') }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="candidate_name" class="form-label">Candidate Name *</label>
                        <input type="text" class="form-control" id="candidate_name" name="candidate_name" 
                               value="{{ old('candidate_name') }}" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="father_name" class="form-label">Father's Name *</label>
                            <input type="text" class="form-control" id="father_name" name="father_name" 
                                   value="{{ old('father_name') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="mother_name" class="form-label">Mother's Name *</label>
                            <input type="text" class="form-control" id="mother_name" name="mother_name" 
                                   value="{{ old('mother_name') }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quota" class="form-label">Quota *</label>
                        <select class="form-select" id="quota" name="quota" required>
                            <option value="">Select Quota</option>
                            <option value="FFQ-GC" {{ old('quota') == 'FFQ-GC' ? 'selected' : '' }}>FFQ-GC</option>
                            <option value="FFQ" {{ old('quota') == 'FFQ' ? 'selected' : '' }}>FFQ</option>
                            <option value="General" {{ old('quota') == 'General' ? 'selected' : '' }}>General</option>
                            <option value="Tribal" {{ old('quota') == 'Tribal' ? 'selected' : '' }}>Tribal</option>
                            <option value="Freedom Fighter" {{ old('quota') == 'Freedom Fighter' ? 'selected' : '' }}>Freedom Fighter</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pending Bills</label>
                            <div id="pendingBillsContainer">
                                <div class="bill-entry mb-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="pending_bills[0][bill_no]" 
                                               placeholder="Bill No.">
                                        <input type="number" class="form-control" name="pending_bills[0][amount]" 
                                               placeholder="Amount">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" 
                                    onclick="addBill('pending')">+ Add Bill</button>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Paid Bills</label>
                            <div id="paidBillsContainer">
                                <div class="bill-entry mb-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="paid_bills[0][bill_no]" 
                                               placeholder="Bill No.">
                                        <input type="number" class="form-control" name="paid_bills[0][amount]" 
                                               placeholder="Amount">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" 
                                    onclick="addBill('paid')">+ Add Bill</button>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Subject Choices</label>
                        <div id="subjectChoicesContainer">
                            @for($i = 0; $i < 6; $i++)
                            <div class="subject-choice mb-2">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="subject_choices[{{ $i }}][subject]" 
                                           placeholder="Subject Name">
                                    <input type="number" class="form-control" name="subject_choices[{{ $i }}][choice]" 
                                           placeholder="Choice Order" value="{{ $i + 1 }}">
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_instructions" class="form-label">Payment Instructions</label>
                        <textarea class="form-control" id="payment_instructions" name="payment_instructions" 
                                  rows="3">{{ old('payment_instructions', 'Pay your bill using DBBL, Mobile banking (Rocket). Please visit "Payment Instruction" page on the website for detail instruction.') }}</textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admissions.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let pendingBillCount = 1;
let paidBillCount = 1;

function addBill(type) {
    const containerId = type === 'pending' ? 'pendingBillsContainer' : 'paidBillsContainer';
    const count = type === 'pending' ? pendingBillCount : paidBillCount;
    
    const div = document.createElement('div');
    div.className = 'bill-entry mb-2';
    div.innerHTML = `
        <div class="input-group">
            <input type="text" class="form-control" name="${type}_bills[${count}][bill_no]" 
                   placeholder="Bill No.">
            <input type="number" class="form-control" name="${type}_bills[${count}][amount]" 
                   placeholder="Amount">
            <button type="button" class="btn btn-outline-danger" onclick="removeBill(this)">×</button>
        </div>
    `;
    
    document.getElementById(containerId).appendChild(div);
    
    if (type === 'pending') {
        pendingBillCount++;
    } else {
        paidBillCount++;
    }
}

function removeBill(button) {
    button.closest('.bill-entry').remove();
}
</script>
@endpush