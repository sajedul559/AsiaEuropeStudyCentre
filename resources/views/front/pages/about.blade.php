@extends('front.layouts.app')

@section('content')

<!-- About Start -->
 <section class="container-fluid overflow-hidden py-5">
            <div class="container pt-4">
                <div class="row g-5 align-items-center">
                    <div class="col-xl-5"><img src="{{ asset('assets') }}/frontend/img/about-2.png" class="img-fluid w-100"
                            alt="Study materials and planning"></div>
                    <div class="col-xl-7">
                        <h2 class="sub-title pe-3">About Asia Europe Study Centre</h2>
                        <h2 class="display-5 mb-4">Helping You Make Informed Study Choices</h2>
                        <p class="mb-4">Planning an international education involves more than choosing a destination.
                            Students need to compare programs, understand entry requirements, prepare application
                            materials, and plan for the transition to a new country.</p>
                        <p class="mb-4">Asia Europe Study Centre provides guidance through these decisions. We encourage
                            students to check current course, admission, fee, and visa information with universities and
                            official authorities before making commitments.</p><a href="{{ route('frontend.service') }}"
                            class="btn btn-primary border-secondary rounded-pill py-3 px-5">Explore Student Services</a>
                    </div>
                </div>
            </div>
        </section>
        <section class="container-fluid service overflow-hidden py-5">
            <div class="container">
                <div class="section-title text-center mb-5">
                    <div class="sub-style">
                        <h3 class="sub-title text-primary px-3">Our Approach</h3>
                    </div>
                    <h2 class="display-5 mb-4">Clear Information. Practical Planning.</h2>
                    <p class="mb-0">Every student's goals and circumstances are different. Our guidance is centered on
                        understanding your plans and identifying the next useful step.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="service-item p-4 h-100"><i class="fas fa-search fa-3x text-secondary mb-3"></i>
                            <h3 class="h4">Explore</h3>
                            <p>Consider study levels, subjects, institutions, and locations that align with your
                                interests and qualifications.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-item p-4 h-100"><i class="fas fa-tasks fa-3x text-secondary mb-3"></i>
                            <h3 class="h4">Prepare</h3>
                            <p>Review published entry criteria and organize the application materials required for each
                                program.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-item p-4 h-100"><i class="fas fa-route fa-3x text-secondary mb-3"></i>
                            <h3 class="h4">Plan Ahead</h3>
                            <p>Think through deadlines, official visa information, travel preparation, and the
                                practicalities of studying abroad.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="container-fluid bg-light py-5" aria-labelledby="guidance-commitment-heading">
            <div class="container">
                <div class="section-title text-center mb-5">
                    <div class="sub-style">
                        <h3 class="sub-title text-primary px-3">Our Commitment</h3>
                    </div>
                    <h2 id="guidance-commitment-heading" class="display-5 mb-4">Guidance You Can Approach With Confidence</h2>
                    <p class="mb-0">Good study planning is clear about what an advisor can help with and what must be
                        confirmed by an institution or an official authority.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="bg-white rounded p-4 h-100 shadow-sm">
                            <i class="fas fa-user-check fa-2x text-secondary mb-3" aria-hidden="true"></i>
                            <h3 class="h4">Start with your goals</h3>
                            <p class="mb-0">Discuss your interests, academic background, and priorities before
                                narrowing your study options.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="bg-white rounded p-4 h-100 shadow-sm">
                            <i class="fas fa-clipboard-list fa-2x text-secondary mb-3" aria-hidden="true"></i>
                            <h3 class="h4">Focus on practical steps</h3>
                            <p class="mb-0">Use a clear checklist to organize program research, application materials,
                                and questions.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="bg-white rounded p-4 h-100 shadow-sm">
                            <i class="fas fa-info-circle fa-2x text-secondary mb-3" aria-hidden="true"></i>
                            <h3 class="h4">Keep decisions informed</h3>
                            <p class="mb-0">Admission and visa decisions belong to universities and authorities. Always
                                verify current requirements with them directly.</p>
                        </article>
                    </div>
                </div>
                <div class="text-center mt-5"><a href="{{ route('frontend.contact') }}"
                        class="btn btn-primary border-secondary rounded-pill py-3 px-5">Talk to an Advisor</a></div>
            </div>
        </section>
<!-- About End -->

@endsection
