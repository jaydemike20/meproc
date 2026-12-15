@extends('components.EnduserLayout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@php
    // Sample data. Replace with values passed from your controller.
    $stats = $stats ?? [
        ['label' => 'My Purchase Requests', 'value' => 24, 'note' => 'This fiscal year', 'tone' => 'text-primary'],
        ['label' => 'Pending Approval', 'value' => 3, 'note' => 'Waiting on approvers', 'tone' => 'text-warning'],
        ['label' => 'In Procurement', 'value' => 5, 'note' => 'Bidding / canvassing', 'tone' => 'text-info'],
        ['label' => 'For Receiving', 'value' => 2, 'note' => 'Deliveries to inspect', 'tone' => 'text-success'],
    ];

    $steps = ['Submitted', 'Approved', 'Procurement', 'PO Issued', 'Delivered'];

    $myPrs = $myPrs ?? [
        ['PR-2026-1184', 'Asphalt & road repair materials', 1850000, 'Submitted', 0],
        ['PR-2026-1179', 'Office supplies, Q1 2027', 245300, 'Approved', 1],
        ['PR-2026-1168', 'Desktop computers (12 units)', 780000, 'Procurement', 2],
        ['PR-2026-1150', 'Aircon units (4)', 312000, 'PO Issued', 3],
        ['PR-2026-1122', 'Janitorial supplies', 96400, 'Delivered', 4],
    ];

    $ppmp = $ppmp ?? ['allocated' => 2500000, 'used' => 1640000];
    $ppmpPct = round($ppmp['used'] / $ppmp['allocated'] * 100);

    $deliveries = $deliveries ?? [
        ['PO-2026-0455', 'Aircon units (4)', 'Dec 16'],
        ['PO-2026-0449', 'Printer toner cartridges', 'Dec 18'],
    ];

    $notices = $notices ?? [
        ['PR-2026-1179 was approved by the Budget Office.', '2 hours ago'],
        ['PR-2026-1168 moved to canvassing.', 'Yesterday'],
        ['Deadline: submit 2027 PPMP by January 15.', '3 days ago'],
    ];

    $badge = [
        'Submitted' => 'badge-warning', 'Approved' => 'badge-info', 'Procurement' => 'badge-info',
        'PO Issued' => 'badge-primary', 'Delivered' => 'badge-success',
    ];
@endphp

@section('content')
<div class="space-y-6">

    {{-- Welcome --}}
    <div class="card bg-primary text-primary-content">
        <div class="card-body sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold">Welcome back, {{ auth()->user()->name ?? 'End User' }}</h1>
                <p class="text-sm opacity-80">{{ now()->format('l, F j, Y') }} &middot; Track your requests and receive deliveries.</p>
            </div>
            <a href="{{ \Illuminate\Support\Facades\Route::has('user.pr.create') ? route('user.pr.create') : '#' }}" class="btn btn-secondary">+ Create Purchase Request</a>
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

        {{-- My PRs with step tracker --}}
        <div class="card bg-base-100 border border-base-300 xl:col-span-2">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">My recent purchase requests</h2>
                    <a href="#" class="link link-primary text-sm">View all</a>
                </div>

                <div class="divide-y divide-base-300">
                    @foreach ($myPrs as [$no, $purpose, $amount, $status, $stage])
                        <div class="py-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-medium">{{ $no }} <span class="badge badge-sm {{ $badge[$status] ?? 'badge-ghost' }} ml-1">{{ $status }}</span></p>
                                    <p class="text-sm text-base-content/60">{{ $purpose }}</p>
                                </div>
                                <p class="text-sm font-medium">₱ {{ number_format($amount, 2) }}</p>
                            </div>

                            <ul class="steps steps-horizontal w-full mt-3 text-xs">
                                @foreach ($steps as $i => $step)
                                    <li class="step {{ $i <= $stage ? 'step-primary' : '' }}">{{ $step }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="space-y-4">

            {{-- PPMP budget --}}
            <div class="card bg-base-100 border border-base-300">
                <div class="card-body">
                    <h2 class="card-title text-base">PPMP budget</h2>
                    <div class="flex items-center gap-4">
                        <div class="radial-progress text-primary" style="--value: {{ $ppmpPct }}; --size: 5.5rem;" role="progressbar">{{ $ppmpPct }}%</div>
                        <div class="text-sm">
                            <p><span class="text-base-content/60">Used</span> ₱ {{ number_format($ppmp['used']) }}</p>
                            <p><span class="text-base-content/60">Allocated</span> ₱ {{ number_format($ppmp['allocated']) }}</p>
                            <p class="font-medium mt-1">₱ {{ number_format($ppmp['allocated'] - $ppmp['used']) }} remaining</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deliveries --}}
            <div class="card bg-base-100 border border-base-300">
                <div class="card-body">
                    <h2 class="card-title text-base">Expected deliveries</h2>
                    <ul class="divide-y divide-base-300 text-sm">
                        @foreach ($deliveries as [$po, $item, $date])
                            <li class="flex items-center justify-between py-2">
                                <span><span class="font-medium">{{ $po }}</span><br><span class="text-base-content/60">{{ $item }}</span></span>
                                <span class="badge badge-outline badge-sm">{{ $date }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Notices --}}
            <div class="card bg-base-100 border border-base-300">
                <div class="card-body">
                    <h2 class="card-title text-base">Updates</h2>
                    <ul class="space-y-3 text-sm">
                        @foreach ($notices as [$text, $when])
                            <li>
                                <p>{{ $text }}</p>
                                <p class="text-xs text-base-content/60">{{ $when }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
