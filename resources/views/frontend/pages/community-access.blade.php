@extends('frontend.layouts.master')
@section('meta_title', __('Community Access') . ' || ' . $setting->app_name)
@section('meta_description', __('Join a focused learning community for peer support, mentorship, and growth'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes caPulse {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }

        .ca-glow {
            animation: caPulse 5.5s ease-in-out infinite;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-0">
            <div class="ca-glow absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute left-0 top-1/3 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute bottom-6 right-0 h-72 w-72 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-cyan-300/30 bg-cyan-400/10 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-200">
                    Community Access
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Learn Better With a Strong Peer Community
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Get connected with learners, mentors, and professionals for doubts, accountability, collaboration, and long-term career growth.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('subscription.pricing') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-900/35 transition hover:from-cyan-400 hover:to-indigo-500">
                        Choose Subscription Plan
                    </a>
                    <a href="{{ route('job-application-support') }}"
                        class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        Job Application Support
                    </a>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">What is Community Access?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Community Access gives you entry to a curated learning network where members share resources, solve doubts, and grow together.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Core Purpose</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        The purpose is to reduce isolation in learning and create an environment of support, consistency, and faster progress.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md">
                    <h3 class="text-lg font-semibold text-white">Who Should Join?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Students, professionals, freshers, job seekers, and career switchers who want real-time guidance and peer learning.
                    </p>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">What You Get in Community Access</h2>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Dedicated peer discussion channels</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Weekly Q&A and doubt support threads</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Learning roadmaps and curated resources</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Project collaboration opportunities</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Mentor announcements and guidance updates</li>
                        <li class="flex items-start gap-3"><span class="pt-0.5 text-cyan-300">&#9679;</span>Interview and job-prep discussion groups</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-lg">
                    <h2 class="text-2xl font-bold text-white">How to Use Community Effectively</h2>
                    <ol class="mt-6 space-y-4 text-sm text-slate-200">
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 1:</span> Introduce yourself with goals, background, and target role.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 2:</span> Join topic-specific channels based on your learning path.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 3:</span> Ask focused questions and share progress updates.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 4:</span> Participate in peer reviews and mentor-led threads.
                        </li>
                        <li class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <span class="font-semibold text-white">Step 5:</span> Build consistency with weekly learning accountability.
                        </li>
                    </ol>
                </div>
            </div>

            <div class="mt-16 rounded-3xl border border-indigo-300/20 bg-gradient-to-r from-indigo-500/10 via-cyan-500/10 to-fuchsia-500/10 p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Benefits of Community Access</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Faster doubt resolution and practical clarity</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Higher motivation through peer accountability</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Exposure to real projects and industry discussions</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-violet-300">&#9679;</span>Networking opportunities with mentors and learners</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Best For</h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-200">
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Learners who struggle with consistency</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Candidates preparing for interviews and jobs</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Developers looking for collaboration and feedback</li>
                            <li class="flex items-start gap-3"><span class="pt-0.5 text-fuchsia-300">&#9679;</span>Anyone seeking long-term peer support in tech</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold text-white sm:text-4xl">Community Access FAQ</h2>
                </div>
                <div class="mx-auto mt-8 max-w-4xl space-y-4">
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is Community Access available in all plans?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">It is available in selected plans based on the feature configuration set by the platform admin.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Can I ask career-related questions in the community?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Yes, the community includes spaces for learning, projects, interview prep, and career guidance.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">Is mentor interaction included?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Mentor interaction depends on your plan tier; higher plans may include direct mentor support channels.</p>
                    </details>
                    <details class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <summary class="cursor-pointer list-none text-base font-semibold text-white">How do I join the community after subscription?</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">After successful subscription, you receive access instructions and can join through your student dashboard or onboarding message.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
