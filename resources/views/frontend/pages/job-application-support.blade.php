@extends('frontend.layouts.master')
@section('meta_title', __('Job Application Support') . ' || ' . $setting->app_name)
@section('meta_description', __('End-to-end support for job applications, from targeting roles to follow-ups'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes jasGlow {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.78; transform: scale(1.04); }
        }

        .jas-pulse {
            animation: jasGlow 5.5s ease-in-out infinite;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-0">
            <div class="jas-pulse absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute left-0 top-1/3 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute bottom-6 right-0 h-72 w-72 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-cyan-300/30 bg-cyan-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-200">
                    Job Application Support
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Apply Smarter, Not Harder
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Get structured guidance on role selection, application strategy, and follow-ups so your profile reaches the right recruiters at the right time.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('subscription.pricing') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-900/35 transition hover:from-cyan-400 hover:to-indigo-500">
                        Choose Subscription Plan
                    </a>
                    <a href="{{ route('linkedin-optimization') }}"
                        class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        LinkedIn Optimization
                    </a>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">What is Job Application Support?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        A guided service that helps candidates identify target jobs, optimize applications, and improve response rates through a repeatable process.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Primary Goal</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Increase shortlist chances by improving role matching, profile presentation, and consistency in daily applications.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Who Should Use It?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Freshers, experienced professionals, career switchers, and candidates who are applying regularly but not getting interview calls.
                    </p>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">What We Support</h2>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Target role and company shortlisting</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Job description analysis and keyword mapping</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Application message and cover note guidance</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Application tracker setup and monitoring</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Referral request strategy and outreach format</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Follow-up templates after application submission</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Application Workflow</h2>
                    <ol class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 1:</span> Define your primary role target and backup options.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 2:</span> Build a weekly role-wise application plan.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 3:</span> Apply with customized profile alignment.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 4:</span> Track responses and optimize based on feedback.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 5:</span> Execute follow-ups and interview preparation handoff.
                        </li>
                    </ol>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-indigo-300/20 bg-gradient-to-r from-indigo-500/10 via-cyan-500/10 to-fuchsia-500/10 p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Expected Outcomes</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Better alignment between profile and job requirements</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Consistent and measurable application execution</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Higher recruiter response and shortlist probability</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Reduced confusion across multiple job platforms</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Who Benefits Most</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Candidates with low interview conversion rates</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Applicants targeting remote or global roles</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Career switchers entering new domains</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Learners needing structured accountability</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Job Application Support FAQ</h2>
                </div>
                <div class="mx-auto mt-8 max-w-4xl space-y-4">
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is this service only for freshers?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">No. It supports both freshers and experienced professionals for role transitions, promotions, and international opportunities.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Will you help with referral outreach?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. You get messaging templates and outreach structure to request referrals professionally.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">How many applications should I submit weekly?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">The ideal volume depends on role and market; we generally build a focused weekly plan with quality over random mass applications.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is this included in subscription plans?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. Availability and monthly limit depend on your selected subscription plan.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
