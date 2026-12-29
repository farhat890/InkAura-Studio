@extends('layouts.app')

@section('title', 'AI Aura Studio - Design Your Calligraphy')

@section('content')
<section class="ia-page-hero-band">
    <div class="container text-center">
        <div class="section-eyebrow">✦ AI AURA CUSTOM CALLIGRAPHY STUDIO ✦</div>
        <h1 class="section-title">Design Your <span class="gold-italic">Perfect Piece</span></h1>
        <p class="section-subtitle mx-auto">Tell AI Aura what you want in English, Urdu, Roman Urdu, or Arabic. Aura detects InkAura's signature calligraphy style, generates a preview, and sends your approved design for handmade crafting.</p>
    </div>
</section>

<section style="padding:40px 0 60px;background:transparent;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);border-radius:16px;height:660px;display:flex;flex-direction:column;box-shadow:var(--card-shadow);overflow:hidden;">
                    <div style="padding:18px 22px;background:rgba(13,28,22,0.94);border-bottom:1px solid var(--gold-border);display:flex;align-items:center;gap:14px;">
                        <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#0D5E46,#E5B95C);display:flex;align-items:center;justify-content:center;color:#fff;">
                            <i class="fas fa-wand-magic-sparkles"></i>
                        </div>
                        <div>
                            <div style="font-family:var(--font-display);font-size:1.3rem;font-weight:700;color:#FFFFFF;">AI Aura Assistant</div>
                            <div style="font-size:.75rem;color:#6EE7B7;font-weight:600;"><i class="fas fa-circle" style="font-size:.5rem;"></i> Online · Handwriting &amp; Script Engine</div>
                        </div>
                    </div>

                    <div id="chatMessages" style="flex:1;padding:20px;overflow-y:auto;background:rgba(6,11,9,0.78);">
                        <div style="margin-bottom:16px;">
                            <div style="background:rgba(14,28,23,0.94);border:1px solid var(--gold-border);padding:16px 18px;border-radius:14px 14px 14px 4px;max-width:92%;color:#F8F4EA;font-size:.92rem;line-height:1.7;">
                                <strong style="color:#F4CE6A;">Assalam-o-Alaikum!</strong> 🌙<br>
                                Main <strong>AI Aura</strong> hoon. Apni pasand ki language mein batayein ke kya likhwana hai (Arabic Ayat, Urdu poetry, ya English/Arabic name) aur kaunse colors pasand hain.<br><br>
                                <strong style="color:#F4CE6A;">Example:</strong> <em>“Ya Allah gold ink mein emerald background par likh do.”</em>
                            </div>
                        </div>
                    </div>

                    <form id="chatForm" style="padding:14px;background:rgba(11,22,18,0.96);border-top:1px solid var(--gold-border);" onsubmit="event.preventDefault();sendMessage();">
                        <div style="display:flex;gap:10px;">
                            <input type="text" id="chatInput" placeholder="Describe your calligraphy in English, Urdu, or Roman Urdu..." autocomplete="off"
                                   style="min-width:0;flex:1;padding:13px 16px;background:rgba(6,11,9,0.94);border:1px solid var(--gold-border);border-radius:10px;color:#FFFFFF;outline:none;font-size:.92rem;">
                            <button id="sendButton" type="submit" class="btn-gold" style="padding:13px 22px;" aria-label="Send message">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);border-radius:16px;height:660px;display:flex;flex-direction:column;box-shadow:var(--card-shadow);overflow:hidden;">
                    <div style="padding:18px 22px;background:rgba(13,28,22,0.94);border-bottom:1px solid var(--gold-border);">
                        <div style="font-family:var(--font-display);color:#F4CE6A;font-size:1.25rem;font-weight:700;"><i class="fas fa-eye me-1"></i> DESIGN PREVIEW</div>
                        <div style="color:#CFC7B7;font-size:.78rem;">Your generated calligraphy preview and specs appear here.</div>
                    </div>

                    <div id="designPreview" aria-live="polite" style="flex:1;min-height:0;display:flex;align-items:center;justify-content:center;padding:20px;overflow:auto;background:rgba(6,11,9,0.78);">
                        <div style="text-align:center;max-width:80%;">
                            <i class="fas fa-pen-nib" style="font-size:3rem;color:#E5B95C;opacity:.65;"></i>
                            <h4 style="color:#FFFFFF;margin-top:16px;font-family:var(--font-display);font-weight:700;">Your Design Awaits</h4>
                            <p style="color:#CFC7B7;line-height:1.7;font-size:.9rem;">Start chatting with AI Aura or click a Quick Start chip below to generate your preview.</p>
                        </div>
                    </div>

                    <div style="padding:16px;background:rgba(11,22,18,0.96);border-top:1px solid var(--gold-border);">
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" onclick="generateAnother()" class="btn-outline-gold w-100" style="padding:11px;font-size:.72rem;">
                                    <i class="fas fa-sync"></i> VARIATION
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" onclick="approveDesign()" class="btn-outline-gold w-100" style="padding:11px;font-size:.72rem;">
                                    <i class="fas fa-check"></i> APPROVE
                                </button>
                            </div>
                        </div>
                        <button type="button" id="orderHandmadeBtn" onclick="orderArtwork()" class="btn-gold w-100 mt-2" style="padding:13px;font-size:.76rem;">
                            <i class="fas fa-hand-holding-heart"></i> ORDER AS HANDMADE ART
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 p-4" style="background:rgba(9,17,14,0.90);backdrop-filter:blur(14px);border:1px solid var(--gold-border);border-radius:16px;">
            <h5 style="font-family:var(--font-display);color:#F4CE6A;font-weight:700;margin-bottom:14px;"><i class="fas fa-bolt me-1"></i> QUICK START PROMPTS</h5>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="filter-chip" onclick="quickFill('Create Arabic calligraphy of Bismillah in bright gold ink on emerald canvas.')">Bismillah (Emerald &amp; Gold)</button>
                <button type="button" class="filter-chip" onclick="quickFill('Create Ayat-ul-Kursi in Khat-e-Sulus with bright gold ink on an emerald black background.')">Ayat-ul-Kursi</button>
                <button type="button" class="filter-chip" onclick="quickFill('Create the exact name Farhat in bright gold ink on black emerald luxury canvas.')">Custom Name</button>
                <button type="button" class="filter-chip" onclick="quickFill('Ya Allah gold ink mein deep emerald background par likho')">Ya Allah (Arabic)</button>
                <button type="button" class="filter-chip" onclick="quickFill('Create Sabr &amp; Shukr in gold ink on a colorful emerald canvas.')">Colorful Sabr Quote</button>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let currentPreview = null;
