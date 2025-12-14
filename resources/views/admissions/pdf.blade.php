<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admission Acknowledgement Slip - {{ $admission->gst_roll }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        
        .header h2 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #34495e;
        }
        
        hr {
            border: 0;
            border-top: 2px solid #000;
            margin: 20px 0;
        }
        
        .info-section {
            margin-bottom: 20px;
        }
        
        .info-row {
            margin-bottom: 8px;
        }
        
        .roll-digits {
            margin: 10px 0;
        }
        
        .digit-box {
            display: inline-block;
            width: 20px;
            height: 25px;
            border: 1px solid #000;
            text-align: center;
            margin: 0 1px;
            font-weight: bold;
            line-height: 25px;
        }
        
        .tables-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .table-section {
            width: 48%;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .subject-table {
            width: 100%;
        }
        
        .payment-instructions {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #007bff;
        }
        
        .payment-instructions h4 {
            margin-top: 0;
            color: #007bff;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .last-modified {
            text-align: right;
            margin-bottom: 10px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="last-modified">
        Generated: {{ now()->format('Y-m-d H:i:s') }}
    </div>
    
    <div class="header">
        <h1>Undergraduate Admission 2021-22</h1>
        <h2>Acknowledgement Slip</h2>
    </div>
    
    <hr>
    
    <div class="info-section">
        <div class="info-row">
            <strong>UNIT:</strong> {{ $admission->unit }}
        </div>
        <div class="info-row">
            <strong>GST ROLL:</strong> 
            <div class="roll-digits">
                @php
                    $rollDigits = str_split($admission->gst_roll);
                @endphp
                @foreach($rollDigits as $digit)
                    <span class="digit-box">{{ $digit }}</span>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <strong>Candidate:</strong> {{ $admission->candidate_name }}
        </div>
        <div class="info-row">
            <strong>Father:</strong> {{ $admission->father_name }}
        </div>
        <div class="info-row">
            <strong>Mother:</strong> {{ $admission->mother_name }}
        </div>
        <div class="info-row">
            <strong>Quota:</strong> {{ $admission->quota }}
        </div>
    </div>
    
    <hr>
    
    <div class="tables-container">
        <div class="table-section">
            <h3>Pending Bills</h3>
            <table>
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
                            <td colspan="2">No pending bills</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="table-section">
            <h3>Paid Bills</h3>
            <table>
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
                            <td colspan="2">No paid bills</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    <h3>Subject Choice Order</h3>
    <table class="subject-table">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Choice</th>
            </tr>
        </thead>
        <tbody>
            @if($admission->subject_choices)
                @php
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
                    <td colspan="2">No subject choices</td>
                </tr>
            @endif
        </tbody>
    </table>
    
    <div class="payment-instructions">
        <h4>Payment Instructions</h4>
        <p>{{ $admission->payment_instructions ?? 'No payment instructions provided.' }}</p>
    </div>
    
    <div class="footer">
        This is an electronically generated acknowledgement slip. No signature required.
    </div>
</body>
</html>