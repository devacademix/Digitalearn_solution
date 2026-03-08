@extends('frontend.layouts.master')
@section('meta_title', __('Priority Support') . ' || ' . $setting->app_name)
@section('meta_description', __('Fast-track support with SLA-driven response and escalation management'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes psPulse {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.85; transform: scale(1.04); }
        }

        .ps-glow {
            animation: psPulse 5.2s ease-in-out infinite;
        }

        .ps-grid {
            background-image: linear-gradient(rgba(148, 163, 184, 0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
            background-size: 26px 26px;
            background-position: center;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="absolute inset-0 ps-grid"></div>
        <div class="pointer-events-none absolute inset-0">
            <div class="ps-glow absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-red-500/20 blur-3xl"></div>
            <div class="absolute left-0 top-1/3 h-72 w-72 rounded-full bg-amber-500/15 blur-3xl"></div>
            <div class="absolute bottom-8 right-0 h-72 w-72 rounded-full bg-orange-500/15 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-red-300/30 bg-red-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-red-200">
                    <span class="h-2 w-2 rounded-full bg-red-400"></span>
                    Priority Support
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Get Fast Response When It Matters Most
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Priority Support gives your requests faster handling, SLA-based response timelines, and structured escalation for critical issues.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('subscription.pricing') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-red-500 to-orange-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-red-900/35 transition hover:from-red-400 hover:to-orange-400">
                        Activate Priority Support
                    </a>
                    <a href="{{ route('personalized-career-mentor') }}"
                        class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        Personalized Career Mentor
                    </a>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Avg First Response</p>
                    <p class="mt-2 text-2xl font-bold text-white">&lt; 2 hrs</p>
                    <p class="mt-2 text-sm text-slate-300">For priority ticket queue</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Escalation Window</p>
                    <p class="mt-2 text-2xl font-bold text-white">Same Day</p>
                    <p class="mt-2 text-sm text-slate-300">Critical blockers handled quickly</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Channel Access</p>
                    <p class="mt-2 text-2xl font-bold text-white">Dedicated</p>
                    <p class="mt-2 text-sm text-slate-300">Priority support desk availability</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Issue Tracking</p>
                    <p class="mt-2 text-2xl font-bold text-white">Transparent</p>
                    <p class="mt-2 text-sm text-slate-300">Status timeline + follow-up logs</p>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">What Priority Support Includes</h2>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-red-300">&#9679;</span>Faster first-response SLA for raised issues</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-red-300">&#9679;</span>High-priority ticket routing to support team</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-red-300">&#9679;</span>Escalation path for urgent blockers</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-red-300">&#9679;</span>Regular ticket updates until closure</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-red-300">&#9679;</span>Structured troubleshooting and resolution notes</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-red-300">&#9679;</span>Priority assistance during key deadlines</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Issue Handling Workflow</h2>
                    <ol class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 1:</span> Raise priority ticket with issue context and urgency level.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 2:</span> Ticket is auto-tagged and moved to fast-track queue.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 3:</span> Support team provides first response and action plan.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 4:</span> Escalation applied for unresolved critical cases.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 5:</span> Final resolution with closure notes and next guidance.
                        </li>
                    </ol>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-red-300/20 bg-gradient-to-r from-red-500/10 via-orange-500/10 to-amber-500/10 p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Best Use Cases</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-orange-300">&#9679;</span>Deadline-sensitive submissions and assessments</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-orange-300">&#9679;</span>Critical access or account-related blockers</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-orange-300">&#9679;</span>High-impact learning interruptions</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-orange-300">&#9679;</span>Mentor sessions requiring immediate support</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Value Delivered</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Reduced downtime and faster issue resolution</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Higher confidence during critical activities</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Clear and accountable support communication</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-amber-300">&#9679;</span>Better continuity in your learning and career execution</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Priority Support FAQ</h2>
                </div>
                <div class="mx-auto mt-8 max-w-4xl space-y-4">
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">What qualifies as a priority issue?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Issues that block progress, deadlines, access, or critical workflow continuity are treated as priority.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Do all plans include Priority Support?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Priority Support is enabled based on your subscription plan and feature availability.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Can my issue be escalated if unresolved?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes. Unresolved critical tickets follow an escalation path until closure.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">How do I access this support channel?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">After activating a qualifying plan, priority channel details appear in your account support section.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
