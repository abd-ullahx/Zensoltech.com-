{{-- ============================================================
     CHATBOT WIDGET PARTIAL
     Location: resources/views/frontend/partials/chatbot.blade.php
     Include in: resources/views/frontend/layouts/app.blade.php
     Add this line just before </body>:  @include('frontend.partials.chatbot')
     ============================================================ --}}

{{-- ===== CHATBOT HTML ===== --}}

{{-- Toggle Button --}}
<button class="zs-chat-toggle" id="zsChatToggle" aria-label="Open chat">
    <i class="bi bi-chat-dots-fill" id="zsToggleIcon"></i>
</button>

{{-- Chat Window --}}
<div class="zs-chat-window" id="zsChatWindow" aria-hidden="true">

    {{-- Header --}}
    <div class="zs-chat-header">
        <div class="zs-avatar">
            <i class="bi bi-robot"></i>
        </div>
        <div class="zs-header-text">
            <span class="zs-name">ZENSOL AI Assistant</span>
            <span class="zs-status">&#9679; Online</span>
        </div>
        <button class="zs-close-btn" id="zsChatClose" aria-label="Close chat">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Messages --}}
    <div class="zs-messages" id="zsMessages">
        <div class="zs-msg zs-bot">
            <div class="zs-bubble">
            Hi! I'm the ZENSOL AI assistant.

Ask me anything about our services, or tap a question below to get started.
            </div>
        </div>
    </div>

    {{-- Quick Question Chips --}}
    <div class="zs-chips" id="zsChips">
        <button class="zs-chip" onclick="zsAsk(this, 'What services do you offer?')">What services do you offer?</button>
        <button class="zs-chip" onclick="zsAsk(this, 'How can AI help my business?')">How can AI help my business?</button>
        <button class="zs-chip" onclick="zsAsk(this, 'What is your development process?')">What is your development process?</button>
        <button class="zs-chip" onclick="zsAsk(this, 'Can you scale my existing app?')">Can you scale my existing app?</button>
        <button class="zs-chip zs-chip-cta" onclick="zsAsk(this, 'Start a project with Zensol')">Start a project 🚀</button>
    </div>

</div>




<style>
/* --- Toggle Button --- */
.zs-chat-toggle {
    position: fixed;
    bottom: 28px;
    right: 28px;
    z-index: 9999;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #1DC9A9;
    border: none;
    color: #fff;
    font-size: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 6px 24px rgba(29, 201, 169, 0.45);
    transition: transform 0.2s ease, background 0.2s ease;
}
.zs-chat-toggle:hover {
    background: #17b096;
    transform: scale(1.08);
}

/* --- Chat Window --- */
.zs-chat-window {
    position: fixed;
    bottom: 100px;
    right: 28px;
    z-index: 9998;
    width: 360px;
    max-width: calc(100vw - 40px);
    height: 500px; /* 520px */
    max-height: calc(100vh - 120px);
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 12px 48px rgba(0, 0, 0, 0.18);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    opacity: 0;
    pointer-events: none;
    transform: translateY(16px) scale(0.97);
    transition: opacity 0.25s ease, transform 0.25s ease;
}
.zs-chat-window.zs-open {
    opacity: 1;
    pointer-events: all;
    transform: translateY(0) scale(1);
}

/* --- Header --- */
.zs-chat-header {
    background: linear-gradient(135deg, #1DC9A9 0%, #0fa887 100%);
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}
.zs-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #fff;
    flex-shrink: 0;
}
.zs-header-text {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.zs-name {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    line-height: 1.3;
}
.zs-status {
    font-size: 11.5px;
    color: rgba(255, 255, 255, 0.85);
}
.zs-close-btn {
    background: none;
    border: none;
    color: rgba(255, 255, 255, 0.85);
    font-size: 16px;
    cursor: pointer;
    padding: 4px;
    line-height: 1;
    border-radius: 6px;
    transition: background 0.15s;
}
.zs-close-btn:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
}

