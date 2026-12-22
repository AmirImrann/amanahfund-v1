
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Make a Donation | AmanahFund</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f6f8f7;
            color: #18332b;
        }

        a { text-decoration: none; color: inherit; }

        .navbar {
            background: white;
            height: 72px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e7eeea;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #087f68;
        }

        .brand span { color: #18332b; }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            color: #087f68;
            font-weight: 700;
            font-size: 14px;
        }

        .heading { margin: 25px 0; }

        .heading h1 {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .heading p {
            color: #7b8982;
            font-size: 14px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1.3fr .8fr;
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid #e7eeea;
            border-radius: 16px;
            padding: 26px;
            margin-bottom: 20px;
        }

        .card h2 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .org {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf1ef;
        }

        .org img, .org-placeholder {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 12px;
            background: #eaf5f0;
        }

        .org-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #087f68;
            font-size: 25px;
            font-weight: 800;
        }

        .org h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .org p {
            font-size: 13px;
            color: #87958e;
        }

        .slot-description {
            color: #7b8982;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .tabung-select {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #dce8e1;
            border-radius: 10px;
            background: white;
            color: #18332b;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .tabung-select:focus {
            border-color: #087f68;
        }

        .tabung-description {
            color: #87958e;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 10px;
        }

        .field-error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 8px;
        }

        .tabung-info {
            background: #f3f8f5;
            border: 1px solid #e3eee7;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .tabung-info p {
            font-size: 13px;
            color: #65776e;
            margin-bottom: 7px;
        }

        .tabung-info p:last-child {
            margin-bottom: 0;
        }

        .tabung-info strong {
            color: #18332b;
        }

        .slot-price {
            background: #eaf5f0;
            padding: 18px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .slot-price span {
            color: #52675d;
            font-size: 14px;
            font-weight: 600;
        }

        .slot-price strong {
            color: #087f68;
            font-size: 22px;
        }

        .quantity-label {
            font-size: 14px;
            font-weight: 700;
            display: block;
            margin-bottom: 11px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quantity-control button {
            width: 43px;
            height: 43px;
            border: 1px solid #dce8e1;
            background: white;
            border-radius: 10px;
            font-size: 22px;
            color: #087f68;
            cursor: pointer;
        }

        .quantity-control input {
            width: 100px;
            height: 43px;
            border: 1px solid #dce8e1;
            border-radius: 10px;
            text-align: center;
            font-size: 17px;
            font-weight: 700;
            font-family: inherit;
            color: #18332b;
        }

        .hint {
            color: #94a099;
            font-size: 12px;
            margin-top: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #edf1ef;
            font-size: 14px;
        }

        .summary-row span { color: #7b8982; }

        .summary-row strong {
            font-weight: 700;
            text-align: right;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            font-weight: 800;
        }

        .total strong {
            color: #087f68;
            font-size: 24px;
        }

        .continue {
            display: block;
            width: 100%;
            border: 0;
            background: #087f68;
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            margin-top: 22px;
            cursor: pointer;
            font-family: inherit;
        }

        .continue:hover { background: #066b58; }

        .continue:disabled {
            background: #aab8b1;
            cursor: not-allowed;
        }

        .note {
            font-size: 12px;
            color: #89958f;
            line-height: 1.7;
            margin-top: 14px;
            text-align: center;
        }

        .empty-message {
            background: #fff8e8;
            border: 1px solid #f0dfb7;
            color: #806329;
            padding: 16px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        @media(max-width: 720px) {
            .navbar { padding: 0 20px; }
            .container { margin: 25px auto; padding: 0 15px; }
            .grid { grid-template-columns: 1fr; }
            .heading h1 { font-size: 24px; }
            .card { padding: 21px; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('donor.home') }}" class="brand">
        Amanah<span>Fund.</span>
    </a>

    <a href="{{ route('dashboard') }}" style="font-size:14px;font-weight:700;">
        Dashboard
    </a>
</nav>

<main class="container">

    <a href="{{ route('donor.organizations.show', $organization) }}" class="back">
        ← Back to organisation
    </a>

    <div class="heading">
        <h1>Make a Donation</h1>
        <p>Your contribution can make a meaningful difference.</p>
    </div>

    <form method="POST"
          action="{{ route('donor.stripe.checkout', $organization) }}"
          id="donationForm">

        @csrf

        <div class="grid">

            <section>

                <div class="card">
                    <h2>Selected Organisation</h2>

                    <div class="org">

                        @if($organization->profile_image)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($organization->profile_image) }}"
                                alt="Organisation profile">
                        @else
                            <div class="org-placeholder">
                                {{ strtoupper(substr($organization->organization_name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <h3>{{ $organization->organization_name }}</h3>
                            <p>{{ $organization->organization_type ?? 'Charitable Organisation' }}</p>
                        </div>

                    </div>
                </div>

                <div class="card">
                    <h2>Select a Tabung</h2>

                    <p class="slot-description">
                        Choose the specific active Tabung you want to support.
                        Your donation will be recorded under the selected Tabung.
                    </p>

                    @if($tabungs->isNotEmpty())

                        <label class="field-label" for="tabung_id">
                            Available Tabungs
                        </label>

                        <select
                            name="tabung_id"
                            id="tabung_id"
                            class="tabung-select"
                            required>

                            <option value="">-- Select a Tabung --</option>

                            @foreach($tabungs as $tabung)
                                <option
                                    value="{{ $tabung->tabung_id }}"
                                    data-name="{{ $tabung->tabung_name }}"
                                    data-target="{{ number_format((float) $tabung->target_amount, 2, '.', '') }}"
                                    data-balance="{{ number_format((float) $tabung->available_balance, 2, '.', '') }}"
                                    {{ (string) old('tabung_id') === (string) $tabung->tabung_id ? 'selected' : '' }}>

                                    {{ $tabung->tabung_name }}

                                </option>
                            @endforeach

                        </select>

                        @error('tabung_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                        <p class="tabung-description">
                            Please make sure you select the correct Tabung before continuing.
                        </p>

                        <div class="tabung-info" id="tabungInfo" hidden>
                            <p>
                                Selected Tabung:
                                <strong id="selectedTabungName">-</strong>
                            </p>
                            <p>
                                Target Amount:
                                <strong id="selectedTabungTarget">RM0.00</strong>
                            </p>
                            <p>
                                Available Balance:
                                <strong id="selectedTabungBalance">RM0.00</strong>
                            </p>
                        </div>

                    @else

                        <div class="empty-message">
                            There are currently no active Tabungs available for donation.
                            Please check again later.
                        </div>

                    @endif

                </div>

                <div class="card">
                    <h2>Select Donation Slots</h2>

                    <p class="slot-description">
                        AmanahFund uses a fixed slot-based donation system.
                        Each slot represents RM10 and will be recorded individually
                        for donation tracking.
                    </p>

                    <div class="slot-price">
                        <span>Price per slot</span>
                        <strong>RM10.00</strong>
                    </div>

                    <label class="quantity-label" for="slotQuantity">
                        Number of donation slots
                    </label>

                    <div class="quantity-control">

                        <button type="button" id="decrease">−</button>

                        <input
                            type="number"
                            id="slotQuantity"
                            name="slot_quantity"
                            value="{{ old('slot_quantity', request('slot_quantity', 1)) }}"
                            min="1"
                            max="1000"
                            step="1"
                            required>

                        <button type="button" id="increase">+</button>

                    </div>

                    @error('slot_quantity')
                        <p class="field-error">{{ $message }}</p>
                    @enderror

                    <p class="hint">
                        You can select multiple RM10 donation slots.
                    </p>

                </div>

            </section>

            <aside>

                <div class="card">

                    <h2>Donation Summary</h2>

                    <div class="summary-row">
                        <span>Organisation</span>
                        <strong>{{ $organization->organization_name }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Selected Tabung</span>
                        <strong id="summaryTabung">Not selected</strong>
                    </div>

                    <div class="summary-row">
                        <span>Price per slot</span>
                        <strong>RM10.00</strong>
                    </div>

                    <div class="summary-row">
                        <span>Number of slots</span>
                        <strong id="summaryQuantity">1</strong>
                    </div>

                    <div class="total">
                        <span>Total Donation</span>
                        <strong id="totalAmount">RM10.00</strong>
                    </div>

                    <button
                        type="submit"
                        class="continue"
                        id="continueButton"
                        {{ $tabungs->isEmpty() ? 'disabled' : '' }}>

                        Continue

                    </button>

                    <p class="note">
                        This is a donation selection preview.
                        Your donation will only be recorded after successful payment.
                    </p>

                </div>

            </aside>

        </div>

    </form>

</main>

<script>
    const quantityInput = document.getElementById('slotQuantity');
    const decreaseButton = document.getElementById('decrease');
    const increaseButton = document.getElementById('increase');
    const summaryQuantity = document.getElementById('summaryQuantity');
    const totalAmount = document.getElementById('totalAmount');

    const tabungSelect = document.getElementById('tabung_id');
    const summaryTabung = document.getElementById('summaryTabung');
    const tabungInfo = document.getElementById('tabungInfo');
    const continueButton = document.getElementById('continueButton');

    function updateSummary() {
        let quantity = parseInt(quantityInput.value, 10);

        if (!Number.isInteger(quantity) || quantity < 1) {
            quantity = 1;
            quantityInput.value = 1;
        }

        if (quantity > 1000) {
            quantity = 1000;
            quantityInput.value = 1000;
        }

        summaryQuantity.textContent = quantity;
        totalAmount.textContent = 'RM' + (quantity * 10).toFixed(2);
    }

    function updateTabungSummary() {
        if (!tabungSelect) {
            return;
        }

        const selectedOption = tabungSelect.options[tabungSelect.selectedIndex];
        const selectedTabungId = tabungSelect.value;

        if (!selectedOption || selectedTabungId === '') {
            summaryTabung.textContent = 'Not selected';
            tabungInfo.hidden = true;
            continueButton.disabled = true;
            return;
        }

        summaryTabung.textContent = selectedOption.dataset.name;

        document.getElementById('selectedTabungName').textContent =
            selectedOption.dataset.name;

        document.getElementById('selectedTabungTarget').textContent =
            'RM' + Number(selectedOption.dataset.target).toFixed(2);

        document.getElementById('selectedTabungBalance').textContent =
            'RM' + Number(selectedOption.dataset.balance).toFixed(2);

        tabungInfo.hidden = false;
        continueButton.disabled = false;
    }

    decreaseButton.addEventListener('click', function () {
        let quantity = parseInt(quantityInput.value, 10) || 1;

        if (quantity > 1) {
            quantityInput.value = quantity - 1;
            updateSummary();
        }
    });

    increaseButton.addEventListener('click', function () {
        let quantity = parseInt(quantityInput.value, 10) || 1;

        if (quantity < 1000) {
            quantityInput.value = quantity + 1;
            updateSummary();
        }
    });

    quantityInput.addEventListener('input', updateSummary);

    if (tabungSelect) {
        tabungSelect.addEventListener('change', updateTabungSummary);
        updateTabungSummary();
    }

    document.getElementById('donationForm').addEventListener('submit', function (event) {
        if (!tabungSelect || !tabungSelect.value) {
            event.preventDefault();
            alert('Please select a Tabung before continuing.');
            return;
        }

        if (!quantityInput.value || Number(quantityInput.value) < 1) {
            event.preventDefault();
            alert('Please select at least one donation slot.');
        }
    });

    updateSummary();
</script>

</body>
</html>
