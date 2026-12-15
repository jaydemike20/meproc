@extends('components.Layout')

@section('title', 'Login - mEPROC')

@section('content')
    @php
        $steps = [
            ['title' => 'Register', 'desc' => 'Create your supplier account and submit your business and eligibility documents for validation.'],
            ['title' => 'Browse Opportunities', 'desc' => 'View open invitations to bid, requests for quotation, and procurement notices from the City.'],
            ['title' => 'Submit Your Bid', 'desc' => 'Upload your quotations and requirements online before the posted deadline.'],
            ['title' => 'Track the Award', 'desc' => 'Follow evaluation results, notices of award, and purchase orders from one dashboard.'],
        ];

        $features = [
            ['title' => 'Transparent', 'desc' => 'Procurement notices, results, and awards are posted publicly for everyone to see.'],
            ['title' => 'Fair and Open', 'desc' => 'Every qualified supplier gets equal access to the same opportunities and information.'],
            ['title' => 'Paperless', 'desc' => 'Submit requirements and receive updates online, with less travel and less paperwork.'],
            ['title' => 'Traceable', 'desc' => 'Each transaction leaves a clear record from posting to award for audit and accountability.'],
        ];

        $requirements = [
            'Business registration (DTI / SEC / CDA)',
            'Valid Mayor\'s / Business Permit',
            'BIR Certificate of Registration and tax clearance',
            'PhilGEPS registration (Platinum membership, where required)',
            'Latest audited financial statements or income tax return',
            'Other documents stated in the specific bid notice',
        ];

        // Replace with real data from your controller / model.
        $opportunities = [
            ['ref' => 'ITB-0000-00', 'title' => 'Sample: Supply and Delivery of Office Supplies', 'mode' => 'Public Bidding', 'deadline' => 'To be announced'],
            ['ref' => 'RFQ-0000-00', 'title' => 'Sample: Procurement of Janitorial Services', 'mode' => 'Small Value Procurement', 'deadline' => 'To be announced'],
            ['ref' => 'RFQ-0000-01', 'title' => 'Sample: Repair and Maintenance of Government Vehicles', 'mode' => 'Small Value Procurement', 'deadline' => 'To be announced'],
        ];
    @endphp

