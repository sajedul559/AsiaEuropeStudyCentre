@extends('front.layouts.app')

@section('content')

 <!-- Contact Start -->
 <div class="container py-4">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h2 class="sub-title text-primary pe-3">Study Enquiries</h2>
                    <h2 class="display-5 mb-4">Tell Us About Your Plans</h2>
                    <p class="mb-4">Share the subject or study level you are considering, your preferred destination,
                        and any questions you have. This helps frame a useful first conversation.</p>
                    <div class="d-flex border-bottom mb-4 pb-4"><i
                            class="fas fa-graduation-cap fa-3x text-primary bg-light p-3 rounded"></i>
                        <div class="ps-3">
                            <h3 class="h5">What to include</h3>
                            <p class="mb-0">Your current qualification, areas of interest, preferred destination, and
                                approximate start period, if known.</p>
                        </div>
                    </div>
                    <div class="d-flex"><i class="fas fa-info-circle fa-3x text-primary"></i>
                        <div class="ps-3">
                            <h3 class="h5">Before you apply</h3>
                            <p class="mb-0">Confirm admission, fee, and visa requirements through the official
                                university and government sources for your destination.</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="h5 mb-3">Prefer a direct message?</h3>
                        <p class="mb-2"><i class="fas fa-phone-alt text-secondary me-2"
                                aria-hidden="true"></i><a href="tel:+8801882632239">Call 01882632239</a></p>
                        <p class="mb-2"><i class="fas fa-envelope text-secondary me-2"
                                aria-hidden="true"></i><a href="mailto:asiaeuropestudycentre@gmail.com">Email us</a></p>
                        <p class="mb-0"><i class="fab fa-whatsapp text-secondary me-2"
                                aria-hidden="true"></i><a href="https://wa.me/8801882632239"
                                target="_blank" rel="noopener noreferrer">Message us on WhatsApp</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <h2 class="sub-title text-primary pe-3">Send an Enquiry</h2>
                    <h2 class="display-5 mb-4">Start a Conversation</h2>
                    <p>Share your contact details and study plans. Our team will follow up with you.</p>
                    <form id="study-enquiry-form" action="{{ route('frontend.contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-floating"><input type="text" class="form-control" id="name" name="name"
                                        placeholder="Your name" autocomplete="name" required><label for="name">Your Name</label></div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating"><input type="email" class="form-control" id="email"
                                        name="email" placeholder="Your email" autocomplete="email" required><label for="email">Your
                                        Email</label></div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating"><input type="tel" class="form-control" id="mobile"
                                        name="mobile" placeholder="Your mobile number" autocomplete="tel" required><label
                                        for="mobile">Mobile Number</label></div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select" id="country" name="country" required>
                                        <option value="" selected disabled>Select a country</option>
                                        <option value="Germany">Germany</option>
                                        <option value="France">France</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <label for="country">Country</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select" id="intake" name="intake" required>
                                        <option value="" selected disabled>Select an intake</option>
                                        <option value="Jan - March">Jan - March</option>
                                        <option value="April - June">April - June</option>
                                        <option value="Jul - Sep">Jul - Sep</option>
                                        <option value="Oct - Dec">Oct - Dec</option>
                                    </select>
                                    <label for="intake">Intake</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating"><input type="text" class="form-control" id="preferred-course"
                                        name="preferred_course" placeholder="Preferred course" required><label
                                        for="preferred-course">Preferred Course</label></div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating"><textarea class="form-control" id="message" name="message"
                                        placeholder="Your message" style="height: 160px" required></textarea><label
                                        for="message">Message</label></div>
                            </div>
                            <div class="col-12"><button class="btn btn-primary w-100 py-3" type="submit">Send
                                    Enquiry</button></div>
                        </div>
                        <p id="enquiry-form-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
</div>
<!-- Contact End -->

@endsection
