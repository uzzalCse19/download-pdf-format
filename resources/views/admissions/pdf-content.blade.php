<div class="admission-slip">
    <div class="text-center mb-4">
        <h2 class="mb-1">Undergraduate Admission 2021-22</h2>
        <h3 class="mb-4">Acknowledgement Slip</h3>
    </div>
    
    <hr class="mb-4">
    
    <div class="row mb-4">
        <div class="col-md-6">
            <p class="mb-2"><strong>UNIT:</strong> {{ $admission->unit }}</p>
            <p class="mb-2"><strong>GST ROLL:</strong> 
                @php
                    $rollDigits = str_split($admission->gst_roll);
                @endphp
                @foreach($rollDigits as $digit)
                    <span class="digit-box">{{ $digit }}</span>
                @endforeach
            </p>
        </div>
        <div class="col-md-6 text-end">
            <p class="mb-2"><strong>Last Modified:</strong> {{ $admission->updated_at->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
    
    <div class="mb-4">
        <p class="mb-1"><strong>Candidate:</strong> {{ $admission->candidate_name }}</p>
        <p class="mb-1"><strong>Father:</strong> {{ $admission->father_name }}</p>
        <p class="mb-1"><strong>Mother:</strong> {{ $admission->mother_name }}</p>
        <p class="mb-1"><strong>Quota:</strong> {{ $admission->quota }}</p>
    </div>
    
    <hr class="mb-4">
    
    <div class="row mb-4">
        <div class="col-md-6">
            <h5>Pending Bills</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Bill No.</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @if($admission->pending_bills)
                        @foreach($admission->pending_bills as $bill)
                        <tr>
                            <td>{{ $bill['bill_no'] }}</td>
                            <td>{{ number_format($bill['amount'], 0) }} Tk</td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="2" class="text-center">No pending bills</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="col-md-6">
            <h5>Paid Bills</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Bill No.</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @if($admission->paid_bills)
                        @foreach($admission->paid_bills as $bill)
                        <tr>
                            <td>{{ $bill['bill_no'] }}</td>
                            <td>{{ number_format($bill['amount'], 0) }} Tk</td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="2" class="text-center">No paid bills</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mb-4">
        <h5>Subject Choice Order</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Choice</th>
                </tr>
            </thead>
            <tbody>
                @if($admission->subject_choices)
                    @php
                        // Sort by choice order
                        $sortedSubjects = collect($admission->subject_choices)->sortBy('choice');
                    @endphp
                    @foreach($sortedSubjects as $subject)
                    <tr>
                        <td>{{ $subject['subject'] }}</td>
                        <td>{{ $subject['choice'] }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="2" class="text-center">No subject choices</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    <hr class="mb-4">
    
    <div class="payment-instructions">
        <h5>Payment Instructions</h5>
        <p class="mb-0">{{ $admission->payment_instructions ?? 'No payment instructions provided.' }}</p>
    </div>
</div>

<style>
    .digit-box {
        display: inline-block;
        width: 25px;
        height: 30px;
        border: 1px solid #000;
        text-align: center;
        margin: 0 2px;
        padding-top: 3px;
        font-weight: bold;
    }
    
    .admission-slip {
        font-family: Arial, sans-serif;
    }
    
    .admission-slip h2 {
        color: #2c3e50;
    }
    
    .admission-slip h3 {
        color: #34495e;
    }
    
    .admission-slip table {
        font-size: 14px;
    }
    
    .admission-slip .table-bordered th,
    .admission-slip .table-bordered td {
        border-color: #000;
    }
    
    .payment-instructions {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        border-left: 4px solid #007bff;
    }
</style>