@extends('components.AdminLayout')

@section('title', 'Dashboard')

@php
    use Illuminate\Support\Facades\Route;

    // Sample data. Replace with values passed from your controller.
    $stats = $stats ?? [
        ['label' => 'Purchase Requests', 'value' => 248, 'note' => '18 pending review', 'tone' => 'text-primary'],
        ['label' => 'Active Procurements', 'value' => 56, 'note' => '14 in public bidding', 'tone' => 'text-info'],
        ['label' => 'Purchase Orders', 'value' => 163, 'note' => '27 awaiting delivery', 'tone' => 'text-success'],
        ['label' => 'Budget Utilized', 'value' => '68%', 'note' => '₱ 142.6M of ₱ 209.8M', 'tone' => 'text-warning'],
    ];

    $monthly = $monthly ?? [
        'Jan' => 12, 'Feb' => 18, 'Mar' => 25, 'Apr' => 21, 'May' => 30, 'Jun' => 27,
        'Jul' => 33, 'Aug' => 29, 'Sep' => 38, 'Oct' => 35, 'Nov' => 41, 'Dec' => 19,
    ];
    $maxMonthly = max($monthly);

    $pipeline = $pipeline ?? [
        ['Draft', 22, 'bg-base-300'],
        ['For Approval', 18, 'bg-warning'],
        ['For Bidding', 14, 'bg-info'],
        ['Awarded', 41, 'bg-primary'],
        ['Delivered', 109, 'bg-success'],
        ['Cancelled', 6, 'bg-error'],
    ];
    $pipelineTotal = array_sum(array_column($pipeline, 1));

    // Annual Procurement Plan: planned vs procured
    $appPlan = $appPlan ?? ['items' => 412, 'procured' => 287, 'amount' => 209800000, 'obligated' => 142600000];
    $appPct = round($appPlan['procured'] / $appPlan['items'] * 100);

    $roles = $roles ?? [
        ['Administrators', 3],
        ['Procurement Officers', 6],
        ['BAC Members', 7],
        ['BAC Secretariat', 4],
        ['TWG', 9],
        ['End Users', 84],
    ];

    $bac = $bac ?? [
        ['Dec 16', 'Bid opening', 'ITB-2026-097 · Road repair materials'],
        ['Dec 17', 'BAC meeting', 'Evaluation of ITB-2026-092'],
        ['Dec 18', 'Post-qualification', 'ITB-2026-089 · Medical supplies'],
        ['Dec 22', 'Pre-bid conference', 'ITB-2026-101 · Relief goods'],
    ];

    $recent = $recent ?? [
        ['PR-2026-1184', 'City Engineer\'s Office', 'Asphalt & road repair materials', 1850000, 'For Approval'],
        ['PR-2026-1183', 'City Health Office', 'Medical supplies and equipment', 920500, 'For Bidding'],
        ['PR-2026-1181', 'CSWDO', 'Relief goods (family food packs)', 3200000, 'Awarded'],
        ['PR-2026-1179', 'CGSO', 'Office supplies, Q1 2027', 245300, 'Draft'],
        ['PR-2026-1176', 'City Treasurer\'s Office', 'Desktop computers (12 units)', 780000, 'Delivered'],
        ['PR-2026-1172', 'CDRRMO', 'Rescue equipment', 1460000, 'Cancelled'],
    ];

    $lowStock = $lowStock ?? [
        ['Bond paper A4', 24, 100],
        ['Printer toner 12A', 3, 15],
        ['Disinfectant 4L', 8, 40],
        ['Ballpen (box)', 6, 30],
    ];

    $activity = $activity ?? [
        ['Maria Santos', 'approved PR-2026-1184', '10 min ago'],
        ['BAC Secretariat', 'posted ITB-2026-101 on PhilGEPS', '1 hr ago'],
        ['Juan Dela Cruz', 'issued PO-2026-0461', '3 hrs ago'],
        ['Admin', 'added a new user (TWG)', 'Yesterday'],
    ];

    $badge = [
        'Draft' => 'badge-ghost', 'For Approval' => 'badge-warning', 'For Bidding' => 'badge-info',
        'Awarded' => 'badge-primary', 'Delivered' => 'badge-success', 'Cancelled' => 'badge-error',
    ];
@endphp

