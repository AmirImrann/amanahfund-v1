
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Details | AmanahFund</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F6F8F7;
            color: #18332B;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 40px 24px;
        }

        a {
            color: #087F68;
            text-decoration: none;
            font-weight: 600;
        }

        .heading {
            margin: 28px 0;
        }

        .heading h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #718078;
        }

        .card {
            background: white;
            border: 1px solid #E5ECE8;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 22px;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: #EAF5F0;
            color: #087F68;
        }

        .status.pending {
            background: #FFF5DB;
            color: #9A6B00;
        }

        .status.failed,
        .status.cancelled {
            background: #FCEAEA;
            color: #B42318;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .detail-label {
            color: #718078;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .amount {
            color: #087F68;
            font-size: 28px;
            font-weight: bold;
        }

        .slot-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #E9EFEC;
        }

        .slot-row:last-child {
            border-bottom: none;
        }

        .slot-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .slot-price {
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-slots {
            color: #718078;
            padding: 15px 0;
            line-height: 1.6;
        }

        .tracking-note {
            background: #EAF5F0;
            border-radius: 10px;
            padding: 14px 16px;
            color: #315B4D;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .assigned-details {
            margin-top: 12px;
            padding: 14px;
            background: #F6F8F7;
            border: 1px solid #E5ECE8;
            border-radius: 10px;
        }

        .assigned-details p {
            margin-bottom: 7px;
            line-height: 1.5;
            font-size: 13px;
        }

        .assigned-details p:last-child {
            margin-bottom: 0;
        }

        .footer {
            margin-top: 25px;
        }

        @media(max-width: 600px) {
            .container {
                padding: 25px 16px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .heading h1 {
                font-size: 25px;
            }

            .card {
                padding: 20px;
            }

            .slot-row {
                gap: 12px;
            }
        }
    </style>
</head>

<body>

<main class="container">

    <a href="{{ route('donor.my-donations') }}">
        &larr; Back to My Donations
    </a>

    <header class="heading">
        <h1>Donation Details</h1>
        <p>Review your donation transaction and track your individual donation slots.</p>
    </header>

    @php
        $status = strtolower($donation->payment_status);
    @endphp

    <!-- TRANSACTION INFORMATION -->
    <section class="card">

        <h2>Transaction Information</h2>

        <div class="details-grid">

            <div>
                <p class="detail-label">Transaction Reference</p>
                <p class="detail-value">
                    {{ $donation->transaction_reference }}
                </p>
            </div>

            <div>
                <p class="detail-label">Payment Status</p>
                <span class="status {{ $status }}">
                    {{ $donation->payment_status }}
                </span>
            </div>

            <div>
                <p class="detail-label">Organisation</p>
                <p class="detail-value">
                    {{ $donation->tabung?->organization?->organization_name ?? 'Organisation unavailable' }}
                </p>
            </div>

            <div>
                <p class="detail-label">Payment Method</p>
                <p class="detail-value">
                    {{ $donation->payment_method }}
                </p>
            </div>

            <div>
                <p class="detail-label">Transaction Date</p>
                <p class="detail-value">
                    {{ $donation->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="detail-label">Payment Date</p>
                <p class="detail-value">
                    {{ $donation->paid_at?->format('d M Y, h:i A') ?? 'Not completed' }}
                </p>
            </div>

        </div>

    </section>

    <!-- DONATION SUMMARY -->
    <section class="card">

        <h2>Donation Summary</h2>

        <div class="details-grid">

            <div>
                <p class="detail-label">Total Donation</p>
                <p class="amount">
                    RM{{ number_format((float) $donation->total_amount, 2) }}
                </p>
            </div>

            <div>
                <p class="detail-label">Number of Slots</p>
                <p class="amount">
                    {{ $donation->slot_quantity }}
                </p>
            </div>

        </div>

    </section>

    <!-- DONATION TRACKING -->
    <section class="card">

        <h2>Donation Tracking</h2>

        <div class="tracking-note">
            Each donation slot represents an individual RM10 contribution.
            Successfully paid slots are randomly assigned to eligible fund
            allocations within the selected organisation.
        </div>

        @if($donation->payment_status !== 'Successful')

            <p class="empty-slots">
                Your donation is not yet confirmed. Individual donation
                slots and tracking information will become available
                after successful payment confirmation.
            </p>

        @elseif($donation->slots->isNotEmpty())

            @foreach($donation->slots as $slot)

                @php
                    $slotAllocation = $slot->slotAllocation;
                    $fundAllocation = $slotAllocation?->fundAllocation;
                    $fundRequest = $fundAllocation?->fundRequest;
                @endphp

                <div class="slot-row">

                    <div style="flex: 1;">

                        <p class="slot-name">
                            Donation Slot #{{ $slot->slot_number }}
                        </p>

                        <p class="detail-label">
                            Individual contribution:
                            RM{{ number_format((float) $slot->slot_amount, 2) }}
                        </p>

                        @if($fundRequest)

                            <span class="status">
                                Assigned
                            </span>

                            <div class="assigned-details">

                                <p>
                                    <strong>Fund Request:</strong>
                                    {{ $fundRequest->title }}
                                </p>

                                <p>
                                    <strong>Request ID:</strong>
                                    #{{ $fundRequest->fund_request_id }}
                                </p>

                                <p>
                                    <strong>Fund Allocation:</strong>
                                    RM{{ number_format((float) $fundAllocation->allocated_amount, 2) }}
                                </p>

                            </div>

                        @else

                            <span class="status pending">
                                Waiting for Fund Allocation
                            </span>

                            <p class="detail-label" style="margin-top: 9px; line-height: 1.6;">
                                This slot is waiting for an eligible fund
                                request to be allocated by the Admin.
                            </p>

                        @endif

                    </div>

                    <div class="slot-price">
                        RM{{ number_format((float) $slot->slot_amount, 2) }}
                    </div>

                </div>

            @endforeach

        @else

            <p class="empty-slots">
                No donation slots have been generated for this transaction.
                Please check again after payment confirmation.
            </p>

        @endif

    </section>

    <div class="footer">
        <a href="{{ route('donor.my-donations') }}">
            &larr; Return to My Donations
        </a>
    </div>

</main>

</body>
</html>
