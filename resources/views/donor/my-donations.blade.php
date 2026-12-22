<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Donations | AmanahFund</title>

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
            max-width: 1150px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .back {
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

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            border: 1px solid #E5ECE8;
        }

        .stat-label {
            color: #718078;
            font-size: 14px;
        }

        .stat-value {
            font-size: 27px;
            font-weight: bold;
            margin-top: 12px;
        }

        .history h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #E9EFEC;
            font-size: 14px;
        }

        th {
            color: #718078;
            font-weight: 600;
            background: #FAFCFB;
        }

        .reference {
            font-weight: 600;
            color: #18332B;
        }

        .amount {
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .successful {
            background: #EAF5F0;
            color: #087F68;
        }

        .pending {
            background: #FFF5DB;
            color: #9A6B00;
        }

        .failed, .cancelled {
            background: #FCEAEA;
            color: #B42318;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #718078;
        }

        .empty a {
            display: inline-block;
            margin-top: 18px;
            background: #087F68;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 8px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 700px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 25px 16px;
            }

            .heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<main class="container">

    <a href="{{ route('dashboard') }}" class="back">
        &larr; Back to Dashboard
    </a>

    <header class="heading">
        <h1>My Donations</h1>
        <p>View and manage your donation history with AmanahFund.</p>
    </header>

    <section class="stats">

        <div class="card">
            <p class="stat-label">Total Donated</p>
            <div class="stat-value">
                RM{{ number_format((float) $totalDonated, 2) }}
            </div>
        </div>

        <div class="card">
            <p class="stat-label">Total Transactions</p>
            <div class="stat-value">
                {{ number_format($totalTransactions) }}
            </div>
        </div>

        <div class="card">
            <p class="stat-label">Donation Slots</p>
            <div class="stat-value">
                {{ number_format($totalSlots) }}
            </div>
        </div>

    </section>

    <section class="card history">

        <h2>Donation History</h2>

        @if($donations->count() > 0)

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Transaction Reference</th>
                            <th>Organisation</th>
                            <th>Date</th>
                            <th>Slots</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($donations as $donation)

                        @php
                            $status = strtolower($donation->payment_status);
                        @endphp

                        <tr>
                            <td class="reference">
                                {{ $donation->transaction_reference }}
                            </td>

                            <td>
                                {{ $donation->tabung?->organization?->organization_name ?? 'Organisation unavailable' }}
                            </td>

                            <td>
                                {{ $donation->paid_at
                                    ? $donation->paid_at->format('d M Y')
                                    : $donation->created_at->format('d M Y') }}
                            </td>

                            <td>
                                {{ $donation->slot_quantity }}
                            </td>

                            <td class="amount">
                                RM{{ number_format((float) $donation->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="status {{ $status }}">
                                    {{ $donation->payment_status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('donor.donation-details', $donation->transaction_id) }}"
                                style="color:#087F68;font-weight:600;text-decoration:none;">
                                    View Details →
                                </a>
                            </td>
                        </tr>

                    @endforeach

                    </tbody>
                </table>

            </div>

            <div class="pagination">
                {{ $donations->links() }}
            </div>

        @else

            <div class="empty">
                <h3>No donations yet</h3>
                <p>Your donation history will appear here after you make a donation.</p>

                <a href="{{ route('donor.home') }}">
                    Explore Organisations
                </a>
            </div>

        @endif

    </section>

</main>

</body>
</html>
