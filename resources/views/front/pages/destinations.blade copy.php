@extends('front.layouts.app')

@section('content')


<!-- CEO Info Start -->
<!-- CEO Info Start -->
<div class="container py-4">
            <div class="section-title text-center mb-5">
                <div class="sub-style">
                    <h2 class="sub-title text-primary px-3">Explore Europe</h2>
                </div>
                <h2 class="display-5 mb-4">Compare Your Study Options</h2>
                <p class="mb-0">These destinations are starting points for research, not a list of guaranteed
                    placements. Course availability, language, fees, and entry requirements differ by university and
                    program.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <article class="office-item p-4 h-100">
                        <div class="office-img mb-4"><img src="{{ asset('assets') }}/frontend/img/office-1.jpg" class="img-fluid w-100 rounded"
                                alt="University city in Europe"></div>
                        <h3 class="h4">Germany</h3>
                        <p class="mb-0">Research course language, admission criteria, tuition information, and
                            application routes directly with institutions.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="office-item p-4 h-100">
                        <div class="office-img mb-4"><img src="{{ asset('assets') }}/frontend/img/office-2.jpg" class="img-fluid w-100 rounded"
                                alt="European city and study destination"></div>
                        <h3 class="h4">France</h3>
                        <p class="mb-0">Compare programs and teaching languages, and review current admission guidance
                            from each university.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="office-item p-4 h-100">
                        <div class="office-img mb-4"><img src="{{ asset('assets') }}/frontend/img/office-3.jpg" class="img-fluid w-100 rounded"
                                alt="European architecture"></div>
                        <h3 class="h4">Italy</h3>
                        <p class="mb-0">Explore available courses and check program fees, application dates, and entry
                            requirements at the source.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="office-item p-4 h-100">
                        <div class="office-img mb-4"><img src="{{ asset('assets') }}/frontend/img/office-4.jpg" class="img-fluid w-100 rounded"
                                alt="European study destination"></div>
                        <h3 class="h4">Netherlands</h3>
                        <p class="mb-0">Review course information and confirm admission, language, and visa details with
                            official sources.</p>
                    </article>
                </div>
            </div>
            <p class="text-center mt-5">Always confirm current requirements with the university and the relevant
                government authority before applying.</p>
            <section class="bg-light rounded p-4 p-md-5 mt-5" aria-labelledby="destination-checklist-heading">
                <div class="section-title mb-4">
                    <div class="sub-style">
                        <h2 class="sub-title text-primary px-3">A Useful Comparison Checklist</h2>
                    </div>
                    <h2 id="destination-checklist-heading" class="display-5 mb-3">Look Beyond the Destination</h2>
                    <p class="mb-0">Compare specific programs and your circumstances, not just country names. Details
                        can differ between universities and change over time.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5"><i class="fas fa-book-open text-secondary me-2"
                                aria-hidden="true"></i>Program fit</h3>
                        <p class="mb-0">Course content, study level, accreditation, and entry criteria.</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5"><i class="fas fa-language text-secondary me-2"
                                aria-hidden="true"></i>Language</h3>
                        <p class="mb-0">Teaching language and any language evidence required for your course.</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5"><i class="fas fa-wallet text-secondary me-2"
                                aria-hidden="true"></i>Costs</h3>
                        <p class="mb-0">Published tuition, living costs, funding options, and payment dates.</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5"><i class="fas fa-calendar-alt text-secondary me-2"
                                aria-hidden="true"></i>Timing</h3>
                        <p class="mb-0">Application deadlines, intake dates, and official visa processing guidance.</p>
                    </div>
                </div>
            </section>
            <div class="text-center pt-5"><a href="{{ route('frontend.contact') }}"
                    class="btn btn-primary border-secondary rounded-pill py-3 px-5">Discuss Your Options</a></div>
        </div>

<!-- Contact End -->

@endsection
