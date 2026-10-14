@extends('layouts.app')

@section('title', 'Contact — StoreX')

@section('content')

<!-- =========================================
     CONTACT PAGE
========================================= -->

<section class="storex-contact">

    <div class="container">

        <!-- HEADER -->

        <div class="contact-header">

            <span class="section-label">
                GET IN TOUCH
            </span>

            <h1 class="contact-title">
                Let's <span>talk.</span>
            </h1>

            <p class="contact-description">
                Questions, feedback, or partnership ideas —
                we'd love to hear from you.
            </p>

        </div>


        <div class="row g-5">


            <!-- =================================
                 LEFT — INFO
            ================================== -->

            <div class="col-lg-5">

                <div class="contact-info">

                    <div class="contact-info-item">

                        <span class="contact-info-icon">
                            ✉
                        </span>

                        <div>

                            <span class="contact-info-label">
                                EMAIL
                            </span>

                            <strong>
                                hello@storex.com
                            </strong>

                        </div>

                    </div>


                    <div class="contact-info-item">

                        <span class="contact-info-icon">
                            ☎
                        </span>

                        <div>

                            <span class="contact-info-label">
                                PHONE
                            </span>

                            <strong>
                                +1 (555) 000-0000
                            </strong>

                        </div>

                    </div>


                    <div class="contact-info-item">

                        <span class="contact-info-icon">
                            ⌂
                        </span>

                        <div>

                            <span class="contact-info-label">
                                OFFICE
                            </span>

                            <strong>
                                123 Market St, San Francisco
                            </strong>

                        </div>

                    </div>


                    <div class="contact-info-item">

                        <span class="contact-info-icon">
                            ⏱
                        </span>

                        <div>

                            <span class="contact-info-label">
                                RESPONSE TIME
                            </span>

                            <strong>
                                Under 24 hours
                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================
                 RIGHT — FORM
            ================================== -->

            <div class="col-lg-7">

                <form class="contact-form" id="contactForm">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <div class="checkout-field">

                                <label for="contactName">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    id="contactName"
                                    placeholder="John Doe"
                                    required
                                >

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="checkout-field">

                                <label for="contactEmail">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="contactEmail"
                                    placeholder="you@example.com"
                                    required
                                >

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="checkout-field">

                                <label for="contactSubject">
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    id="contactSubject"
                                    placeholder="How can we help?"
                                    required
                                >

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="checkout-field">

                                <label for="contactMessage">
                                    Message
                                </label>

                                <textarea
                                    id="contactMessage"
                                    rows="6"
                                    placeholder="Tell us more..."
                                    required
                                ></textarea>

                            </div>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="contact-submit"
                    >
                        Send Message
                        <span>
                            →
                        </span>
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection