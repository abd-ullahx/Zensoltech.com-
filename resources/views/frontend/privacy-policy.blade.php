@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/privacy-policy.css'])
@endsection

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('css_files')


@endsection

@section('content')

<div class="privacy-wrapper">

    {{-- Breadcrumb --}}
    <nav class="privacy-breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="arrow">&#8594;</span>
        <span class="current">Privacy Policy</span>
    </nav>

    {{-- Page Title --}}
    <h1 class="page-title">Privacy Policy For ZENSOL Global Technologies</h1>

    {{-- Intro --}}
    <div class="privacy-intro">
        <p>
            At ZENSOL Global Technologies, we value the trust our visitors, clients, and business partners
            place in us. This Privacy Policy explains how information may be collected, used, stored, and
            protected when you visit our website, request our services, or communicate with our team.
        </p>
        <p>
            We believe privacy should be handled responsibly and with transparency. Please read this page
            carefully to understand how your information is managed. By continuing to use our website or
            services, you acknowledge the practices described in this policy.
        </p>
        <p>
            <strong>Please read this privacy policy carefully as it will help you make informed decisions
            about sharing your personal information with us.</strong>
        </p>
        <p class="last-updated">Effective Date: April 21, 2026</p>
    </div>

    {{-- 1. Information We May Collect --}}
    <div class="policy-section">
        <h2 class="section-heading">1. Information We May Collect</h2>
        <p>Depending on how you interact with us, we may collect certain information.</p>
        <p><strong>Information You Provide Voluntarily</strong></p>
        <p>This may include:</p>
        <ul>
            <li>Full name</li>
            <li>Email address</li>
            <li>Phone number</li>
            <li>Company or business name</li>
            <li>Project details</li>
            <li>Billing information</li>
            <li>Messages or inquiries sent through forms or email</li>
        </ul>
        <p><strong>Information Collected Automatically</strong></p>
        <p>When you browse our website, some technical data may be collected automatically, such as:</p>
        <ul>
            <li>IP address</li>
            <li>Browser type and device information</li>
            <li>Pages visited and time spent on pages</li>
            <li>Referral source and operating system</li>
            <li>General usage behaviour</li>
        </ul>
        <p>This information helps us improve website performance and user experience.</p>
    </div>

    {{-- 2. How We Use Information --}}
    <div class="policy-section">
        <h2 class="section-heading">2. How We Use Information</h2>
        <p>Information collected may be used for business purposes, including:</p>
        <ul>
            <li>Responding to inquiries</li>
            <li>Preparing quotations or proposals</li>
            <li>Delivering agreed services</li>
            <li>Managing client communication</li>
            <li>Improving website functionality</li>
            <li>Sending updates related to projects or services</li>
            <li>Maintaining website security</li>
            <li>Internal reporting and analytics</li>
            <li>Meeting legal or financial obligations</li>
        </ul>
    </div>

    {{-- 3. Cookies & Tracking --}}
    <div class="policy-section">
        <h2 class="section-heading">3. Cookies &amp; Tracking Technologies</h2>
        <p>
            Our website may use cookies or similar technologies to enhance the browsing experience and
            understand visitor activity. Cookies may help us to:
        </p>
        <ul>
            <li>Remember preferences</li>
            <li>Improve speed and functionality</li>
            <li>Measure traffic trends</li>
            <li>Improve marketing performance</li>
        </ul>
        <p>You may disable cookies through your browser settings if you wish.</p>
    </div>

    {{-- 4. Sharing of Information --}}
    <div class="policy-section">
        <h2 class="section-heading">4. Sharing of Information</h2>
        <p>We do not sell personal data to third parties. Information may only be shared when reasonably necessary, such as:</p>
        <ul>
            <li>With trusted service providers assisting our operations</li>
            <li>Payment processors</li>
            <li>Hosting or cloud service partners</li>
            <li>Legal authorities when required by law</li>
            <li>To protect rights, security, and safety</li>
        </ul>
        <p>All sharing is handled responsibly and only when necessary.</p>
    </div>

    {{-- 5. Third-Party Services --}}
    <div class="policy-section">
        <h2 class="section-heading">5. Third-Party Services</h2>
        <p>
            Our website and services may involve external platforms such as analytics tools, payment gateways,
            hosting providers, communication tools, and advertising networks. These third parties manage their
            own privacy practices, and we recommend reviewing their policies where relevant.
        </p>
    </div>

    {{-- 6. Data Security --}}
    <div class="policy-section">
        <h2 class="section-heading">6. Data Security</h2>
        <p>
            We apply practical administrative and technical safeguards designed to protect information from
            unauthorised access, misuse, or disclosure. While we take reasonable steps to secure data, no
            online method of storage or transmission can be guaranteed to be completely secure.
        </p>
    </div>

    {{-- 7. Confidential Business Information --}}
    <div class="policy-section">
        <h2 class="section-heading">7. Confidential Business Information</h2>
        <p>
            Any project discussions, files, credentials, internal material, and business-sensitive information
            shared with us during service delivery is handled professionally and with appropriate discretion.
        </p>
    </div>

    {{-- 8. Data Retention --}}
    <div class="policy-section">
        <h2 class="section-heading">8. Data Retention</h2>
        <p>
            We retain information only for as long as necessary for business, legal, accounting, and
            service-related purposes. Once no longer required, data may be deleted securely.
        </p>
    </div>

    {{-- 9. Your Choices & Rights --}}
    <div class="policy-section">
        <h2 class="section-heading">9. Your Choices &amp; Rights</h2>
        <p>Depending on applicable laws, you may have the right to:</p>
        <ul>
            <li>Request access to your information</li>
            <li>Correct inaccurate data</li>
            <li>Request deletion where permitted</li>
            <li>Withdraw consent where relevant</li>
            <li>Opt out of promotional communication</li>
        </ul>
        <p>Requests may be submitted using the contact details below.</p>
    </div>

    {{-- 10. External Links --}}
    <div class="policy-section">
        <h2 class="section-heading">10. External Links</h2>
        <p>
            Our website may contain links to third-party websites. We are not responsible for the content,
            security, or privacy practices of external platforms.
        </p>
    </div>

    {{-- 11. Policy Updates --}}
    <div class="policy-section">
        <h2 class="section-heading">11. Policy Updates</h2>
        <p>
            We may update this Privacy Policy from time to time. Updated versions will be posted on this
            page with a revised effective date.
        </p>
    </div>

    {{-- 12. Contact Us --}}
    <div class="policy-section">
        <h2 class="section-heading">12. Contact Us</h2>
        <p>For any privacy-related questions, please contact:</p>
        <div class="contact-info">
            <strong>ZENSOL Global Technologies</strong><br>
            Website: <a href="https://zensoltech.com/" target="_blank" rel="noopener">https://zensoltech.com/</a><br>
            Email: <a href="mailto:sales@zensoltech.com">sales@zensoltech.com</a>
        </div>
    </div>

</div>

<!-- Chat Button -->
 
   @include('frontend.layouts.chatbot')


@endsection