<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Residential Lease Agreement</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #000; line-height: 1.7; margin: 40px; }
        h1, h2, h3, h4 { text-align: center; margin: 0; }
        h2 { text-transform: uppercase; text-decoration: underline; margin-bottom: 10px; }
        p { text-align: justify; margin-bottom: 8px; }
        .header { text-align: center; line-height: 1.4; margin-bottom: 20px; }
        .header h3 { margin-bottom: 3px; }
        .section-title { font-weight: bold; text-decoration: underline; margin-top: 15px; }
        ol { margin-left: 20px; }
        .signatures { margin-top: 40px; }
        .signatures div { width: 45%; display: inline-block; vertical-align: top; text-align: center; }
        .small-text { font-size: 11px; color: #555; }
    </style>
</head>
<body>

<center>
    <div class="header">
        <h3><strong>{{ $property->name ?? 'Unknown Property' }}</strong></h3>

        @if(isset($owner))
            <<h3><strong>Owned by:</strong> {{ $owner->name ?? 'N/A' }}</h3>
            <<h3>{{ $property->location ?? 'Dar es Salaam' }}</h3>
            <<h3>{{ $owner->phone ?? 'N/A' }} | {{ $owner->email ?? 'N/A' }}</<h3>
        @else
            <<h3><strong>Owned by:</strong> Unknown</h3>
            <<h3>{{ $property->location ?? 'Dar es Salaam' }}</h3>
        @endif
    </div>
</center>

<h2>Residential Lease Agreement</h2>

<p>
    This agreement is made and signed today, on 
    <strong>{{ \Carbon\Carbon::parse($lease->start_date)->format('d M Y') }}</strong>, 
    between <strong> {{ $owner->name ?? 'N/A' }}</strong> (hereinafter referred to as the <strong>"Landlord"</strong>), 
    the lawful owner of <strong>{{ $property->name ?? 'the property' }}</strong> located in 
    <strong>Dar es Salaam</strong>, and <strong>{{ $tenant->name }}</strong> 
    (hereinafter referred to as the <strong>"Tenant"</strong>).
</p>

<p>
    The Landlord hereby leases to the Tenant the residential unit identified as 
    <strong>{{ $unit->unit_number ?? '-' }}</strong> within the above property. 
    The lease shall commence on <strong>{{ \Carbon\Carbon::parse($lease->start_date)->format('d M Y') }}</strong> 
    and shall continue until <strong>{{ \Carbon\Carbon::parse($lease->end_date)->format('d M Y') }}</strong>, 
    covering a total duration of 
    @php
        $start = \Carbon\Carbon::parse($lease->start_date);
        $end = \Carbon\Carbon::parse($lease->end_date);
        $months = $start->diffInMonths($end);
        $days = $start->diffInDays($end) % 30;
    @endphp
    <strong>{{ $months }} months and {{ $days }} days</strong>. 
    The agreed monthly rent is <strong>{{ number_format($unit->rent_amount, 2) }} TZS</strong>, 
    payable on or before the <strong>first (1st) day</strong> of each month. 
    The Tenant acknowledges receipt of the property in good and habitable condition, 
    and agrees to maintain the premises throughout the lease term.
</p>

<p>
    The Landlord reserves the right to inspect the property with reasonable prior notice, 
    and the Tenant shall not sublet, transfer, or assign this lease without written consent from the Landlord. 
    Should the Tenant fail to pay rent or violate any terms of this agreement, 
    the Landlord reserves the right to terminate the tenancy in accordance with the 
    <strong>Laws of the United Republic of Tanzania</strong>. 
    Upon expiration or termination of this agreement, the Tenant agrees to vacate and return 
    the property in the same condition as received, subject to normal wear and tear.
</p>

<p>
    The total rent payable for the entire lease period amounts to 
    <strong>{{ number_format($unit->rent_amount * $months, 2) }} TZS</strong>, 
    subject to any mutually agreed adjustments, service charges, or other applicable fees.
</p>

<h4 class="section-title">Terms & Conditions</h4>
<ol>
    <li>Rent must be paid on or before the first day of each month.</li>
    <li>The Tenant shall maintain cleanliness and good condition of the premises.</li>
    <li>No structural changes shall be made without the Landlord’s approval.</li>
    <li>In case of non-payment for 30 consecutive days, the Landlord may terminate this agreement.</li>
    <li>Disputes arising under this lease shall be settled under Tanzanian law.</li>
</ol>

<div class="signatures">
    <div>
        <p>_____________________________<br><strong>Landlord Signature</strong></p>
        <p>Date: ______________________</p>
    </div>
    <div>
        <p>_____________________________<br><strong>Tenant Signature</strong></p>
        <p>Date: ______________________</p>
    </div>
</div>

<p class="small-text" style="margin-top:40px; text-align:center;">
    Generated on {{ \Carbon\Carbon::now()->format('d M Y') }} — Tenant System | Property Management System
</p>

</body>
</html>
