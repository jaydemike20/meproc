@extends('components.ProcurementLayout')

@section('title', 'Dashboard')

@php
    // Sample data. Replace with values passed from your controller.
    $stats = $stats ?? [
        ['label' => 'PRs to Process', 'value' => 18, 'note' => '5 received today', 'tone' => 'text-primary'],
        ['label' => 'Open RFQs', 'value' => 9, 'note' => '2 closing this week', 'tone' => 'text-info'],
        ['label' => 'Bid Openings', 'value' => 3, 'note' => 'Scheduled this week', 'tone' => 'text-warning'],
        ['label' => 'POs to Issue', 'value' => 7, 'note' => 'Awarded, awaiting PO', 'tone' => 'text-success'],
    ];

    $queue = $queue ?? [
        ['PR-2026-1184', 'City Engineer\'s Office', 'Asphalt & road repair materials', 1850000, 'Public Bidding', 6],
        ['PR-2026-1183', 'City Health Office', 'Medical supplies and equipment', 920500, 'Public Bidding', 4],
        ['PR-2026-1181', 'CSWDO', 'Relief goods (family food packs)', 3200000, 'Public Bidding', 3],
        ['PR-2026-1176', 'City Treasurer\'s Office', 'Desktop computers (12 units)', 780000, 'Small Value', 2],
        ['PR-2026-1172', 'CGSO', 'Office supplies, Q1 2027', 245300, 'Small Value', 1],
    ];

    $modes = $modes ?? [
        ['Public Bidding', 14, 'bg-primary'],
        ['Small Value Procurement', 38, 'bg-info'],
        ['Shopping', 21, 'bg-success'],
        ['Negotiated', 5, 'bg-warning'],
    ];
    $modeTotal = array_sum(array_column($modes, 1));

    $schedule = $schedule ?? [
        ['Dec 16', 'Bid opening', 'ITB-2026-097 · Road repair materials'],
        ['Dec 17', 'RFQ closes', 'RFQ-2026-311 · Office supplies'],
        ['Dec 18', 'Post-qualification', 'ITB-2026-092 · Medical supplies'],
        ['Dec 22', 'Pre-bid conference', 'ITB-2026-101 · Relief goods'],
    ];

    $po = $po ?? [
        ['PO-2026-0461', 'ABC Trading', 'Awarded Dec 12'],
        ['PO-2026-0460', 'Mindanao Office Depot', 'Awarded Dec 11'],
        ['PO-2026-0458', 'Kagay-an Builders', 'Awarded Dec 10'],
    ];

    $ageBadge = fn ($days) => $days >= 5 ? 'badge-error' : ($days >= 3 ? 'badge-warning' : 'badge-ghost');
@endphp

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Procurement Dashboard</h1>
            <p class="text-sm text-base-content/60">{{ now()->format('l, F j, Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="#" class="btn btn-sm btn-outline">Create RFQ</a>
            <a href="#" class="btn btn-sm btn-primary">Open Incoming PRs</a>
        </div>
    </div>

    {{-- Stats --}}
    <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($stats as $s)
            <div class="card bg-base-100 border border-base-300">
                <div class="card-body p-5">
                    <p class="text-sm text-base-content/60">{{ $s['label'] }}</p>
                    <p class="text-3xl font-bold {{ $s['tone'] }}">{{ $s['value'] }}</p>
                    <p class="text-xs text-base-content/60">{{ $s['note'] }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">

        {{-- PR work queue --}}
        <div class="card bg-base-100 border border-base-300 xl:col-span-2">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">PR work queue</h2>
                    <a href="#" class="link link-primary text-sm">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>PR No.</th>
                                <th>Office</th>
                                <th>Purpose</th>
                                <th class="text-right">ABC</th>
                                <th>Mode</th>
                                <th>Waiting</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($queue as [$no, $office, $purpose, $abc, $mode, $days])
                                <tr class="hover:bg-base-200/60">
                                    <td class="font-medium whitespace-nowrap">{{ $no }}</td>
                                    <td class="whitespace-nowrap">{{ $office }}</td>
                                    <td class="max-w-48 truncate">{{ $purpose }}</td>
                                    <td class="text-right whitespace-nowrap">₱ {{ number_format($abc, 2) }}</td>
                                    <td><span class="badge badge-sm badge-outline whitespace-nowrap">{{ $mode }}</span></td>
                                    <td><span class="badge badge-sm {{ $ageBadge($days) }}">{{ $days }}d</span></td>
                                    <td class="text-right"><a href="#" class="btn btn-xs btn-primary">Process</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Modes of procurement --}}
        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-base">Modes of procurement</h2>
                <p class="text-xs text-base-content/60">{{ $modeTotal }} active procurements</p>

                <div class="flex h-3 w-full rounded-full overflow-hidden mt-2">
                    @foreach ($modes as [$name, $count, $color])
                        <div class="{{ $color }}" style="width: {{ $count / $modeTotal * 100 }}%" title="{{ $name }}: {{ $count }}"></div>
                    @endforeach
                </div>

                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($modes as [$name, $count, $color])
                        <li class="flex items-center justify-between">
                            <span class="flex items-center gap-2"><span class="inline-block w-2.5 h-2.5 rounded-full {{ $color }}"></span>{{ $name }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Schedule --}}
        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-base">Upcoming schedule</h2>
                <ul class="divide-y divide-base-300 text-sm">
                    @foreach ($schedule as [$date, $event, $detail])
                        <li class="flex items-start gap-3 py-3">
                            <span class="badge badge-primary badge-outline w-16 shrink-0">{{ $date }}</span>
                            <div>
                                <p class="font-medium">{{ $event }}</p>
                                <p class="text-base-content/60">{{ $detail }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Ready for PO --}}
        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">Ready for purchase order</h2>
                    <a href="#" class="link link-primary text-sm">View all</a>
                </div>
                <ul class="divide-y divide-base-300 text-sm">
                    @foreach ($po as [$no, $supplier, $note])
                        <li class="flex items-center justify-between py-3">
                            <div>
                                <p class="font-medium">{{ $no }}</p>
                                <p class="text-base-content/60">{{ $supplier }} &middot; {{ $note }}</p>
                            </div>
                            <a href="#" class="btn btn-xs btn-outline">Issue PO</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