/* --- Messages Area --- */
.zs-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #f8fffe;
    min-height: 0;
}
.zs-msg {
    display: flex;
    flex-direction: column;
    max-width: 90%;
}
.zs-msg.zs-bot { align-self: flex-start; }
.zs-msg.zs-user { align-self: flex-end; }

.zs-bubble {
    padding: 10px 14px;
    border-radius: 16px;
    font-size: 13.5px;
    line-height: 1.6;
    white-space: pre-wrap;
}
.zs-msg.zs-bot .zs-bubble {
    background: #fff;
    color: #1a1a1a;
    border-bottom-left-radius: 4px;
    border: 1px solid #e5e7eb;
}
.zs-msg.zs-user .zs-bubble {
    background: #1DC9A9;
    color: #fff;
    border-bottom-right-radius: 4px;
}

/* Typing Indicator */
.zs-typing-wrap {
    display: flex;
    gap: 5px;
    padding: 10px 14px;
    background: #fff;
    border-radius: 16px;
    border-bottom-left-radius: 4px;
    border: 1px solid #e5e7eb;
    width: fit-content;
}
.zs-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #adb5bd;
    animation: zsBounce 1.2s infinite;
}
.zs-dot:nth-child(2) { animation-delay: 0.2s; }
.zs-dot:nth-child(3) { animation-delay: 0.4s; }
@keyframes zsBounce {
    0%, 60%, 100% { transform: translateY(0); }
    30%            { transform: translateY(-6px); }
}

/* CTA Button inside bot reply */
.zs-cta-btn {
    margin-top: 10px;
    display: inline-block;
    background: #1DC9A9;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 18px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.2s;
}
.zs-cta-btn:hover {
    background: #17b096;
    color: #fff;
    text-decoration: none;
}

/* --- Chips Area --- */
.zs-chips {
    padding: 10px 12px 14px;
    border-top: 1px solid #f0f0f0;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    background: #fff;
    flex-shrink: 0;
}
.zs-chip {
    font-size: 12px;
    padding: 6px 12px;
    border-radius: 20px;
    border: 1.5px solid #1DC9A9;
    color: #1DC9A9;
    background: transparent;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap;
}
.zs-chip:hover {
    background: #1DC9A9;
    color: #fff;
}
.zs-chip:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}
.zs-chip-cta {
    background: #1DC9A9;
    color: #fff;
    font-weight: 600;
}
.zs-chip-cta:hover {
    background: #17b096;
    color: #fff;
}

/* --- Mobile Responsive --- */
@media (max-width: 480px) {
    .zs-chat-window {
        right: 12px;
        bottom: 90px;
        width: calc(100vw - 24px);
        height: 480px;
        max-height: calc(100vh - 110px);
    }
    .zs-chat-toggle {
        right: 16px;
        bottom: 20px;
    }
}
</style>


{{-- ===== CHATBOT JAVASCRIPT ===== --}}

