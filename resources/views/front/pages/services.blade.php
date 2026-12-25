@extends('front.layouts.app')

@section('content')

<!-- Services Start -->
 <div class="container pt-4">
            <div class="section-title text-center mb-5">
                <div class="sub-style">
                    <h2 class="sub-title text-primary px-3">Study Abroad Planning</h2>
                </div>
                <h1 class="display-5 mb-4">Support for Each Step of Your Study Plan</h1>
                <p class="mb-0">The exact process depends on your course, institution, and destination. Use official
                    university and government sources to confirm current requirements.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-book-open fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Course Selection</h3>
                        <p>Compare subjects, study levels, entry criteria, and locations against your academic
                            background and future goals.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-university fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">University Research</h3>
                        <p>Review program details, admissions requirements, tuition information, and application
                            timelines published by institutions.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-file-alt fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Application Preparation</h3>
                        <p>Organize your materials and track the forms, documents, and deadlines requested by each
                            selected program.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-clipboard-check fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Document Guidance</h3>
                        <p>Build a checklist and confirm that each document meets the current requirements set by the
                            relevant institution.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="service-item p-4 h-100"><i class="fas fa-passport fa-3x text-secondary mb-3"></i>
                        <h3 class="h4">Student Visa Planning</h3>
                        <p>Understand the visa process for your destination and check the latest rules directly with
                            official immigration authorities.</p>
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
            <section class="bg-light rounded p-4 p-md-5 mt-5" aria-labelledby="consultation-checklist-heading">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                            <h2 id="consultation-checklist-heading" class="h2 mb-3">Make Your First Conversation Useful
                            </h2>
                            <p class="mb-0">You do not need to have everything decided. A few details can help you make
                                better use of an initial discussion.</p>
                    </div>
                    <div class="col-lg-7">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check-circle text-secondary me-2"
                                        aria-hidden="true"></i>Your latest qualification and academic background</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-secondary me-2"
                                        aria-hidden="true"></i>Subjects, study level, or programs you are considering</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-secondary me-2"
                                        aria-hidden="true"></i>Preferred destinations and approximate start period</li>
                                <li><i class="fas fa-check-circle text-secondary me-2" aria-hidden="true"></i>Questions
                                    about requirements, documents, or planning</li>
                            </ul>
                    </div>
                </div>
                <div class="text-center mt-4"><a href="{{ route('frontend.contact') }}"
                            class="btn btn-primary border-secondary rounded-pill py-3 px-5">Discuss Your Study Plans</a>
                </div>
            </section>
        </div>
<!-- Services End -->



@endsection
