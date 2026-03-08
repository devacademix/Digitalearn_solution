@extends('frontend.layouts.master')
@section('meta_title', __('Mock Interviews') . ' || ' . $setting->app_name)
@section('meta_description', __('Interview-focused practice environment with simulation rounds and performance scorecard'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        .mi-grid-bg {
            background-image: linear-gradient(rgba(148, 163, 184, 0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            background-position: center;
        }

        @keyframes miBlink {
            0%, 100% { opacity: 0.35; }
            50% { opacity: 1; }
        }

        @keyframes miFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .mi-live-dot {
            animation: miBlink 1.3s ease-in-out infinite;
        }

        .mi-float {
            animation: miFloat 4s ease-in-out infinite;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-20 sm:py-24">
        <div class="absolute inset-0 mi-grid-bg"></div>
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-20 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute right-0 top-1/3 h-72 w-72 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-300/30 bg-blue-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wider text-blue-200">
                        <span class="mi-live-dot h-2 w-2 rounded-full bg-red-400"></span>
                        Interview Simulation Mode
                    </div>
                    <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">
                        Mock Interview Lab
                    </h1>
                    <p class="mt-4 text-base leading-7 text-slate-300 sm:text-lg">
                        Yeh page specially interview prep ke liye design hai. Real interview jaisa flow, timer pressure, structured rounds, aur detailed score feedback ke saath practice karo.
                    </p>

                    <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-400">Session Type</p>
                            <p class="mt-1 text-sm font-semibold text-white">Technical + Behavioral</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-400">Difficulty</p>
                            <p class="mt-1 text-sm font-semibold text-white">Beginner to Advanced</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('subscription.pricing') }}"
                            class="inline-flex items-center rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-900/35 transition hover:from-blue-400 hover:to-cyan-400">
                            Start Mock Interview
                        </a>
                        <a href="{{ route('job-application-support') }}"
                            class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                            Job Application Support
                        </a>
                    </div>
                </div>

                <div class="mi-float rounded-3xl border border-white/15 bg-slate-900/70 p-6 shadow-[0_0_40px_rgba(59,130,246,0.25)] backdrop-blur-xl">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-white">Interview Control Panel</h2>
                        <span class="rounded-md border border-emerald-300/30 bg-emerald-400/10 px-2.5 py-1 text-xs font-semibold text-emerald-200">Live Practice</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-4">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs text-slate-400">Round Timer</p>
                            <p class="mt-1 text-2xl font-bold text-white">45:00</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs text-slate-400">Current Round</p>
                            <p class="mt-1 text-sm font-semibold text-white">Technical Screening</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-center justify-between rounded-lg border border-blue-300/20 bg-blue-500/10 px-4 py-3">
                            <span class="text-sm font-medium text-blue-100">Round 1: HR + Introduction</span>
                            <span class="text-xs text-blue-200">Completed</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border border-cyan-300/20 bg-cyan-500/10 px-4 py-3">
                            <span class="text-sm font-medium text-cyan-100">Round 2: Technical Q&A</span>
                            <span class="text-xs text-cyan-200">In Progress</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm font-medium text-slate-200">Round 3: Problem Solving</span>
                            <span class="text-xs text-slate-400">Pending</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Interview Tracks</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-200">
                        <li>Frontend Engineer</li>
                        <li>Backend Developer</li>
                        <li>Full Stack Developer</li>
                        <li>Data Analyst</li>
                        <li>DevOps Engineer</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Question Format</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-200">
                        <li>Behavioral scenario questions</li>
                        <li>Hands-on coding prompts</li>
                        <li>System design mini cases</li>
                        <li>Project deep-dive questions</li>
                        <li>Communication clarity checks</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Session Output</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-200">
                        <li>Round-wise score report</li>
                        <li>Strength and gap analysis</li>
                        <li>Improvement action checklist</li>
                        <li>Follow-up practice plan</li>
                        <li>Confidence feedback summary</li>
                    </ul>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Performance Scorecard</h2>
                    <div class="mt-6 space-y-5">
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-200">
                                <span>Technical Depth</span><span>82%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 w-[82%] rounded-full bg-gradient-to-r from-blue-500 to-cyan-400"></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-200">
                                <span>Problem Solving</span><span>76%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 w-[76%] rounded-full bg-gradient-to-r from-cyan-500 to-emerald-400"></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-200">
                                <span>Communication</span><span>71%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 w-[71%] rounded-full bg-gradient-to-r from-indigo-500 to-blue-400"></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-200">
                                <span>Confidence Under Pressure</span><span>68%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800">
                                <div class="h-2 w-[68%] rounded-full bg-gradient-to-r from-emerald-500 to-cyan-400"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">Feedback Sheet</h2>
                    <div class="mt-6 space-y-4 text-sm text-slate-200">
                        <div class="rounded-xl border border-emerald-300/20 bg-emerald-500/10 p-4">
                            <p class="font-semibold text-emerald-200">Strength</p>
                            <p class="mt-1">Clear concept explanation and good project ownership.</p>
                        </div>
                        <div class="rounded-xl border border-amber-300/20 bg-amber-500/10 p-4">
                            <p class="font-semibold text-amber-200">Improve</p>
                            <p class="mt-1">Need better edge-case handling in coding round and concise answers in HR questions.</p>
                        </div>
                        <div class="rounded-xl border border-blue-300/20 bg-blue-500/10 p-4">
                            <p class="font-semibold text-blue-200">Action Plan</p>
                            <p class="mt-1">Complete 2 timed DSA sets, practice STAR method answers, and schedule next mock in 5 days.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                <h2 class="text-2xl font-bold text-white">Frequently Asked Questions</h2>
                <div class="mt-6 space-y-4">
                    <details class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Mock interview kitni der ka hota hai?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Usually 30-60 minutes, depending on your selected interview track.</p>
                    </details>
                    <details class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Kya har session ke baad detailed feedback milta hai?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Haan, score + strength + improvement + action plan format me feedback diya jata hai.</p>
                    </details>
                    <details class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Kya role-specific interview ho sakta hai?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Bilkul. You can choose track like frontend, backend, data, cloud, or DevOps.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