@section('content')
<div class="space-y-6">

    {{-- Heading --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Dashboard</h1>
            <p class="text-sm text-base-content/60">System overview &middot; {{ now()->format('l, F j, Y') }}</p>
        </div>
        <div class="flex gap-2">
            <select class="select select-sm select-bordered">
                <option>FY 2026</option>
                <option>FY 2025</option>
            </select>
            <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}" class="btn btn-sm btn-outline">Manage Users</a>
            <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : '#' }}" class="btn btn-sm btn-primary">View Reports</a>
        </div>
    </div>

    {{-- Stat cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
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

    {{-- Charts --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">

        <div class="card bg-base-100 border border-base-300 xl:col-span-2">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">Purchase requests per month</h2>
                    <span class="text-xs text-base-content/60">{{ array_sum($monthly) }} total</span>
                </div>
                <div class="flex items-end gap-2 h-52 pt-4">
                    @foreach ($monthly as $m => $v)
                        <div class="flex-1 flex flex-col items-center justify-end h-full gap-1 group">
                            <span class="text-[10px] text-base-content/60 opacity-0 group-hover:opacity-100">{{ $v }}</span>
                            <div class="w-full rounded-t bg-primary/80 group-hover:bg-primary transition-colors"
                                 style="height: {{ round($v / $maxMonthly * 100) }}%"
                                 title="{{ $m }}: {{ $v }}"></div>
                            <span class="text-[10px] text-base-content/60">{{ $m }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-base">Procurement pipeline</h2>

                <div class="flex h-3 w-full rounded-full overflow-hidden mt-2">
                    @foreach ($pipeline as [$name, $count, $color])
                        <div class="{{ $color }}" style="width: {{ $count / $pipelineTotal * 100 }}%" title="{{ $name }}: {{ $count }}"></div>
                    @endforeach
                </div>

                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($pipeline as [$name, $count, $color])
                        <li class="flex items-center justify-between">
                            <span class="flex items-center gap-2"><span class="inline-block w-2.5 h-2.5 rounded-full {{ $color }}"></span>{{ $name }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- APP progress / BAC schedule / Users --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-base">Annual Procurement Plan</h2>
                <div class="flex items-center gap-4">
                    <div class="radial-progress text-primary" style="--value: {{ $appPct }}; --size: 5.5rem;" role="progressbar">{{ $appPct }}%</div>
                    <div class="text-sm">
                        <p><span class="text-base-content/60">Items procured</span> {{ $appPlan['procured'] }} / {{ $appPlan['items'] }}</p>
                        <p><span class="text-base-content/60">Obligated</span> ₱ {{ number_format($appPlan['obligated']) }}</p>
                        <p><span class="text-base-content/60">APP total</span> ₱ {{ number_format($appPlan['amount']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-base">BAC schedule</h2>
                <ul class="divide-y divide-base-300 text-sm">
                    @foreach ($bac as [$date, $event, $detail])
                        <li class="flex items-start gap-3 py-2.5">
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

        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">Users by role</h2>
                    <span class="text-xs text-base-content/60">{{ array_sum(array_column($roles, 1)) }} users</span>
                </div>
                <ul class="divide-y divide-base-300 text-sm">
                    @foreach ($roles as [$role, $count])
                        <li class="flex items-center justify-between py-2">
                            <span>{{ $role }}</span>
                            <span class="badge badge-ghost">{{ $count }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Table + side panels --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">

        <div class="card bg-base-100 border border-base-300 xl:col-span-2">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">Recent purchase requests</h2>
                    <a href="{{ Route::has('admin.pr.index') ? route('admin.pr.index') : '#' }}" class="link link-primary text-sm">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>PR No.</th>
                                <th>Office</th>
                                <th>Purpose</th>
                                <th class="text-right">Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as [$no, $office, $purpose, $amount, $status])
                                <tr class="hover:bg-base-200/60">
                                    <td class="font-medium whitespace-nowrap">{{ $no }}</td>
                                    <td class="whitespace-nowrap">{{ $office }}</td>
                                    <td class="max-w-56 truncate">{{ $purpose }}</td>
                                    <td class="text-right whitespace-nowrap">₱ {{ number_format($amount, 2) }}</td>
                                    <td><span class="badge badge-sm {{ $badge[$status] ?? 'badge-ghost' }}">{{ $status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-4">

            <div class="card bg-base-100 border border-base-300">
                <div class="card-body">
                    <h2 class="card-title text-base">Low stock items</h2>
                    <ul class="space-y-3 mt-1">
                        @foreach ($lowStock as [$item, $qty, $reorder])
                            @php $pct = min(100, round($qty / $reorder * 100)); @endphp
                            <li>
                                <div class="flex justify-between text-sm">
                                    <span>{{ $item }}</span>
                                    <span class="text-base-content/60">{{ $qty }} / {{ $reorder }}</span>
                                </div>
                                <progress class="progress {{ $pct < 25 ? 'progress-error' : 'progress-warning' }} w-full" value="{{ $pct }}" max="100"></progress>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card bg-base-100 border border-base-300">
                <div class="card-body">
                    <h2 class="card-title text-base">Recent activity</h2>
                    <ul class="divide-y divide-base-300 text-sm">
                        @foreach ($activity as [$who, $what, $when])
                            <li class="py-2">
                                <p><span class="font-medium">{{ $who }}</span> {{ $what }}</p>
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