@extends('front.layouts.app')

@section('content')
    <section class="container-fluid py-5">
        <div class="container pt-4">
            <div class="row g-5 align-items-center">
                <div class="col-xl-5"><img src="{{ asset('assets') }}/frontend/img/about-2.png" class="img-fluid w-100"
                        alt="Books and materials for study planning"></div>
                <div class="col-xl-7">
                    <h5 class="sub-title pe-3">About Asia Europe Study Centre</h5>
                    <h2 class="display-5 mb-4">Thoughtful Guidance for Studying Abroad</h2>
                    <p class="mb-4">Choosing where and what to study takes research and careful planning. Asia Europe
                        Study Centre helps students explore education options, prepare applications, and understand the
                        practical steps involved in studying overseas.</p>
                    <p class="text-primary h6 mb-3"><i class="fa fa-check-circle text-secondary me-2"></i>Course and
                        university research</p>
                    <p class="text-primary h6 mb-3"><i class="fa fa-check-circle text-secondary me-2"></i>Application
                        and document guidance</p>
                    <p class="text-primary h6 mb-4"><i class="fa fa-check-circle text-secondary me-2"></i>Visa and
                        pre-departure planning</p><a href="{{ route('frontend.about') }}"
                        class="btn btn-primary border-secondary rounded-pill py-3 px-5">About Our Approach</a>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid service overflow-hidden py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <div class="sub-style">
                    <h5 class="sub-title text-primary px-3">Student Services</h5>
                </div>
                <h2 class="display-5 mb-4">Support for Every Stage of Your Study Plan</h2>
                <p class="mb-0">The right process depends on your course, institution, and destination. Build your plan
                    one informed step at a time.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-book-open fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Course Selection</h3>
                        <p>Compare subjects, study levels, entry criteria, and locations against your academic
                            background and goals.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-university fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">University Research</h3>
                        <p>Review program information, admissions requirements, and application timelines published by
                            each institution.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-file-alt fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Application Preparation</h3>
                        <p>Organize your materials and track the forms, documents, and deadlines requested by your
                            chosen institution.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-clipboard-check fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Document Guidance</h3>
                        <p>Create a document checklist and check current requirements with the relevant institution or
                            authority.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-passport fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Student Visa Planning</h3>
                        <p>Understand the visa process for your destination and confirm current rules through official
                            immigration sources.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-plane-departure fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Pre-departure Planning</h3>
                        <p>Prepare for your move with a practical checklist for travel, accommodation research, and
                            essential documents.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
    <section class="container-fluid py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <div class="sub-style">
                    <h5 class="sub-title text-primary px-3">Explore Study in Malaysia</h5>
                </div>
                <h2 class="display-5 mb-4">Find a Campus That Fits Your Plans</h2>
                <p class="mb-0">
                    Malaysia offers different campus and lifestyle options across its cities and states.
                    Compare your course, university, budget, and preferred location before deciding.
                </p>
            </div>

            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Kuala Lumpur</h3>
                    <p>Explore city campuses, a diverse student community, and convenient urban living.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Selangor</h3>
                    <p>Compare campuses and student living options around the greater Kuala Lumpur area.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Penang</h3>
                    <p>Consider a different campus setting while researching universities and programs in the state.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Johor</h3>
                    <p>Explore study options in southern Malaysia and compare campuses by course and location.</p>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('frontend.destinations') }}"
                    class="btn btn-primary border-secondary rounded-pill py-3 px-5">Explore Study in Malaysia</a>
            </div>
        </div>
    </section>
    <section class="container-fluid bg-light py-5" aria-labelledby="study-plan-heading">
        <div class="container">
            <div class="section-title text-center mb-5">
                <div class="sub-style">
                    <h5 class="sub-title text-primary px-3">How to Get Started</h5>
                </div>
                <h2 id="study-plan-heading" class="display-5 mb-4">A Clear Path to Your Study Plan</h2>
                <p class="mb-0">Take your next steps at a pace that works for you, and confirm current requirements
                    with universities and official authorities.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <article class="bg-white rounded p-4 h-100 shadow-sm">
                        <i class="fas fa-compass fa-2x text-secondary mb-3" aria-hidden="true"></i>
                        <h3 class="h4">1. Explore your options</h3>
                        <p class="mb-0">Think about your subject interests, study level, preferred destinations, and
                            priorities.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="bg-white rounded p-4 h-100 shadow-sm">
                        <i class="fas fa-search fa-2x text-secondary mb-3" aria-hidden="true"></i>
                        <h3 class="h4">2. Compare programs</h3>
                        <p class="mb-0">Review course details, entry criteria, teaching language, fees, and deadlines
                            with each institution.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="bg-white rounded p-4 h-100 shadow-sm">
                        <i class="fas fa-folder-open fa-2x text-secondary mb-3" aria-hidden="true"></i>
                        <h3 class="h4">3. Prepare your next steps</h3>
                        <p class="mb-0">Organize application materials and check visa and travel guidance through
                            official sources.</p>
                    </article>
                </div>
            </div>
            <div class="text-center mt-5"><a href="{{ route('frontend.planning') }}"
                    class="btn btn-primary border-secondary rounded-pill py-3 px-5">View Student Planning Guide</a></div>
        </div>
    </section>
    {{-- <section class="container-fluid bg-primary py-5">
        <div class="container text-center">
            <h2 class="display-5 mb-3">Start With a Conversation</h2>
            <p class="mb-4">Share your study interests and questions to begin planning your next steps.</p><a
                href="contact.html" class="btn btn-primary border-secondary rounded-pill py-3 px-5">Contact Asia Europe
                Study Centre</a>
        </div>
    </section> --}}
@endsection
