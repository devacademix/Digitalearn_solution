@extends('frontend.layouts.master')
@section('meta_title', __('Personalized Career Mentor') . ' || ' . $setting->app_name)
@section('meta_description', __('Get a personalized career strategy with one-on-one mentor guidance'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes pcmPulse {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.78; transform: scale(1.04); }
        }

        .pcm-glow {
            animation: pcmPulse 5.8s ease-in-out infinite;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-0">
            <div class="pcm-glow absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute left-0 top-1/3 h-72 w-72 rounded-full bg-sky-500/20 blur-3xl"></div>
            <div class="absolute bottom-8 right-0 h-72 w-72 rounded-full bg-amber-500/15 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-emerald-300/30 bg-emerald-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-200">
                    Personalized Career Mentor
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Build Your Career With a Dedicated Mentor
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Role-specific strategy, regular one-on-one mentoring, and a personalized execution plan to move from confusion to clear career outcomes.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('subscription.pricing') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-emerald-500 to-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-900/35 transition hover:from-emerald-400 hover:to-sky-500">
                        Choose Subscription Plan
                    </a>
                    <a href="{{ route('mock-interviews') }}"
                        class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        Mock Interviews
                    </a>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">What is Personalized Career Mentoring?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        A one-on-one guided mentorship model where your mentor helps you with role clarity, roadmap planning, portfolio focus, and interview readiness.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Primary Focus</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Personalized decision-making for your career path, based on your current skills, experience level, and target industry opportunities.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Who Needs This?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Learners who feel stuck, professionals planning growth, and candidates preparing for transitions into higher-impact roles.
                    </p>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Mentor Support Includes</h2>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-emerald-300">&#9679;</span>Career path clarity and role selection</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-emerald-300">&#9679;</span>Personalized weekly learning roadmap</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-emerald-300">&#9679;</span>Project and portfolio direction</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-emerald-300">&#9679;</span>Resume, LinkedIn, and profile positioning advice</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-emerald-300">&#9679;</span>Interview and communication coaching</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-emerald-300">&#9679;</span>Accountability and milestone tracking</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Personalized Mentoring Flow</h2>
                    <ol class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 1:</span> Baseline assessment of current profile and career goals.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 2:</span> Define target role, timeline, and measurable milestones.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 3:</span> Weekly mentor reviews with strategy adjustments.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 4:</span> Execution support for projects, applications, and interviews.
                        </li>
                    </ol>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur-xl">
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-white">Mentor Dashboard Snapshot</h2>
                    <span class="rounded-lg border border-sky-300/30 bg-sky-400/10 px-3 py-1 text-xs font-semibold text-sky-200">Personalized Plan</span>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-5">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Current Focus</p>
                        <p class="mt-2 text-base font-semibold text-white">Backend Developer Track</p>
                        <p class="mt-2 text-sm text-slate-300">Node.js, API design, and scalable system fundamentals.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-5">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Weekly Milestone</p>
                        <p class="mt-2 text-base font-semibold text-white">Build 2 Project Modules</p>
                        <p class="mt-2 text-sm text-slate-300">Authentication flow and payment integration with review.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-5">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Mentor Feedback</p>
                        <p class="mt-2 text-base font-semibold text-white">High Progress</p>
                        <p class="mt-2 text-sm text-slate-300">Improve documentation and explain architecture clearly.</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-emerald-300/20 bg-gradient-to-r from-emerald-500/10 via-sky-500/10 to-amber-500/10 p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Benefits You Get</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-sky-300">&#9679;</span>Clear career direction and faster decision making</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-sky-300">&#9679;</span>Reduced confusion from random learning content</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-sky-300">&#9679;</span>High accountability with practical execution support</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-sky-300">&#9679;</span>Better preparedness for interviews and role transitions</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Best For</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Freshers building first career roadmap</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Professionals targeting promotions or switches</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Candidates returning after career break</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Learners seeking strategic 1:1 guidance</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Personalized Career Mentor FAQ</h2>
                </div>
                <div class="mx-auto mt-8 max-w-4xl space-y-4">
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">How often can I connect with my mentor?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Session frequency depends on your subscription tier and mentoring package settings.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Will the roadmap be customized to my background?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. Mentor planning is tailored to your skills, goals, available time, and target role.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Can mentor help with interview strategy too?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. Mentoring includes interview planning, response structure, and confidence improvements.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is this included in subscription plans?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. Feature access depends on the plan where Personalized Career Mentor is enabled.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
