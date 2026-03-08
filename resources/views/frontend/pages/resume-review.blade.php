@extends('frontend.layouts.master')
@section('meta_title', __('Resume Review') . ' || ' . $setting->app_name)
@section('meta_description', __('Professional resume review service with ATS optimization and role-specific feedback'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes pulseGlow {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.75; transform: scale(1.04); }
        }

        .rr-glow {
            animation: pulseGlow 5s ease-in-out infinite;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-0">
            <div class="rr-glow absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute bottom-10 left-8 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute right-4 top-1/3 h-64 w-64 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-cyan-300/30 bg-cyan-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-200">
                    Resume Review
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Build a Resume That Gets Interviews
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Get role-specific feedback, ATS optimization, and recruiter-style review to improve clarity, impact, and shortlisting chances.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('subscription.pricing') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-900/35 transition hover:from-cyan-400 hover:to-indigo-500">
                        Choose a Plan
                    </a>
                    <a href="{{ route('training-sessions') }}"
                        class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        View Training Sessions
                    </a>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">What is Resume Review?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        A structured assessment of your resume by mentors or career experts focusing on format, content quality, measurable achievements, and role alignment.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Why it matters</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Most candidates lose opportunities due to weak presentation. A review helps you showcase the right skills and outcomes in a recruiter-friendly way.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Outcome</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        You get an improved, ATS-ready resume with actionable edits that increase interview conversion across internships, jobs, and career switches.
                    </p>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">What We Review</h2>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>ATS keyword matching for target roles</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Headline, summary, and profile positioning</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Project descriptions with impact metrics</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Skill mapping based on job descriptions</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Experience bullets using action + result structure</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Layout, readability, and recruiter scan flow</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">How Resume Review Works</h2>
                    <ol class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 1:</span> Submit your existing resume and target role details.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 2:</span> Mentor performs ATS and recruiter-level quality checks.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 3:</span> Receive detailed feedback with prioritized edits.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 4:</span> Apply revisions and get final polished version.
                        </li>
                    </ol>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-indigo-300/20 bg-gradient-to-r from-indigo-500/10 via-cyan-500/10 to-fuchsia-500/10 p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-bold text-white">What You Receive</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Line-by-line improvement recommendations</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Role-specific keyword and skills suggestions</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Template and section-structure optimization</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Final edit checklist before applying to jobs</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Best For</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Freshers creating their first strong resume</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Professionals moving to higher roles</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Career switchers entering tech domains</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Candidates preparing for campus or lateral interviews</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Resume Review FAQ</h2>
                </div>
                <div class="mx-auto mt-8 max-w-4xl space-y-4">
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">How many reviews are included per plan?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Your plan defines monthly review capacity. Starter includes fewer reviews, while higher tiers support more frequent revisions.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Do you provide ATS optimization?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes, we optimize keyword relevance, section order, and formatting to improve ATS readability.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Can I request edits for different job roles?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. We can tailor your resume for specific roles such as frontend developer, data analyst, cloud engineer, or DevOps engineer.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Will this help with interview shortlisting?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">A strong resume significantly improves shortlisting probability by highlighting outcomes, relevant skills, and role alignment.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
