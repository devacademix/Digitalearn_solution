@extends('frontend.layouts.master')
@section('meta_title', __('Training Sessions Plans') . ' || ' . $setting->app_name)
@section('meta_description', __('Flexible learning plans for every stage of your career'))

@push('custom_meta')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@push('styles')
    <style>
        @keyframes floatingCard {
            0%,
            100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .ts-float {
            animation: floatingCard 6s ease-in-out infinite;
        }

        .ts-float-delay {
            animation-delay: 1s;
        }

        .ts-float-delay-2 {
            animation-delay: 2s;
        }
    </style>
@endpush

@section('contents')
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-32 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute right-0 top-1/3 h-72 w-72 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-balance text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Training Sessions Plans
                </h1>
                <p class="mt-4 text-pretty text-base text-slate-300 sm:text-lg">
                    Flexible learning plans for every stage of your career
                </p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-7 md:grid-cols-2 xl:grid-cols-3">
                <div
                    class="ts-float group relative rounded-3xl bg-gradient-to-br from-cyan-400/70 via-indigo-500/40 to-fuchsia-500/60 p-[1px] shadow-[0_0_45px_rgba(34,211,238,0.18)] transition duration-500 hover:scale-[1.02]">
                    <div
                        class="h-full rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-xl transition duration-500 group-hover:bg-white/[0.08]">
                        <div class="mb-6 flex justify-center">
                            <div
                                class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400/25 to-indigo-400/25 shadow-[0_10px_30px_rgba(56,189,248,0.35)]">
                                <span class="absolute inset-0 rounded-2xl ring-1 ring-cyan-300/40"></span>
                                <svg viewBox="0 0 24 24" class="h-8 w-8 text-cyan-200" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path d="M3 7l9-4 9 4-9 4-9-4z"></path>
                                    <path d="M3 7v10l9 4 9-4V7"></path>
                                    <path d="M12 11v10"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-center text-2xl font-semibold text-white">Starter</h3>
                        <ul class="mt-6 space-y-3 text-sm text-slate-200">
                            <li class="flex items-center gap-3"><span class="text-cyan-300">&#9679;</span>2 Training Sessions per month</li>
                            <li class="flex items-center gap-3"><span class="text-cyan-300">&#9679;</span>Community Access</li>
                            <li class="flex items-center gap-3"><span class="text-cyan-300">&#9679;</span>Email Support</li>
                        </ul>
                        <a href="{{ route('subscription.pricing') }}"
                            class="mt-8 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-900/30 transition duration-300 hover:from-cyan-400 hover:to-blue-500">
                            Start Learning
                        </a>
                    </div>
                </div>

                <div
                    class="ts-float ts-float-delay group relative rounded-3xl bg-gradient-to-br from-violet-400/75 via-indigo-500/45 to-cyan-400/70 p-[1px] shadow-[0_0_50px_rgba(129,140,248,0.26)] transition duration-500 hover:scale-[1.03]">
                    <div
                        class="h-full rounded-3xl border border-white/15 bg-white/10 p-7 backdrop-blur-xl transition duration-500 group-hover:bg-white/[0.14]">
                        <div
                            class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-r from-fuchsia-500 to-violet-500 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white shadow-lg shadow-fuchsia-900/40">
                            Most Popular
                        </div>
                        <div class="mb-6 mt-2 flex justify-center">
                            <div
                                class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-400/25 to-cyan-400/25 shadow-[0_10px_30px_rgba(129,140,248,0.4)]">
                                <span class="absolute inset-0 rounded-2xl ring-1 ring-violet-300/50"></span>
                                <svg viewBox="0 0 24 24" class="h-8 w-8 text-violet-100" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                    <path d="M7 14l3-3 2 2 4-4"></path>
                                    <path d="M7 17h10"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-center text-2xl font-semibold text-white">Professional</h3>
                        <ul class="mt-6 space-y-3 text-sm text-slate-100">
                            <li class="flex items-center gap-3"><span class="text-violet-300">&#9679;</span>6 Training Sessions per month</li>
                            <li class="flex items-center gap-3"><span class="text-violet-300">&#9679;</span>Hands-on Labs</li>
                            <li class="flex items-center gap-3"><span class="text-violet-300">&#9679;</span>Project Guidance</li>
                            <li class="flex items-center gap-3"><span class="text-violet-300">&#9679;</span>Session Recordings</li>
                            <li class="flex items-center gap-3"><span class="text-violet-300">&#9679;</span>Community + Mentor Support</li>
                        </ul>
                        <a href="{{ route('subscription.pricing') }}"
                            class="mt-8 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-violet-500 to-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-900/40 transition duration-300 hover:from-violet-400 hover:to-indigo-500">
                            Upgrade Plan
                        </a>
                    </div>
                </div>

                <div
                    class="ts-float ts-float-delay-2 group relative rounded-3xl bg-gradient-to-br from-fuchsia-400/70 via-indigo-500/45 to-cyan-400/65 p-[1px] shadow-[0_0_45px_rgba(217,70,239,0.2)] transition duration-500 hover:scale-[1.02]">
                    <div
                        class="h-full rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-xl transition duration-500 group-hover:bg-white/[0.08]">
                        <div class="mb-6 flex justify-center">
                            <div
                                class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-400/25 to-indigo-400/25 shadow-[0_10px_30px_rgba(217,70,239,0.35)]">
                                <span class="absolute inset-0 rounded-2xl ring-1 ring-fuchsia-300/45"></span>
                                <svg viewBox="0 0 24 24" class="h-8 w-8 text-fuchsia-100" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path d="M5 14l5 5 9-9"></path>
                                    <path d="M8 16l-2 6 6-2"></path>
                                    <path d="M14 4l6 6"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-center text-2xl font-semibold text-white">Career Accelerator</h3>
                        <ul class="mt-6 space-y-3 text-sm text-slate-200">
                            <li class="flex items-center gap-3"><span class="text-fuchsia-300">&#9679;</span>Unlimited Training Sessions</li>
                            <li class="flex items-center gap-3"><span class="text-fuchsia-300">&#9679;</span>1-on-1 Mentor Guidance</li>
                            <li class="flex items-center gap-3"><span class="text-fuchsia-300">&#9679;</span>Industry Projects</li>
                            <li class="flex items-center gap-3"><span class="text-fuchsia-300">&#9679;</span>Career Support</li>
                            <li class="flex items-center gap-3"><span class="text-fuchsia-300">&#9679;</span>Certification Preparation</li>
                        </ul>
                        <a href="{{ route('subscription.pricing') }}"
                            class="mt-8 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-fuchsia-500 to-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-fuchsia-900/40 transition duration-300 hover:from-fuchsia-400 hover:to-indigo-500">
                            Go Premium
                        </a>
                    </div>
                </div>
            </div>

            @php
                $trainingSessionFaqs = [
                    [
                        'question' => '1. What is a training session?',
                        'answer' => 'A training session is a structured learning program where an instructor teaches specific skills, concepts, or practical knowledge to participants.',
                    ],
                    [
                        'question' => '2. What is the main purpose of a training session?',
                        'answer' => 'The main purpose is to help participants learn new skills, improve their knowledge, and gain practical experience in a specific field.',
                    ],
                    [
                        'question' => '3. How long does a typical training session last?',
                        'answer' => 'Most training sessions last between 60 to 120 minutes, depending on the topic and learning objectives.',
                    ],
                    [
                        'question' => '4. What topics are covered in training sessions?',
                        'answer' => 'Training sessions may cover topics such as programming, cybersecurity, cloud computing, DevOps, artificial intelligence, and real-world projects.',
                    ],
                    [
                        'question' => '5. Who can attend a training session?',
                        'answer' => 'Training sessions are suitable for students, professionals, beginners, career switchers, and technology enthusiasts.',
                    ],
                    [
                        'question' => '6. Are training sessions practical or theoretical?',
                        'answer' => 'Most training sessions combine theoretical knowledge with hands-on practical exercises to improve real-world understanding.',
                    ],
                    [
                        'question' => '7. What are the benefits of attending training sessions?',
                        'answer' => 'Participants gain technical skills, industry knowledge, practical experience, and career growth opportunities.',
                    ],
                    [
                        'question' => '8. Are training sessions conducted online or offline?',
                        'answer' => 'Training sessions can be conducted online, offline, or in a hybrid format depending on the program.',
                    ],
                    [
                        'question' => '9. Will participants receive a certificate after completing training?',
                        'answer' => 'Many training programs provide certificates upon successful completion, which can help enhance professional credibility.',
                    ],
                    [
                        'question' => '10. How can someone enroll in a training session?',
                        'answer' => 'Participants can enroll through website registration, subscription plans, or direct enrollment forms.',
                    ],
                ];
            @endphp

            <div class="mt-20">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Training Sessions FAQ</h2>
                    <p class="mt-3 text-sm text-slate-300 sm:text-base">Everything you need to know before enrolling.</p>
                </div>

                <div class="mx-auto mt-10 max-w-4xl space-y-4">
                    @foreach ($trainingSessionFaqs as $faq)
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur-md">
                            <summary class="cursor-pointer list-none pr-8 text-base font-semibold text-white">
                                {{ $faq['question'] }}
                            </summary>
                            <p class="mt-3 text-sm leading-7 text-slate-300">
                                {{ $faq['answer'] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
