@extends('layouts.app')

@section('title', 'FAQs - Tanaar')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold;">Frequently Asked Questions</h1>
            
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I place an order?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                Simply browse our products, add items to your cart, and proceed to checkout. You'll need to create an account or log in to complete your purchase.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                We accept credit cards, debit cards, and bank transfers. All payments are processed securely through our encrypted payment system.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How long does shipping take?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                Standard shipping takes 5-7 business days. Express shipping (2-3 days) and overnight shipping are also available. See our <a href="{{ route('support.shipping') }}" style="color: var(--primary-color);">Shipping Information</a> page for details.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can I return or exchange an item?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                Yes! We offer a 30-day return policy. Items must be unused and in original packaging. See our <a href="{{ route('support.returns') }}" style="color: var(--primary-color);">Returns & Refunds</a> page for complete details.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How do I track my order?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                Once your order ships, you'll receive an email with a tracking number. You can also track your order by logging into your account and viewing your order history.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Do you ship internationally?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                Yes, we ship worldwide! International orders may be subject to customs fees and import taxes, which are the responsibility of the customer.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                What if my item arrives damaged?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                If your item arrives damaged, please contact us immediately with photos of the damage. We'll send a replacement or issue a full refund at no cost to you.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                How can I contact customer service?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color: var(--secondary-color);">
                                You can reach us through our <a href="{{ route('contact.show') }}" style="color: var(--primary-color);">Contact Us</a> page, or email us directly at maimoonamuq20062005@gmail.com. We typically respond within 24 hours.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <p style="color: var(--secondary-color); margin-bottom: 20px;">Still have questions?</p>
                    <a href="{{ route('contact.show') }}" class="btn btn-primary-custom">
                        <i class="bi bi-envelope"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


