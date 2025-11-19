<!-- resources/views/tenant/contracts/pdf.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lease Agreement #{{ $lease->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; color: #000; margin: 30px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { margin: 0; }
        .header small { display: block; }
        .section { margin-bottom: 20px; }
        .section h4 { text-align: center; margin-bottom: 10px; }
        .section p { margin: 5px 0; }
        ol { padding-left: 20px; margin: 5px 0; }
        .signatures { margin-top: 50px; width: 100%; }
        .signatures .col { width: 45%; display: inline-block; text-align: center; vertical-align: top; }
        .signature-line { margin-top: 60px; }
    </style>
</head>
<body>

<div class="header">
    <h3>{{ $lease->property->landlord->busness_name ?? config('app.name') }}</h3>
    <p>
    <small>{{ $lease->property->landlord->location ?? '' }}</small>
    <small>{{ $lease->property->landlord->phone ?? '' }} | {{ $lease->property->landlord->email ?? '' }}</small>
</div>

<div class="section">
    <h4>RESIDENTIAL LEASE AGREEMENT</h4>
    <p>
    <p>
        This agreement is made and signed today, On  
        <strong> {{ \Carbon\Carbon::parse($lease->start_date)->format('d M Y') }}</strong>, between the
        <strong>{{ $lease->property->landlord->name ?? '.........................' }}</strong>
    (hereinafter referred to as the "Landlord and owener of ") 
    <strong>{{ $lease->property->landlord->busness_name ?? config('app.name') }}</strong>
     of the one part, and <strong>{{ $lease->tenant->name ?? $lease->tenant->user->name ?? '---------------------' }}</strong>
    (hereinafter referred to as the "Tenant") of the other part </p>   
    <p>Whereas the Council is the rightful owner of the said hall located in the 
       Kayanga area and has agreed to lease it to the aforementioned party under the terms of this agreement;
    </p>
    <p>Whereas the Lessor has the authority to lease the said hall to any institution or
         individual in order to generate income;
    </p>
    <p>
        And whereas the Lessee has willingly and knowingly agreed to rent the said premises as the tenant;
    </p>
    
</div>
<div class="section">
    <p>
        NOW THEREFORE, this agreement witnesses the following terms and conditions:
   </p>
   <p>
       1. That the Lessee shall pay a sum of<strong> {{ number_format($lease->unit->rent_amount, 2) }} TZS </strong> per Month, 
   </p>
   @php
        $start = \Carbon\Carbon::parse($lease->start_date);
        $end   = \Carbon\Carbon::parse($lease->end_date);
        $diff  = $start->diff($end);
   @endphp
   <p>
       2. TThat this agreement shall be valid for a period of 
       <strong>  
         {{ $diff->y > 0 ? $diff->y.' years ' : '' }}
         {{ $diff->m > 0 ? $diff->m.' months ' : '' }}
         {{ $diff->d > 0 ? $diff->d.' days' : '' }}
       </strong>
       days, starting from
       <strong>  {{ \Carbon\Carbon::parse($lease->start_date)->format('d M Y') }} </strong> 
       to ,
       <strong> {{ \Carbon\Carbon::parse($lease->end_date)->format('d M Y') }} </strong>
       After the expiry of this period, a new agreement may be signed upon mutual consent of both parties.
   </p>
</div>

<div class="section">
    <h6>Terms & Conditions</h6>
    <ol>
        <li>The Tenant agrees to pay rent on or before the 1st day of each month.</li>
        <li>The Tenant shall keep the premises in good condition and is responsible for damages beyond normal wear.</li>
        <li>The Landlord may enter the premises for inspections with prior notice.</li>
        <li>This agreement is governed by the laws of the United Republic of Tanzania.</li>
    </ol>
</div>

<div class="signatures">
    <div class="col">
        <div class="signature-line">___________________________</div>
        <p><strong>Landlord Signature</strong></p>
        <p>Date: _____________________</p>
    </div>
    <div class="col" style="float: right;">
        <div class="signature-line">___________________________</div>
        <p><strong>Tenant Signature</strong></p>
        <p>Date: _____________________</p>
    </div>
</div>


</body>
</html>