let isSendingMessage = false;

function appendChatMessage(message, type = 'assistant') {
    const messagesDiv = document.getElementById('chatMessages');
    const outer = document.createElement('div');
    outer.style.marginBottom = '14px';
    outer.style.textAlign = type === 'user' ? 'right' : 'left';
    const bubble = document.createElement('div');
    bubble.style.cssText = type === 'user'
        ? 'background:linear-gradient(135deg,#0D5E46,#C9912E);color:#FFFFFF;padding:13px 17px;border-radius:14px 14px 4px 14px;display:inline-block;max-width:90%;text-align:left;font-size:.9rem;'
        : 'background:rgba(14,28,23,0.95);border:1px solid rgba(229,185,92,0.34);color:#F8F4EA;padding:14px 17px;border-radius:14px 14px 14px 4px;display:inline-block;max-width:90%;font-size:.9rem;';
    bubble.style.whiteSpace = 'pre-wrap';
    bubble.style.overflowWrap = 'anywhere';
    bubble.textContent = message;
    outer.appendChild(bubble);
    messagesDiv.appendChild(outer);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
    return outer;
}

async function sendMessage() {
    if (isSendingMessage) return;
    const input = document.getElementById('chatInput');
    const sendButton = document.getElementById('sendButton');
    const message = input.value.trim();
    if (!message) return;

    isSendingMessage = true;
    sendButton.disabled = true;
    input.value = '';
    appendChatMessage(message, 'user');
    const typing = appendChatMessage('Aura is creating your calligraphy preview…', 'assistant');

    try {
        const response = await fetch(@json(route('ai.chat')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({ message })
        });
        const data = await response.json();
        typing.remove();
        appendChatMessage(data.message || 'Done!', 'assistant');
        if (data.preview_ready && data.preview) {
            currentPreview = data.preview;
            showPreview(data.preview);
        }
    } catch (error) {
        typing.remove();
        appendChatMessage('Preview error: ' + (error.message || 'Please try again.'), 'assistant');
    } finally {
        isSendingMessage = false;
        sendButton.disabled = false;
        input.focus();
    }
}

