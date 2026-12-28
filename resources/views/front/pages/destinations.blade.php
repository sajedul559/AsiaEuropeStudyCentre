@extends('front.layouts.app')

@section('content')
<div class="container py-4">
    <div class="section-title text-center mb-5">
        <div class="sub-style">
            <h1 class="sub-title text-primary px-3">Study in Malaysia</h1>
        </div>
        <h2 class="display-5 mb-4">A Malaysia-Ready Study Guide</h2>
        <p class="mb-0 mx-auto" style="max-width: 760px;">
            Compare Malaysian programs, plan your application, and prepare for student life with guidance based on
            official university and immigration information.
        </p>
    </div>

    <div class="row g-4 align-items-stretch">
        <div class="col-lg-6">
            <div class="office-item p-4 h-100">
                <div class="office-img mb-4">
                    <img src="{{ asset('assets') }}/frontend/img/destination.png"
                        class="img-fluid w-100 rounded" alt="Students exploring Malaysia as a study destination">
                </div>
                <h2 class="h3 mb-3">Why Study in Malaysia?</h2>
                <p>
                    Malaysia offers a diverse study environment with international branch campuses, private
                    universities, public universities, colleges, and English-taught programs.
                </p>
                <p class="mb-0">
                    Its mix of cultures and strong regional connections can give students a rich academic and
                    personal experience. Course quality and entry standards vary, so compare programs directly.
                </p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bg-light rounded p-4 p-lg-5 h-100">
                <h2 class="h3 mb-4">Malaysia Study Overview</h2>
                <div class="d-flex mb-3">
                    <i class="fas fa-graduation-cap fa-lg text-secondary me-3 mt-1" aria-hidden="true"></i>
                    <div>
                        <h3 class="h5">Study levels</h3>
                        <p class="mb-0">Foundation, diploma, bachelor’s, postgraduate, professional, and research programs.</p>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <i class="fas fa-language fa-lg text-secondary me-3 mt-1" aria-hidden="true"></i>
                    <div>
                        <h3 class="h5">Teaching options</h3>
                        <p class="mb-0">Many programs use English; confirm the teaching language and language evidence.</p>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <i class="fas fa-map-marker-alt fa-lg text-secondary me-3 mt-1" aria-hidden="true"></i>
                    <div>
                        <h3 class="h5">Study locations</h3>
                        <p class="mb-0">Compare Kuala Lumpur, Johor, Penang, Selangor, Sabah, and Sarawak by course and lifestyle.</p>
                    </div>
                </div>
                <div class="d-flex">
                    <i class="fas fa-passport fa-lg text-secondary me-3 mt-1" aria-hidden="true"></i>
                    <div>
                        <h3 class="h5">Student visa</h3>
                        <p class="mb-0">Visa rules can change. Confirm the current process through the university and Education Malaysia Global Services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="bg-light rounded p-4 p-md-5 mt-5" aria-labelledby="malaysia-comparison-heading">
        <div class="section-title text-center mb-4">
            <div class="sub-style">
                <h2 class="sub-title text-primary px-3">Before You Apply</h2>
            </div>
            <h2 id="malaysia-comparison-heading" class="display-6 mb-3">Compare the Right Details</h2>
            <p class="mb-0">Use official university pages to verify every item below for your chosen course.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <h3 class="h5"><i class="fas fa-book-open text-secondary me-2" aria-hidden="true"></i>Course and accreditation</h3>
                <p class="mb-0">Study level, subject content, recognition, delivery mode, and duration.</p>
            </div>
            <div class="col-md-6 col-lg-3">
                <h3 class="h5"><i class="fas fa-clipboard-check text-secondary me-2" aria-hidden="true"></i>Entry requirements</h3>
                <p class="mb-0">Academic qualifications, transcripts, English evidence, and interviews or portfolios.</p>
            </div>
            <div class="col-md-6 col-lg-3">
                <h3 class="h5"><i class="fas fa-wallet text-secondary me-2" aria-hidden="true"></i>Total budget</h3>
                <p class="mb-0">Tuition, deposits, health insurance, accommodation, transport, and living expenses.</p>
            </div>
            <div class="col-md-6 col-lg-3">
                <h3 class="h5"><i class="fas fa-calendar-alt text-secondary me-2" aria-hidden="true"></i>Deadlines and intake</h3>
                <p class="mb-0">Application dates, offer timeframes, visa steps, enrollment, and arrival planning.</p>
            </div>
        </div>
    </section>

    <section class="py-5" aria-labelledby="malaysia-path-heading">
        <div class="section-title text-center mb-4">
            <div class="sub-style">
                <h2 class="sub-title text-primary px-3">Plan Your Path</h2>
            </div>
            <h2 id="malaysia-path-heading" class="display-6 mb-3">Four Practical Steps</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <article class="service-item p-4 h-100">
                    <span class="badge bg-primary mb-3">1</span>
                    <h3 class="h5">Shortlist programs</h3>
                    <p class="mb-0">Choose Malaysian courses that match your subject, qualifications, budget, and goals.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="service-item p-4 h-100">
                    <span class="badge bg-primary mb-3">2</span>
                    <h3 class="h5">Verify requirements</h3>
                    <p class="mb-0">Check academic, language, and document requirements with each university.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="service-item p-4 h-100">
                    <span class="badge bg-primary mb-3">3</span>
                    <h3 class="h5">Prepare your application</h3>
                    <p class="mb-0">Organize certificates, transcripts, a personal statement, references, and supporting documents.</p>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="service-item p-4 h-100">
                    <span class="badge bg-primary mb-3">4</span>
                    <h3 class="h5">Plan your arrival</h3>
                    <p class="mb-0">Follow the university’s visa, accommodation, insurance, and enrollment instructions.</p>
                </article>
            </div>
        </div>
    </section>

    <div class="text-center pb-4">
        <p class="mb-4">Get a Malaysia-focused course and application checklist from our advisors.</p>
        <a href="{{ route('frontend.contact') }}"
            class="btn btn-primary border-secondary rounded-pill py-3 px-5">Discuss Malaysia Options</a>
    </div>
</div>

@endsection
