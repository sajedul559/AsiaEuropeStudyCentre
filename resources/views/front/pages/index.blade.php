@extends('front.layouts.app')

@section('content')
    <section class="container-fluid py-5">
        <div class="container pt-4">
            <div class="row g-5 align-items-center">
                <div class="col-xl-5"><img src="{{ asset('assets') }}/frontend/img/about-2.png" class="img-fluid w-100"
                        alt="Books and materials for study planning"></div>
                <div class="col-xl-7">
                    <h5 class="sub-title pe-3">About Asia Europe Study Center</h5>
                    <h2 class="display-5 mb-4">Thoughtful Guidance for Studying Abroad</h2>
                    <p class="mb-4">Choosing where and what to study takes research and careful planning. Asia Europe
                        Study Center helps students explore education options, prepare applications, and understand the
                        practical steps involved in studying overseas.</p>
                    <p class="text-primary h6 mb-3"><i class="fa fa-check-circle text-secondary me-2"></i>Course and
                        university research</p>
                    <p class="text-primary h6 mb-3"><i class="fa fa-check-circle text-secondary me-2"></i>Application
                        and document guidance</p>
                    <p class="text-primary h6 mb-4"><i class="fa fa-check-circle text-secondary me-2"></i>Visa and
                        pre-departure planning</p><a href="about.html"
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
                    <h5 class="sub-title text-primary px-3">Explore Study Destinations</h5>
                </div>
                <h2 class="display-5 mb-4">Consider Your Options in Europe</h2>
                <p class="mb-0">Program availability, teaching language, tuition, and admission criteria vary. Confirm
                    current details with each university and official source.</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Germany</h3>
                    <p>Research programs, language requirements, and application routes.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h3 class="h4">France</h3>
                    <p>Compare institutions, course formats, and entry requirements.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Italy</h3>
                    <p>Review course options, fees, and published application dates.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h3 class="h4">Netherlands</h3>
                    <p>Explore available programs and verify details with universities.</p>
                </div>
            </div>
            <div class="text-center mt-4"><a href="office.html"
                    class="btn btn-primary border-secondary rounded-pill py-3 px-5">Explore Destinations</a></div>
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
            <div class="text-center mt-5"><a href="testimonial.html"
                    class="btn btn-primary border-secondary rounded-pill py-3 px-5">View Student Planning Guide</a></div>
        </div>
    </section>
    <section class="container-fluid bg-primary py-5">
        <div class="container text-center">
            <h2 class="display-5 mb-3">Start With a Conversation</h2>
            <p class="mb-4">Share your study interests and questions to begin planning your next steps.</p><a
                href="contact.html" class="btn btn-primary border-secondary rounded-pill py-3 px-5">Contact Asia Europe
                Study Center</a>
        </div>
    </section>
@endsection
