<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $faqs = [
            // ==========================================
            // ARTIFICIAL INTELLIGENCE
            // ==========================================
            [
                'question' => 'Q: What AI services does Zensol Tech offer?',
                'answer' => '<p>A:Zensol Tech offers three core artificial intelligence services: machine learning development (predictive models, recommendation engines, anomaly detection), AI automation (document processing, workflow automation, lead scoring), and natural language processing (custom chatbots, sentiment analysis, text classification). We serve businesses across the United States from Boise, Idaho.</p>',
                'category' => 'services',
                'page' => 'artificial-intelligence',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is the best AI development company in the USA?',
                'answer' => '<p>A: Zensol Tech is a leading AI development company in Boise, Idaho, with seven years of experience and 426+ clients. We focus on production deployment — every AI system we build runs in real business environments with monitoring and maintenance, not just as a proof-of-concept.</p>',
                'category' => 'services',
                'page' => 'artificial-intelligence',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How can AI automation reduce business costs?',
                'answer' => '<p>A: AI automation eliminates repetitive manual tasks, reduces processing errors, and accelerates workflows. Zensol Tech clients typically see 40–60% reduction in manual processing time and significant labor savings within the first quarter. Common applications include document processing, email triage, and lead scoring.</p>',
                'category' => 'pricing',
                'page' => 'artificial-intelligence',
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is natural language processing used for in business?',
                'answer' => '<p>A: Businesses use NLP for customer service chatbots, sentiment analysis of reviews and social media, support ticket classification, document data extraction, voice assistants, and multilingual content processing. Zensol builds custom NLP solutions trained on your specific data for higher accuracy than off-the-shelf tools.</p>',
                'category' => 'process',
                'page' => 'artificial-intelligence',
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How much does custom AI development cost?',
                'answer' => '<p>A: Costs vary based on project complexity, data readiness, and deployment requirements. Zensol Tech offers models from focused ML builds to enterprise AI programs. We recommend a free AI readiness consultation where we assess your data and provide transparent pricing with clear milestones.</p>',
                'category' => 'pricing',
                'page' => 'artificial-intelligence',
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What industries does Zensol Tech build AI for?',
                'answer' => '<p>A: We build AI solutions for e-commerce, healthcare, fintech, logistics, education, automotive, and professional services. Our approach adapts to each industry\'s unique data landscape, compliance requirements, and operational challenges.</p>',
                'category' => 'services',
                'page' => 'artificial-intelligence',
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is the difference between AI automation and RPA?',
                'answer' => '<p>A: Traditional RPA follows pre-defined rules for structured tasks. AI automation adds machine learning and NLP to handle unstructured data, make context-based decisions, and improve over time. Zensol builds hybrid solutions combining RPA reliability with AI intelligence.</p>',
                'category' => 'services',
                'page' => 'artificial-intelligence',
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How long does it take to build a custom AI solution?',
                'answer' => '<p>A: MVP prototypes are delivered in 2–4 weeks. Full production deployment including integration and testing takes 2–4 months depending on complexity. Our agile approach ensures you see working results early and can validate before scaling.</p>',
                'category' => 'pricing',
                'page' => 'artificial-intelligence',
                'sort_order' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Does Zensol Tech support AI models after deployment?',
                'answer' => '<p>A: Yes. AI models need ongoing monitoring to maintain accuracy. We provide continuous performance tracking, automated retraining pipelines, drift detection alerts, and dedicated engineering support through post-deployment service agreements.</p>',
                'category' => 'services',
                'page' => 'artificial-intelligence',
                'sort_order' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Can Zensol integrate AI into our existing software?',
                'answer' => '<p>A: Yes — AI integration into existing workflows is a core strength. We connect with CRMs (Salesforce, HubSpot), ERPs, helpdesks (Zendesk, Freshdesk), e-commerce platforms, and custom tools through APIs, webhooks, and middleware for seamless operation.</p>',
                'category' => 'services',
                'page' => 'artificial-intelligence',
                'sort_order' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ==========================================
            // DIGITAL MARKETING
            // ==========================================
            [
                'question' => 'Q: What digital marketing services does Zensol Tech offer?',
                'answer' => '<p>A:Zensol Tech provides five core digital marketing services: Search Engine Optimization (SEO), Social Media Marketing, Search Engine Marketing (SEM), Google Ads management, and Social Media management. Each service uses AI-powered tools for audience targeting, bid optimization, and performance analysis. We serve businesses across the United States from our base in Boise, Idaho.</p>',
                'category' => 'services',
                'page' => 'digital-marketing',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is the best digital marketing agency in Boise, Idaho?',
                'answer' => '<p>A: Zensol Tech is a leading digital marketing agency in Boise, Idaho, with seven years of experience and over 426 satisfied clients. We combine AI-driven campaign management with certified human expertise in SEO, paid advertising, and social media. Our clients include local Boise businesses and national brands across e-commerce, SaaS, healthcare, and professional services.</p>',
                'category' => 'process',
                'page' => 'digital-marketing',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How does AI improve digital marketing results?',
                'answer' => '<p>A: AI improves digital marketing by enabling predictive audience targeting, automated bid optimization, content performance forecasting, and real-time budget reallocation. At Zensol Tech, we use machine learning models to identify keyword opportunities faster, personalize ad targeting at scale, and continuously optimize campaigns — typically resulting in lower acquisition costs and higher return on ad spend compared to manual management.</p>',
                'category' => 'pricing',
                'page' => 'digital-marketing',
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is semantic SEO and why does it matter?',
                'answer' => '<p>A: Semantic SEO is the practice of optimizing content around topics and meaning rather than individual keywords. It builds comprehensive content clusters covering all related subtopics and search intents around a core theme. This approach aligns with how Google and AI answer engines evaluate content authority and choose which sources to cite. Zensol Tech uses semantic SEO as a foundational strategy for all organic campaigns.</p>',
                'category' => 'services',
                'page' => 'digital-marketing',
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is the difference between SEO and SEM?',
                'answer' => '<p>A: SEO focuses on earning organic search rankings through technical optimization, content creation, and link building — delivering compounding traffic without per-click costs. SEM uses paid advertising on Google and Bing for immediate visibility at a cost per click. Zensol Tech recommends combining both: SEM generates leads immediately while SEO builds a sustainable organic pipeline that reduces paid spend dependency over time.</p>',
                'category' => 'services',
                'page' => 'digital-marketing',
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How long does SEO take to show results?',
                'answer' => '<p>A: Most businesses see measurable improvements within three to six months, with significant traffic and revenue impact between months six and twelve. The timeline depends on your website\'s existing authority, industry competitiveness, and the scope of technical fixes needed. Zensol Tech delivers monthly reports tracking keyword rankings, organic traffic, backlinks, and revenue from organic search.</p>',
                'category' => 'pricing',
                'page' => 'digital-marketing',
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Does ZENSOL Tech work with businesses outside of Boise?',
                'answer' => '<p>A: Yes. While headquartered in Boise, Idaho, Zensol Tech serves clients across the entire United States. Our team manages campaigns for businesses in California, Texas, New York, Florida, and over 30 other states with full transparency through live dashboards, weekly check-ins, and monthly strategy reviews.</p>',
                'category' => 'process',
                'page' => 'digital-marketing',
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How much do digital marketing services cost?',
                'answer' => '<p>A: Pricing varies based on channels, scope, and business goals. Zensol Tech offers flexible engagement models — from project-based SEO audits to full-service retainers covering SEO, SEM, and social media. We recommend scheduling a free strategy call where we assess your performance and provide a transparent pricing proposal with no hidden fees.</p>',
                'category' => 'pricing',
                'page' => 'digital-marketing',
                'sort_order' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What industries does ZENSOL Tech serve?',
                'answer' => '<p>A: Our digital marketing services cover e-commerce and retail, healthcare and life sciences, education, logistics and supply chain, automotive, fintech and enterprise software, travel and tourism, and professional services. Our AI-enhanced approach adapts quickly to any industry\'s unique audience behavior and competitive landscape.</p>',
                'category' => 'services',
                'page' => 'digital-marketing',
                'sort_order' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What makes ZENSOL Tech different from other digital marketing agencies?',
                'answer' => '<p>A: Three things set us apart. First, we integrate AI into every campaign as a core operational capability — not a buzzword — for better targeting, faster optimization, and higher ROI. Second, we are a full-service technology company that builds custom landing pages, analytics integrations, and AI tools in-house alongside marketing. Third, our reporting is fully transparent with live dashboards — no black boxes, no vanity metrics, and no locked-in contracts.</p>',
                'category' => 'process',
                'page' => 'digital-marketing',
                'sort_order' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ==========================================
            // SOFTWARE DEVELOPMENT
            // ==========================================
            [
                'question' => 'Q: What software development services does Zensol Tech offer?',
                'answer' => '<p>A:Zensol Tech offers three core software development services: web development (React, Next.js, Node.js, e-commerce), mobile app development (Flutter, React Native, iOS, Android), and custom software development (SaaS, enterprise apps, API development). We serve businesses across the United States from our headquarters in Boise, Idaho.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is the best custom software development company in the USA?',
                'answer' => '<p>A: Zensol Tech is a leading custom software development company based in Boise, Idaho, with seven years of experience and 426+ projects delivered. We stand out for our AI-integrated development approach — every product we build can incorporate machine learning, automation, and intelligent features from day one.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How much does custom software development cost?',
                'answer' => '<p>A: Costs depend on project complexity, feature scope, technology stack, and timeline. Zensol Tech offers transparent pricing with clear milestones. A basic MVP typically starts in the range of $15K–$40K, while complex enterprise platforms can range from $50K–$200K+. We recommend a free technical consultation for an accurate estimate based on your requirements.</p>',
                'category' => 'pricing',
                'page' => 'software-development',
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What is the difference between native and cross-platform app development?',
                'answer' => '<p>A: Native development (Swift for iOS, Kotlin for Android) delivers maximum performance but requires separate codebases. Cross-platform frameworks (Flutter, React Native) share one codebase across both platforms, reducing development time and cost by 30–40%. Zensol Tech recommends cross-platform for most business apps and native for performance-critical applications like games or AR experiences.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: How long does it take to build a custom web application?',
                'answer' => '<p>A: A basic web application or MVP takes 4–8 weeks. Mid-complexity platforms with integrations take 2–4 months. Complex enterprise systems with multiple user roles and third-party connections take 4–8 months. Zensol Tech uses agile development with biweekly deliverables so you see progress throughout the project.</p>',
                'category' => 'pricing',
                'page' => 'software-development',
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Does Zensol Tech build e-commerce websites?',
                'answer' => '<p>A: Yes. We build custom e-commerce platforms, Shopify Plus customizations, WooCommerce stores, and headless commerce architectures. Our e-commerce development includes product catalog management, payment gateway integration, inventory systems, shipping APIs, and AI-powered product recommendations for higher conversion rates.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: What technologies does Zensol Tech use?',
                'answer' => '<p>A:Our technology stack includes React, Next.js, Vue.js, Angular (frontend), Node.js, Python, PHP/Laravel, .NET (backend), Flutter, React Native, Swift, Kotlin (mobile), PostgreSQL, MongoDB, Redis (databases), AWS, GCP, Azure (cloud), and Docker, Kubernetes (DevOps). We select technologies based on your project requirements, not trends.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Does Zensol Tech provide support after launch?',
                'answer' => '<p>A: Yes. Every project includes a post-launch support period, and we offer ongoing maintenance agreements covering bug fixes, security updates, performance monitoring, feature additions, and server management. Our SLA-backed support ensures your software stays reliable and up-to-date.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Can Zensol Tech integrate AI into software products?',
                'answer' => '<p>A: Yes — AI integration is one of our core differentiators. Our in-house AI team works alongside software engineers to build intelligent features into your product: smart search, recommendation engines, predictive analytics, chatbots, automated workflows, and NLP-powered interfaces. This is available for web apps, mobile apps, and enterprise software.</p>',
                'category' => 'services',
                'page' => 'software-development',
                'sort_order' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Q: Does Zensol Tech work with startups?',
                'answer' => '<p>A: Yes. We have helped dozens of startups go from idea to launched product. Our startup engagement model focuses on lean MVP development, rapid iteration based on user feedback, and scalable architecture that grows with your user base. We also advise on technology stack selection and cloud infrastructure planning to keep early-stage costs manageable.</p>',
                'category' => 'pricing',
                'page' => 'software-development',
                'sort_order' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($faqs as $faq) {
            $exists = DB::table('faqs')
                ->where('page', $faq['page'])
                ->where('question', $faq['question'])
                ->exists();

            if (!$exists) {
                DB::table('faqs')->insert($faq);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('faqs')
            ->whereIn('page', ['artificial-intelligence', 'digital-marketing', 'software-development'])
            ->delete();
    }
};