<script>
(function () {

    // ── Q&A Data ──────────────────────────────────────────────
    const zsQA = {
        'What services do you offer?':
            'We provide end-to-end digital transformation:\n\n' +
            '• AI & Automation Systems\n' +
            '• Flutter Mobile Apps (iOS & Android)\n' +
            '• Scalable Web Platforms\n' +
            '• SEO & Digital Marketing\n' +
            '• Custom SaaS Products',

        'How can AI help my business?':
            'Our AI solutions can:\n\n' +
            '• Automate up to 60% of manual workflows\n' +
            '• Predict customer behavior & churn\n' +
            '• Provide 24/7 intelligent support bots\n' +
            '• Generate real-time business insights\n\n' +
            'Most clients see ROI within the first 90 days.',

        'What is your development process?':
            'Our 5-step process:\n\n' +
            '🎯 Discover — understand your goals\n' +
            '📐 Plan — architecture & roadmap\n' +
            '⚡ Build — rapid agile sprints\n' +
            '🚀 Launch — deploy & go live\n' +
            '📈 Grow — optimize & scale\n\n' +
            'Most MVPs are delivered in 4–8 weeks.',

        'Can you scale my existing app?':
            'Absolutely. We specialize in:\n\n' +
            '• Legacy code audits & refactoring\n' +
            '• Cloud migrations (AWS, Firebase)\n' +
            '• Performance optimization\n' +
            '• Adding new features to existing apps\n\n' +
            "We've scaled apps to 100k+ users without downtime.",

        'Start a project with Zensol':
            "Awesome! Let's build something great together. 🚀\n\n" +
            "Fill out our contact form and we'll get back to you within 24 hours with a free strategy session.",
    };

    // ── DOM References ────────────────────────────────────────
    const zsWindow = document.getElementById('zsChatWindow');
    const zsToggle = document.getElementById('zsChatToggle');
    const zsClose  = document.getElementById('zsChatClose');
    const zsIcon   = document.getElementById('zsToggleIcon');
    const zsMsgs   = document.getElementById('zsMessages');
    const zsChips  = document.getElementById('zsChips');

    // ── Open / Close ──────────────────────────────────────────
    zsToggle.addEventListener('click', function () {
        const isOpen = zsWindow.classList.toggle('zs-open');
        zsIcon.className  = isOpen ? 'bi bi-x-lg' : 'bi bi-chat-dots-fill';
        zsWindow.setAttribute('aria-hidden', String(!isOpen));
    });

    zsClose.addEventListener('click', function () {
        zsWindow.classList.remove('zs-open');
        zsIcon.className = 'bi bi-chat-dots-fill';
        zsWindow.setAttribute('aria-hidden', 'true');
    });

    // ── Add Message Bubble ────────────────────────────────────
    function zsAddMsg(text, side, showCta) {
        const wrap = document.createElement('div');
        wrap.className = 'zs-msg zs-' + side;

        const bub = document.createElement('div');
        bub.className = 'zs-bubble';
        bub.textContent = text;
        wrap.appendChild(bub);

        if (showCta) {
            const btn = document.createElement('a');
            btn.href      = "{{ route('contact') }}";
            btn.className = 'zs-cta-btn';
            btn.textContent = "Let's Work Together →";
            wrap.appendChild(btn);
        }

        zsMsgs.appendChild(wrap);
        zsMsgs.scrollTop = zsMsgs.scrollHeight;
    }

    // ── Typing Indicator ──────────────────────────────────────
    function zsShowTyping() {
        const wrap = document.createElement('div');
        wrap.className = 'zs-msg zs-bot';
        wrap.id = 'zsTyping';
        wrap.innerHTML =
            '<div class="zs-typing-wrap">' +
                '<div class="zs-dot"></div>' +
                '<div class="zs-dot"></div>' +
                '<div class="zs-dot"></div>' +
            '</div>';
        zsMsgs.appendChild(wrap);
        zsMsgs.scrollTop = zsMsgs.scrollHeight;
    }

    // ── Handle Chip Click (global so onclick="" works) ────────
    window.zsAsk = function (btn, question) {
        // Disable all chips while replying
        zsChips.querySelectorAll('.zs-chip').forEach(function (c) {
            c.disabled = true;
        });

        // Show user bubble
        zsAddMsg(question, 'user', false);

        // Show typing dots
        zsShowTyping();

        // Reply after short delay
        setTimeout(function () {
            const typingEl = document.getElementById('zsTyping');
            if (typingEl) typingEl.remove();

            const isCta = question === 'Start a project with Zensol';
            zsAddMsg(zsQA[question], 'bot', isCta);

            // Re-enable chips
            setTimeout(function () {
                zsChips.querySelectorAll('.zs-chip').forEach(function (c) {
                    c.disabled = false;
                });
            }, 400);
        }, 950);
    };

})();
</script>