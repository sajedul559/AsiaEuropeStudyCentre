@extends('front.layouts.app')

@section('content')
<div class="container py-4">
    <div class="section-title text-center mb-5">
        <div class="sub-style">
            <h1 class="sub-title text-primary px-3">Malaysia Study Planning</h1>
        </div>
        <h2 class="display-5 mb-4">Plan Your Malaysian Study Journey</h2>
        <p class="mb-0 mx-auto" style="max-width: 760px;">
            Follow a clear timeline for choosing a course, preparing documents, completing admission and student
            visa steps, and arriving in Malaysia ready to begin.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <article class="testimonial-item h-100">
                <div class="testimonial-content p-4 h-100">
                    <i class="fas fa-compass fa-3x text-secondary mb-3" aria-hidden="true"></i>
                    <h3 class="h4">1. Choose your course</h3>
                    <p class="mb-0">Compare Malaysian programs by subject, level, accreditation, language, location,
                        duration, and total cost.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="testimonial-item h-100">
                <div class="testimonial-content p-4 h-100">
                    <i class="fas fa-folder-open fa-3x text-secondary mb-3" aria-hidden="true"></i>
                    <h3 class="h4">2. Prepare documents</h3>
                    <p class="mb-0">Gather academic records, certificates, English evidence, references, identity
                        documents, and any university-specific forms.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="testimonial-item h-100">
                <div class="testimonial-content p-4 h-100">
                    <i class="fas fa-university fa-3x text-secondary mb-3" aria-hidden="true"></i>
                    <h3 class="h4">3. Apply and register</h3>
                    <p class="mb-0">Submit a complete application, track your offer, pay only through approved
                        channels, and confirm enrollment with the institution.</p>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="testimonial-item h-100">
                <div class="testimonial-content p-4 h-100">
                    <i class="fas fa-passport fa-3x text-secondary mb-3" aria-hidden="true"></i>
                    <h3 class="h4">4. Complete visa steps</h3>
                    <p class="mb-0">Follow the university’s current student visa procedure and check official
                        Education Malaysia Global Services guidance before travel.</p>
                </div>
            </article>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('frontend.service') }}"
            class="btn btn-primary border-secondary rounded-pill py-3 px-5">View Student Services</a>
    </div>
</div>

<section class="container mt-5" aria-labelledby="planning-checklist-heading">
    <div class="section-title text-center mb-4">
        <div class="sub-style">
            <h2 class="sub-title text-primary px-3">Before You Apply</h2>
        </div>
        <h2 id="planning-checklist-heading" class="display-5 mb-3">Build a Complete Malaysia Checklist</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5"><i class="fas fa-calendar-alt text-secondary me-2" aria-hidden="true"></i>Timing</h3>
                <p class="mb-0">Check application, offer, visa, enrollment, and arrival dates for each Malaysian intake.</p>
            </article>
        </div>
        <div class="col-md-6 col-lg-3">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5"><i class="fas fa-wallet text-secondary me-2" aria-hidden="true"></i>Budget</h3>
                <p class="mb-0">Include tuition, deposits, health insurance, accommodation, food, transport, and travel.</p>
            </article>
        </div>
        <div class="col-md-6 col-lg-3">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5"><i class="fas fa-home text-secondary me-2" aria-hidden="true"></i>Accommodation</h3>
                <p class="mb-0">Compare university housing and private options close to your campus and transport routes.</p>
            </article>
        </div>
        <div class="col-md-6 col-lg-3">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5"><i class="fas fa-plane-departure text-secondary me-2" aria-hidden="true"></i>Arrival</h3>
                <p class="mb-0">Arrange orientation, local transport, an approved accommodation plan, and essential documents.</p>
            </article>
        </div>
    </div>
</section>

<section class="container mt-5 pb-5" aria-labelledby="planning-questions-heading">
    <div class="section-title text-center mb-4">
        <div class="sub-style">
            <h2 class="sub-title text-primary px-3">Frequently Asked Questions</h2>
        </div>
        <h2 id="planning-questions-heading" class="display-5 mb-3">Common Malaysia Planning Questions</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5">When should I start?</h3>
                <p class="mb-0">Begin several months before your preferred intake. Leave enough time for applications,
                    document checks, an offer, and the Malaysia student visa process.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5">How do I verify a course?</h3>
                <p class="mb-0">Review the official university page and confirm accreditation or recognition directly
                    with the institution and relevant Malaysian authority.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="bg-light rounded p-4 h-100">
                <h3 class="h5">Can anyone guarantee admission or a visa?</h3>
                <p class="mb-0">No. Universities and immigration authorities make those decisions. Avoid anyone
                    promising guaranteed outcomes or unofficial fee channels.</p>
            </article>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('frontend.contact') }}"
            class="btn btn-primary border-secondary rounded-pill py-3 px-5">Plan Your Malaysia Application</a>
    </div>
</section>

@endsection
