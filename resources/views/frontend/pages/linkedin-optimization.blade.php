@extends('frontend.layouts.master')
@section('meta_title', __('LinkedIn Optimization') . ' || ' . $setting->app_name)
@section('meta_description', __('Optimize your LinkedIn profile for visibility, credibility, and job opportunities'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes liPulse {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }

        .li-glow {
            animation: liPulse 5s ease-in-out infinite;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-0">
            <div class="li-glow absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute left-0 top-1/3 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute bottom-8 right-0 h-72 w-72 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-cyan-300/30 bg-cyan-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-200">
                    LinkedIn Optimization
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Turn Your LinkedIn Profile Into an Opportunity Magnet
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Improve profile visibility, strengthen personal branding, and attract recruiters with a fully optimized LinkedIn presence.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('subscription.pricing') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-900/35 transition hover:from-cyan-400 hover:to-indigo-500">
                        Choose Subscription Plan
                    </a>
                    <a href="{{ route('resume-review') }}"
                        class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        Resume Review Service
                    </a>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">What is LinkedIn Optimization?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        It is a strategic enhancement of your LinkedIn profile to make it searchable, professional, and aligned with your target career goals.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Main Purpose</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        The goal is to increase profile impressions, improve recruiter trust, and convert profile visits into interview calls or business leads.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Who Should Use It?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Students, freshers, experienced professionals, freelancers, founders, and career switchers who want stronger digital professional identity.
                    </p>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">What We Optimize</h2>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Keyword-rich headline aligned with target roles</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>About section with clear value proposition</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Experience entries with impact-focused bullets</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Skills, endorsements, and featured section setup</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Project links, certificates, and portfolio positioning</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Banner, profile image guidance, and profile URL cleanup</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Optimization Workflow</h2>
                    <ol class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 1:</span> Analyze your current profile and target job market.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 2:</span> Redraft headline, summary, and role-based keywords.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 3:</span> Improve sections for credibility and recruiter readability.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 4:</span> Share final profile checklist and growth action plan.
                        </li>
                    </ol>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-indigo-300/20 bg-gradient-to-r from-indigo-500/10 via-cyan-500/10 to-fuchsia-500/10 p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Benefits You Get</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Higher search ranking in LinkedIn recruiter filters</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Clear and credible professional narrative</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Better response rate from hiring managers</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Improved networking and collaboration opportunities</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Best For</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Job seekers targeting high-growth technology roles</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Professionals seeking role transition or promotion</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Freelancers and consultants building authority</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Students preparing for internships and placements</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">LinkedIn Optimization FAQ</h2>
                </div>
                <div class="mx-auto mt-8 max-w-4xl space-y-4">
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is this only for job seekers?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">No. It also helps freelancers, founders, and professionals who want stronger visibility and better professional positioning.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Will you provide keyword strategy?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. We align profile keywords with the roles and industries you are targeting.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">How often should I update my profile?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Ideally every 2-4 weeks, or whenever you complete a project, certification, role change, or measurable achievement.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is LinkedIn Optimization included in subscription plans?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. It is available as a plan feature and scope depends on your selected subscription tier.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
