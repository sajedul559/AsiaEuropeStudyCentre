<footer class="container-fluid footer py-5">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <h4 class="text-secondary mb-3">Asia Europe Study Centre</h4>
                    <p>Guidance for students exploring education opportunities in Europe.</p>
                    <h5 class="text-secondary mb-2">Follow Us</h5>
                    <nav class="social-links d-flex flex-wrap gap-2" aria-label="Social media">
                        <a href="https://www.facebook.com/asiaeuropestudycentre" target="_blank" rel="noopener noreferrer"
                            aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            aria-label="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            aria-label="X (Twitter)"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                        {{-- <a href="#" target="_blank" rel="noopener noreferrer"
                            aria-label="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a> --}}
                        <a href="https://wa.me/8801830-287172" target="_blank" rel="noopener noreferrer"
                            aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                    </nav>
                </div>
                <div class="col-md-6 col-xl-3">
                    <h4 class="text-secondary mb-3">Student Services</h4>
                    <a href="{{ route('frontend.service') }}">Course and university research</a><br>
                    <a href="{{ route('frontend.service') }}">Application preparation</a><br>
                    <a href="{{ route('frontend.service') }}">Pre-departure planning</a>
                </div>
                <div class="col-md-6 col-xl-3">
                    <h4 class="text-secondary mb-3">Explore</h4>
                    <a href="{{ route('frontend.about') }}">About us</a><br>
                    <a href="{{ route('frontend.destinations') }}">Study destinations</a><br>
                    <a href="{{ route('frontend.planning') }}">Student planning</a>
                </div>
                <div class="col-md-6 col-xl-3">
                    <h4 class="text-secondary mb-3">Contact</h4>
                    <p>For study enquiries, contact our team through the enquiry page.</p><a href="{{ route('frontend.contact') }}"
                        class="btn btn-primary rounded-pill py-2 px-4">Send an Enquiry</a>
                    <div class="contact-details mt-3">
                        <p><i class="fas fa-map-marker-alt me-2" aria-hidden="true"></i>Narsingdi, Dhaka, Bangladesh</p>
                        <p><i class="fas fa-phone-alt me-2" aria-hidden="true"></i><a href="tel:+8801830287172">01830287172</a></p>
                        <p><i class="fas fa-envelope me-2" aria-hidden="true"></i><a
                                href="mailto:asiaeuropestudycentre@gmail.com">asiaeuropestudycentre@gmail.com</a></p>
                    </div>
                </div>
            </div>
        </div>
</footer>
    <div class="container-fluid copyright py-4">
        <div class="container text-center"><span class="text-white"><i class="fas fa-copyright text-light me-2"></i>{{ date('Y') }} All Right Reserved By Asia
                Europe Study Centre</span></div>
    </div>
    <a href="#" class="btn btn-primary btn-lg-square back-to-top" aria-label="Back to top"><i
            class="fa fa-arrow-up"></i></a>