<main id="top">
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-900 via-blue-800 to-sky-700 text-white">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-96 w-96 rounded-full bg-white/5"></div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 md:grid-cols-2 md:py-24">
            <div>
                <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    City General Services Office
                </p>
                <h1 class="text-4xl font-extrabold leading-tight md:text-5xl">
                    Open, fair, and paperless procurement for Cagayan de Oro.
                </h1>
                <p class="mt-5 max-w-xl text-lg text-blue-100">
                    The official eProcurement portal of the City General Services Office. Find bid opportunities, submit your requirements online, and follow every award, all in one place.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#opportunities" class="rounded-lg bg-white px-6 py-3 text-sm font-bold text-blue-900 shadow hover:bg-blue-50">View Opportunities</a>
                    <a href="#" class="rounded-lg border border-white/40 px-6 py-3 text-sm font-bold text-white hover:bg-white/10">Register as Supplier</a>
                </div>
            </div>

            {{-- Quick search card --}}
            <div class="rounded-2xl bg-white p-6 text-slate-800 shadow-xl">
                <h2 class="text-lg font-bold">Search procurement notices</h2>
                <p class="mt-1 text-sm text-slate-500">Look up an invitation to bid or quotation by title or reference number.</p>
                <form action="#" method="GET" class="mt-5 space-y-4">
                    <div>
                        <label for="q" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Keyword or reference no.</label>
                        <input id="q" name="q" type="text" placeholder="e.g. office supplies"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    </div>
                    <div>
                        <label for="mode" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Procurement mode</label>
                        <select id="mode" name="mode"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="">All modes</option>
                            <option>Public Bidding</option>
                            <option>Small Value Procurement</option>
                            <option>Negotiated Procurement</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-blue-800 px-4 py-3 text-sm font-bold text-white hover:bg-blue-900">Search</button>
                </form>
            </div>
        </div>
    </section>

    {{-- Why --}}
    <section class="bg-slate-50 py-16">
        <div class="mx-auto max-w-6xl px-4">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-slate-900">Built for accountability</h2>
                <p class="mt-3 text-slate-600">Aligned with the New Government Procurement Act (RA 12009), the system keeps every step visible and on record.</p>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($features as $feature)
                    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 text-blue-800">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="font-bold text-slate-900">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section id="how-it-works" class="py-16">
        <div class="mx-auto max-w-6xl px-4">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-slate-900">How it works</h2>
                <p class="mt-3 text-slate-600">Four simple steps from registration to award.</p>
            </div>
            <ol class="mt-10 grid gap-6 md:grid-cols-4">
                @foreach ($steps as $i => $step)
                    <li class="relative rounded-xl border border-slate-200 p-6">
                        <span class="absolute -top-4 left-6 flex h-8 w-8 items-center justify-center rounded-full bg-blue-800 text-sm font-bold text-white">{{ $i + 1 }}</span>
                        <h3 class="mt-2 font-bold text-slate-900">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $step['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Opportunities --}}
    <section id="opportunities" class="bg-slate-50 py-16">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900">Latest opportunities</h2>
                    <p class="mt-2 text-slate-600">Recently posted invitations and requests for quotation.</p>
                </div>
                <a href="#" class="text-sm font-semibold text-blue-800 hover:underline">View all notices &rarr;</a>
            </div>

            <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Reference</th>
                                <th class="px-5 py-3">Title</th>
                                <th class="px-5 py-3">Mode</th>
                                <th class="px-5 py-3">Deadline</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($opportunities as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-500">{{ $item['ref'] }}</td>
                                    <td class="px-5 py-4 font-medium text-slate-900">{{ $item['title'] }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ $item['mode'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item['deadline'] }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="#" class="font-semibold text-blue-800 hover:underline">Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-slate-500">No open opportunities right now. Please check back soon.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- For suppliers --}}
    <section id="suppliers" class="py-16">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 md:grid-cols-2">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">For suppliers</h2>
                <p class="mt-3 text-slate-600">
                    Local businesses, contractors, and service providers are welcome. Prepare these documents to get validated and start bidding.
                </p>
                <a href="#" class="mt-6 inline-block rounded-lg bg-blue-800 px-6 py-3 text-sm font-bold text-white hover:bg-blue-900">Start registration</a>
                <p class="mt-3 text-xs text-slate-500">Exact requirements vary per notice. Always check the bid documents.</p>
            </div>
            <ul class="space-y-3">
                @foreach ($requirements as $req)
                    <li class="flex items-start gap-3 rounded-lg border border-slate-200 bg-white p-4">
                        <svg class="mt-0.5 h-5 w-5 flex-none text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm text-slate-700">{{ $req }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Call to action --}}
    <section class="bg-blue-900 py-14 text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-6 px-4">
            <div>
                <h2 class="text-2xl font-bold">Ready to do business with the City?</h2>
                <p class="mt-1 text-blue-200">Create your supplier account today and never miss an opportunity.</p>
            </div>
            <div class="flex gap-3">
                <a href="#" class="rounded-lg bg-white px-6 py-3 text-sm font-bold text-blue-900 hover:bg-blue-50">Register</a>
                <a href="#" class="rounded-lg border border-white/40 px-6 py-3 text-sm font-bold hover:bg-white/10">Log in</a>
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-16">
        <div class="mx-auto max-w-6xl px-4">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-slate-900">Need help?</h2>
                <p class="mt-3 text-slate-600">Reach the City General Services Office for questions about registration, notices, or submissions.</p>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <div class="rounded-xl border border-slate-200 p-6 text-center">
                    <h3 class="font-bold text-slate-900">Office</h3>
                    <p class="mt-2 text-sm text-slate-600">City General Services Office<br>Cagayan de Oro City, Misamis Oriental<br>Ground Floor, Annex Building, City Hall, Cagayan de Oro City</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-6 text-center">
                    <h3 class="font-bold text-slate-900">Email</h3>
                    <p class="mt-2 text-sm text-slate-600">cgsd@cagayandeoro.gov.ph</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-6 text-center">
                    <h3 class="font-bold text-slate-900">Office hours</h3>
                    <p class="mt-2 text-sm text-slate-600">Monday to Friday<br>8:00AM - 5:00PM</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection