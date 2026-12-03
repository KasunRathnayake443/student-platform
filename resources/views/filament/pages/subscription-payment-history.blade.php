@php
    $methodLabels = \App\Models\SubscriptionPayment::paymentMethodOptions();
@endphp

<div class="sp-history">
    <div class="sp-history-meta">
        <div><span class="sp-label">Student:</span> {{ $student->user?->name ?? '—' }}</div>
        <div><span class="sp-label">Email:</span> {{ $student->user?->email ?? '—' }}</div>
        <div><span class="sp-label">Admission No:</span> {{ $student->admission_no ?: '—' }}</div>
    </div>

    @if($payments->isEmpty())
        <p class="sp-empty">No subscription payments recorded for this student yet.</p>
    @else
        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>Subscription Month</th>
                        <th>Payment Date &amp; Time</th>
                        <th>Amount</th>
                        <th>Reference Number</th>
                        <th>Payment Method</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->subscription_month?->format('F Y') ?? '—' }}</td>
                            <td>{{ $payment->paid_at?->format('M j, Y g:i A') ?? '—' }}</td>
                            <td>LKR {{ number_format((float) $payment->amount, 2) }}</td>
                            <td class="sp-ref">{{ $payment->reference_number }}</td>
                            <td>
                                <span class="sp-badge sp-badge-{{ $payment->payment_method }}">
                                    {{ $methodLabels[$payment->payment_method] ?? $payment->payment_method }}
                                </span>
                            </td>
                            <td>{{ $payment->recorder?->name ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<style>
    .sp-history { display: flex; flex-direction: column; gap: 1rem; }
    .sp-history-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.5rem 1rem; font-size: 0.875rem; color: #374151; }
    .dark .sp-history-meta { color: #d4d4d8; }
    .sp-label { font-weight: 600; color: #52525b; }
    .dark .sp-label { color: #a1a1aa; }
    .sp-empty { margin: 0; font-size: 0.875rem; color: #71717a; }
    .sp-table-wrap { overflow-x: auto; border: 1px solid #e4e4e7; border-radius: 0.75rem; }
    .dark .sp-table-wrap { border-color: #3f3f46; }
    .sp-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
    .sp-table th, .sp-table td { padding: 0.75rem; text-align: left; vertical-align: top; border-bottom: 1px solid #e4e4e7; }
    .dark .sp-table th, .dark .sp-table td { border-bottom-color: #3f3f46; }
    .sp-table th { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; color: #52525b; background: #fafafa; white-space: nowrap; }
    .dark .sp-table th { color: #d4d4d8; background: #27272a; }
    .sp-table tbody tr:last-child td { border-bottom: 0; }
    .sp-ref { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.8125rem; }
    .sp-badge { display: inline-flex; align-items: center; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; background: #e4e4e7; color: #27272a; }
    .sp-badge-card { background: #dbeafe; color: #1d4ed8; }
    .sp-badge-ezcash { background: #fef3c7; color: #92400e; }
    .sp-badge-mcash { background: #dcfce7; color: #166534; }
    .sp-badge-bank_transfer { background: #e4e4e7; color: #3f3f46; }
    .dark .sp-badge { background: #3f3f46; color: #f4f4f5; }
    .dark .sp-badge-card { background: rgba(59,130,246,.2); color: #93c5fd; }
    .dark .sp-badge-ezcash { background: rgba(245,158,11,.2); color: #fcd34d; }
    .dark .sp-badge-mcash { background: rgba(34,197,94,.2); color: #86efac; }
    .dark .sp-badge-bank_transfer { background: rgba(161,161,170,.2); color: #d4d4d8; }
</style>