function showPreview(design) {
    const preview = document.getElementById('designPreview');
    preview.replaceChildren();
    const card = document.createElement('div');
    card.style.cssText = 'width:100%;max-width:520px;display:flex;flex-direction:column;align-items:center;gap:12px;padding:14px;background:rgba(12,24,19,0.95);border:1px solid rgba(229,185,92,0.42);border-radius:12px;text-align:center;';

    if (design.image_url) {
        const img = document.createElement('img');
        img.src = design.image_url;
        img.alt = 'AI Aura Calligraphy Preview';
        img.style.cssText = 'display:block;width:100%;max-height:335px;object-fit:contain;border-radius:8px;box-shadow:0 10px 28px rgba(0,0,0,0.45);';
        card.appendChild(img);
    }

    const meta = document.createElement('div');
    meta.style.cssText = 'color:#F4CE6A;font-size:.82rem;font-weight:600;';
    meta.textContent = [design.language, design.script, design.ink_color, design.background_color, design.material, design.size].filter(Boolean).join(' • ');
    card.appendChild(meta);

    preview.appendChild(card);
}

function generateAnother() {
    if (!currentPreview) return alert('Please generate a design with Aura first.');
    document.getElementById('chatInput').value = 'Create another variation of "' + (currentPreview.text || '') + '" in ' + (currentPreview.ink_color || 'gold ink') + '.';
    sendMessage();
}

function approveDesign() {
    if (!currentPreview) return alert('Please generate a preview first.');
    appendChatMessage('✅ Design approved! Click "ORDER AS HANDMADE ART" to send this exact piece to our Owner Artist.', 'assistant');
}

async function orderArtwork() {
    if (!currentPreview) return alert('Please generate a design preview first.');
    const notes = prompt('Any special notes for the handmade artist (optional)?', 'Please craft this in InkAura signature handwriting style.');
    if (notes === null) return;

    const btn = document.getElementById('orderHandmadeBtn');
    btn.disabled = true;
    try {
        const res = await fetch(@json(route('ai.order')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({
                design_text: currentPreview.text || 'Custom Calligraphy',
                language: currentPreview.language || 'Arabic',
                script: currentPreview.script || 'Khat-e-Sulus',
                ink_color: currentPreview.ink_color || 'Gold ink',
                background_color: currentPreview.background_color || 'White luxury canvas',
                material: currentPreview.material || 'canvas',
                size: currentPreview.size || '12 x 16 inches',
                style: currentPreview.style || '',
                generated_image_url: currentPreview.image_url || '',
                customer_notes: notes
            })
        });
        const data = await res.json();
        appendChatMessage('🎉 ' + (data.message || 'Handmade order submitted!'), 'assistant');
    } catch (e) {
        alert('Could not submit order right now.');
    } finally {
        btn.disabled = false;
    }
}

function quickFill(text) {
    document.getElementById('chatInput').value = text;
    sendMessage();
}
</script>
@endpush
