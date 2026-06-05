@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/terms-conditions.css'])
@endsection

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('css_files')


@endsection

@section('content')

<div class="terms-wrapper">

    {{-- Breadcrumb --}}
    <nav class="terms-breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="arrow">&#8594;</span>
        <span class="current">Terms &amp; Conditions</span>
    </nav>

    {{-- Page Title --}}
    <h1 class="page-title">Terms &amp; Conditions</h1>

    {{-- Intro --}}
    <div class="terms-intro">
        <p class="effective-date">
            <strong>Effective Date:</strong> April 20, 2026 &nbsp;|&nbsp; <strong>Last Updated:</strong> April 20, 2026
        </p>
        <p>
            These Terms and Conditions ("Terms" or "Agreement") govern your access to and use of the website
            located at zensoltech.com and all associated services offered by ZENSOL Global Technologies LLC
            ("ZENSOL," "we," "our," or "us"). By visiting our website, requesting a quote, or entering into
            a service agreement with us, you confirm that you have read, understood, and agree to be legally
            bound by these Terms.
        </p>
        <p>
            If you do not accept any part of this Agreement, you must discontinue use of our website and
            services immediately. We reserve the right to update these Terms at any time, and your continued
            use of our website following any such update constitutes your acceptance of the revised Terms.
        </p>
    </div>

    {{-- 1. About ZENSOL --}}
    <div class="policy-section">
        <h2 class="section-heading">1. About ZENSOL Global Technologies</h2>
        <p>
            ZENSOL Global Technologies LLC is a multinational digital agency headquartered in Lewes, Delaware,
            United States, with operational teams serving clients across the USA and internationally. We provide
            digital marketing, artificial intelligence solutions, and custom software development services
            designed to help businesses grow through intelligent technology strategies.
        </p>
        <p>
            These Terms apply to all visitors, prospective clients, and active clients who interact with our
            website or services in any capacity.
        </p>
    </div>

    {{-- 2. Eligibility --}}
    <div class="policy-section">
        <h2 class="section-heading">2. Eligibility and User Obligations</h2>
        <p>By using this website or engaging our services, you represent and warrant that:</p>
        <ul>
            <li>You are at least 18 years of age or are accessing the site on behalf of a business entity with proper authorization</li>
            <li>You have the legal authority to enter into binding agreements on behalf of yourself or your organization</li>
            <li>All information you provide to us is accurate, truthful, and current</li>
            <li>Your use of the website and our services complies with all applicable local, state, federal, and international laws</li>
        </ul>
        <p>
            We reserve the right to refuse service, suspend access, or terminate engagement with any individual
            or entity who misrepresents their identity, authority, or intent.
        </p>
    </div>

    {{-- 3. Services --}}
    <div class="policy-section">
        <h2 class="section-heading">3. Our Services</h2>
        <p>ZENSOL Global Technologies provides the following categories of professional services:</p>

        <p><strong>3.1 Digital Marketing</strong></p>
        <p>
            Our digital marketing offerings include search engine optimization (SEO), social media marketing,
            Google Ads and paid media management, search engine marketing (SEM), and conversion rate
            optimization. All campaign strategies are built around data-driven insights and tailored to each
            client's business objectives.
        </p>

        <p><strong>3.2 Artificial Intelligence Solutions</strong></p>
        <p>
            We develop and implement machine learning models, natural language processing systems, AI automation
            pipelines, predictive analytics tools, and custom AI applications. These solutions are designed to
            reduce operational costs and improve business efficiency.
        </p>

        <p><strong>3.3 Software Development</strong></p>
        <p>
            Our development team builds custom websites, web applications, mobile apps for iOS and Android,
            SaaS platforms, UI/UX designs, secure backend systems, and API integrations. Each product is
            engineered to meet the specific technical and business requirements of our clients.
        </p>

        <p>
            Detailed specifications, deliverables, timelines, pricing, and acceptance criteria for each project
            are defined in individual Service Agreements or Statements of Work (SOW) executed between ZENSOL
            and the client.
        </p>
    </div>

    {{-- 4. Acceptable Use --}}
    <div class="policy-section">
        <h2 class="section-heading">4. Acceptable Use of Our Website</h2>
        <p>
            You are permitted to use zensoltech.com for lawful, non-commercial browsing and to inquire about
            our services. You may not:
        </p>
        <ul>
            <li>Copy, reproduce, republish, upload, transmit, or distribute any portion of our website content without prior written permission</li>
            <li>Attempt to gain unauthorized access to any server, system, or network associated with our website</li>
            <li>Use automated tools, bots, scrapers, or crawlers to extract data from the website</li>
            <li>Engage in any activity that disrupts, damages, or impairs the performance or availability of the website</li>
            <li>Transmit viruses, malware, or any other harmful code through the website</li>
            <li>Misrepresent your identity, affiliation, or intent when contacting us through the website</li>
            <li>Use the website to harass, defame, or harm any individual or organization</li>
            <li>Use the website in any manner that violates applicable regulations, including data protection, intellectual property, or consumer protection laws</li>
        </ul>
        <p>We reserve the right to take any action necessary, including legal action, to address violations of this section.</p>
    </div>

    {{-- 5. Intellectual Property --}}
    <div class="policy-section">
        <h2 class="section-heading">5. Intellectual Property Rights</h2>
        <p>
            All content on zensoltech.com, including but not limited to written copy, graphics, logos, icons,
            illustrations, service descriptions, UI design elements, photography, and code, is the proprietary
            property of ZENSOL Global Technologies LLC or its licensors. This content is protected under
            applicable intellectual property laws in the United States and internationally.
        </p>
        <p>
            Nothing in these Terms grants you any license, ownership right, or interest in the intellectual
            property of ZENSOL or any third party. Unauthorized use, reproduction, or commercialization of
            our content is strictly prohibited and may result in legal proceedings.
        </p>
        <p>
            Trademarks, service marks, and logos displayed on this website belong to their respective owners.
            Their appearance on our site does not imply any endorsement, partnership, or authorization to use
            these marks without express written permission.
        </p>
    </div>

    {{-- 6. Client Projects --}}
    <div class="policy-section">
        <h2 class="section-heading">6. Client Projects and Deliverables</h2>

        <p><strong>6.1 Project Ownership</strong></p>
        <p>
            Upon full payment of all agreed fees, clients receive ownership of the custom deliverables created
            specifically for their project, as defined in the applicable Service Agreement. General tools,
            frameworks, methodologies, libraries, and pre-existing proprietary components used in project
            delivery remain the property of ZENSOL Global Technologies unless explicitly transferred in writing.
        </p>

        <p><strong>6.2 Client Responsibilities</strong></p>
        <p>
            Clients are responsible for providing accurate project briefs, timely feedback, necessary access
            credentials, and approvals at defined project milestones. Delays caused by client-side inaction
            may impact project timelines and deliverable schedules. ZENSOL will not be liable for missed
            deadlines attributable to client delays.
        </p>

        <p><strong>6.3 Revision and Approval</strong></p>
        <p>
            Project revisions, scope changes, and feature additions beyond the original agreement may be
            subject to additional cost and timeline adjustments. Any changes to a project scope must be
            agreed upon in writing by both parties before execution.
        </p>
    </div>

    {{-- 7. Payments --}}
    <div class="policy-section">
        <h2 class="section-heading">7. Payments and Billing</h2>
        <p>
            All payment terms, rates, milestones, and billing schedules are outlined in the individual Service
            Agreement or proposal accepted by the client. General payment conditions include:
        </p>
        <ul>
            <li>An initial deposit or milestone payment is typically required before work commences</li>
            <li>Invoices are due within the timeframe specified in the Service Agreement</li>
            <li>Late payments may be subject to interest charges as specified in the agreement</li>
            <li>ZENSOL reserves the right to pause or suspend work on a project in the event of overdue payment</li>
            <li>Refunds are subject to the terms outlined in the specific Service Agreement and are governed by our Refund Policy</li>
        </ul>
        <p>All prices are quoted in United States Dollars (USD) unless otherwise specified in the project agreement.</p>
    </div>

    {{-- 8. Confidentiality --}}
    <div class="policy-section">
        <h2 class="section-heading">8. Confidentiality</h2>
        <p>
            Both ZENSOL Global Technologies and its clients acknowledge that, in the course of a professional
            engagement, each party may be exposed to proprietary, sensitive, or commercially valuable information
            belonging to the other. Both parties agree to:
        </p>
        <ul>
            <li>Keep all confidential information strictly private and protected from unauthorized disclosure</li>
            <li>Use confidential information solely for the purposes of fulfilling the agreed-upon services</li>
            <li>Not share, reproduce, or transfer confidential information to any third party without prior written consent</li>
            <li>Maintain these obligations during the term of the project and for a period of two (2) years following its conclusion</li>
        </ul>
        <p>
            These confidentiality obligations do not apply to information that becomes publicly available through
            no fault of the receiving party, was already known before disclosure, or is required to be disclosed
            by law.
        </p>
    </div>

    {{-- 9. Third-Party --}}
    <div class="policy-section">
        <h2 class="section-heading">9. Third-Party Services and Links</h2>
        <p>
            Our website may reference, integrate with, or link to third-party platforms, tools, and services,
            including Google Ads, social media networks, analytics providers, and payment processors. ZENSOL
            does not control and is not responsible for the content, privacy practices, or terms of any
            third-party service.
        </p>
        <p>
            Your use of any third-party service linked from or integrated with our website is governed by that
            service's own terms and privacy policy. We encourage you to review those documents before providing
            personal or financial information to any third-party platform.
        </p>
    </div>

    {{-- 10. Disclaimer --}}
    <div class="policy-section">
        <h2 class="section-heading">10. Disclaimer of Warranties</h2>
        <p>
            Our website and services are provided on an "as is" and "as available" basis. ZENSOL Global
            Technologies makes no representations or warranties of any kind, whether express, implied, or
            statutory, regarding the website or our services, including but not limited to implied warranties
            of merchantability, fitness for a particular purpose, accuracy, or non-infringement.
        </p>
        <p>
            We do not warrant that the website will be continuously available, error-free, or free from harmful
            components. We do not guarantee specific business outcomes, revenue growth, search ranking positions,
            or other performance metrics as a result of our services, although we commit to applying our full
            expertise and best efforts toward your defined goals.
        </p>
    </div>

    {{-- 11. Limitation of Liability --}}
    <div class="policy-section">
        <h2 class="section-heading">11. Limitation of Liability</h2>
        <p>
            To the fullest extent permitted by applicable law, ZENSOL Global Technologies LLC, its founders,
            directors, employees, contractors, and affiliates shall not be liable for any indirect, incidental,
            consequential, punitive, or special damages arising out of or related to your use of our website
            or services, even if we have been advised of the possibility of such damages.
        </p>
        <p>
            This includes, without limitation, any loss of revenue, loss of profits, loss of data, loss of
            business opportunity, or reputational harm. In all cases where liability is established, our total
            aggregate liability shall not exceed the total fees paid by you to ZENSOL in the sixty (60) days
            immediately preceding the event giving rise to the claim.
        </p>
    </div>

    {{-- 12. Indemnification --}}
    <div class="policy-section">
        <h2 class="section-heading">12. Indemnification</h2>
        <p>
            You agree to indemnify, defend, and hold harmless ZENSOL Global Technologies LLC and its officers,
            directors, employees, agents, and contractors from any claims, liabilities, damages, costs, or
            legal fees arising from:
        </p>
        <ul>
            <li>Your violation of these Terms and Conditions</li>
            <li>Your use of our website or services in an unlawful or unauthorized manner</li>
            <li>Any content or materials you submit or transmit through our website</li>
            <li>Your infringement of any third party's intellectual property, privacy, or other legal rights</li>
        </ul>
    </div>

    {{-- 13. Dispute Resolution --}}
    <div class="policy-section">
        <h2 class="section-heading">13. Dispute Resolution and Governing Law</h2>
        <p>
            These Terms and any disputes arising from them shall be governed by and construed in accordance
            with the laws of the State of Delaware, United States, without regard to conflict of law principles.
        </p>
        <p>
            In the event of a dispute, both parties agree to first attempt resolution through good-faith
            negotiation. If a resolution cannot be reached within thirty (30) days, disputes will be submitted
            to binding arbitration in Delaware, United States, under the rules of the American Arbitration
            Association. Both parties waive their right to a jury trial in any dispute related to this Agreement.
        </p>
        <p>
            Notwithstanding the above, either party may seek injunctive or equitable relief from a court of
            competent jurisdiction to protect intellectual property rights or prevent irreparable harm.
        </p>
    </div>

    {{-- 14. Severability --}}
    <div class="policy-section">
        <h2 class="section-heading">14. Severability</h2>
        <p>
            If any provision of these Terms is found to be unlawful, void, or unenforceable by a court of
            competent jurisdiction, that provision will be deemed severable from the remaining Terms and will
            not affect the validity or enforceability of the remaining provisions. The Agreement shall continue
            in full force and effect as modified.
        </p>
    </div>

    {{-- 15. Entire Agreement --}}
    <div class="policy-section">
        <h2 class="section-heading">15. Entire Agreement</h2>
        <p>
            These Terms, together with any applicable Service Agreement, Statement of Work, Non-Disclosure
            Agreement, or other written contract executed between the parties, constitute the entire agreement
            between you and ZENSOL Global Technologies LLC with respect to your use of our website and services.
            They supersede all prior discussions, representations, and agreements, whether written or verbal,
            on the same subject matter.
        </p>
    </div>

    {{-- 16. Amendments --}}
    <div class="policy-section">
        <h2 class="section-heading">16. Amendments</h2>
        <p>
            We reserve the right to modify these Terms at any time. Any changes will take effect immediately
            upon posting to our website. We will indicate the date of the most recent revision at the top of
            this page. For material changes, we may also notify active clients directly via email. Your
            continued use of our website or services after any revision constitutes your acceptance of the
            updated Terms.
        </p>
    </div>

    {{-- 17. Contact --}}
    <div class="policy-section">
        <h2 class="section-heading">17. Contact Information</h2>
        <p>For any questions, clarifications, or concerns about these Terms and Conditions, please contact us:</p>
        <div class="contact-info">
            <strong>ZENSOL Global Technologies LLC</strong>
            16192 Coastal Highway, Lewes, DE 19958, Sussex County, United States<br>
            Email: <a href="mailto:sales@zensoltech.com">sales@zensoltech.com</a><br>
            Phone: <a href="tel:+12088046204">+1 208-804-6204</a><br>
            Website: <a href="https://www.zensoltech.com" target="_blank" rel="noopener">www.zensoltech.com</a>
        </div>
    </div>

</div>

<!-- Chat Button -->
     @include('frontend.layouts.chatbot')

@endsection