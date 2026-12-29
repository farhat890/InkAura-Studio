/* InkAura Studio - Aura AI frontend.
 * Load after the AI Studio markup. Define window.AuraAIConfig in Blade with endpoint + CSRF values.
 */
(() => {
    'use strict';

    const config = window.AuraAIConfig || {};
    const chatUrl = config.chatUrl || '/api/aura/chat';
    const orderUrl = config.orderUrl || '/api/aura/orders';
    let currentPreview = null;
    let requestPending = false;

    const byId = (id) => document.getElementById(id);

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[char]));
    }

    function addChatBubble(text, role = 'assistant', isError = false) {
        const chat = byId('chatMessages');
        if (!chat) return;
        const outer = document.createElement('div');
        outer.style.cssText = `margin-bottom:20px;text-align:${role === 'user' ? 'right' : 'left'};`;
        const bubble = document.createElement('div');
        bubble.style.cssText = role === 'user'
            ? 'display:inline-block;max-width:88%;padding:14px 18px;border-radius:15px 15px 5px 15px;background:#c9a961;color:#09090b;white-space:pre-wrap;overflow-wrap:anywhere;'
            : `display:inline-block;max-width:90%;padding:15px 18px;border-radius:15px 15px 15px 5px;background:var(--bg-secondary,#111);border:1px solid ${isError ? '#f87171' : 'var(--gold-border,#594b2b)'};color:${isError ? '#f87171' : 'var(--text-secondary,#ddd)'};white-space:pre-wrap;overflow-wrap:anywhere;`;
        bubble.textContent = text;
        outer.appendChild(bubble);
        chat.appendChild(outer);
        chat.scrollTop = chat.scrollHeight;
    }

    async function parseResponse(response) {
        const raw = await response.text();
        let data;
        try {
            data = JSON.parse(raw);
        } catch (_) {
            const excerpt = raw.replace(/\s+/g, ' ').slice(0, 180);
            throw new Error(`Server returned non-JSON (HTTP ${response.status}). Check Laravel logs. ${excerpt}`);
        }
        if (!response.ok || data.success === false) {
            throw new Error(data.message || `AI request failed (HTTP ${response.status}).`);
        }
        return data;
    }

    function csrfHeaders() {
        const token = config.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const xsrfCookie = document.cookie.split('; ').find((row) => row.startsWith('XSRF-TOKEN='));
        const xsrfToken = xsrfCookie ? decodeURIComponent(xsrfCookie.split('=').slice(1).join('=')) : '';
        const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
        if (token) headers['X-CSRF-TOKEN'] = token;
        if (xsrfToken) headers['X-XSRF-TOKEN'] = xsrfToken;
        return headers;
    }

    window.sendMessage = async function sendMessage() {
        const input = byId('chatInput');
        if (!input || requestPending) return;
        const message = input.value.trim();
        if (!message) return;

        addChatBubble(message, 'user');
        input.value = '';
        requestPending = true;
        const sendButton = document.querySelector('[data-aura-send]');
        if (sendButton) sendButton.disabled = true;
        const typing = document.createElement('div');
        typing.id = 'aura-typing-indicator';
        typing.style.cssText = 'margin:8px 0 18px;color:#c9a961;';
        typing.textContent = 'Aura is preparing your design…';
        byId('chatMessages')?.appendChild(typing);

        try {
            const response = await fetch(chatUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: csrfHeaders(),
                body: JSON.stringify({ message })
            });
            const data = await parseResponse(response);
            addChatBubble(data.reply || data.message || 'Your request is complete.');

            const imageUrl = data.generated_image_url || data.preview?.generated_image_url || data.preview?.image_url;
            if (data.preview_ready && data.preview && imageUrl) {
                currentPreview = { ...data.preview, generated_image_url: imageUrl, image_url: imageUrl };
                window.currentAuraPreview = currentPreview;
                showPreview(currentPreview);
            } else if (data.preview_ready && data.preview) {
                showPreviewError('The server said the preview was ready but did not return generated_image_url.');
            }
        } catch (error) {
            addChatBubble(error.message || 'Aura could not complete the request.', 'assistant', true);
        } finally {
            typing.remove();
            requestPending = false;
            if (sendButton) sendButton.disabled = false;
        }
    };

    window.showPreview = function showPreview(design) {
        const preview = byId('designPreview');
        if (!preview) return;

        const imageUrl = design.generated_image_url || design.image_url;
        if (!imageUrl) {
            showPreviewError('No generated image URL was returned. No placeholder artwork is being shown.');
            return;
        }

        const text = design.rendered_text || design.text || design.artwork_text || '';
        const metadata = [design.language, design.script, design.material, design.size, design.ink_color, design.background_color, design.style]
            .filter(Boolean).join(' • ');

        preview.innerHTML = `
            <div class="aura-preview-card" style="width:100%;min-height:100%;padding:18px;box-sizing:border-box;background:#0b0b0d;border:1px solid var(--gold-border,#594b2b);color:#f5efe2;">
                <img class="aura-generated-image" src="${escapeHtml(imageUrl)}" alt="Generated InkAura Thuluth calligraphy artwork" loading="eager" style="display:block;width:100%;max-height:540px;object-fit:contain;margin:0 auto 18px;border-radius:5px;background:#050505;" />
                <div style="font-size:.82rem;line-height:1.8;color:#d8c9a5;overflow-wrap:anywhere;">${escapeHtml(metadata)}</div>
                <button type="button" onclick="orderArtwork()" class="btn-gold" style="width:100%;padding:14px;margin-top:18px;border:0;cursor:pointer;">Order Handmade Replication</button>
                <p style="font-size:.72rem;line-height:1.7;color:#a9a39a;margin:12px 0 0;">AI visual mock-up. Arabic and Quranic lettering must be proofread before final production; the final piece is handcrafted by an InkAura artist.</p>
            </div>`;

        const image = preview.querySelector('.aura-generated-image');
        image.addEventListener('error', () => showPreviewError('The generated image URL could not be loaded. Confirm php artisan storage:link and APP_URL, then open the URL directly.'));
    };

    function showPreviewError(message) {
        const preview = byId('designPreview');
        if (!preview) return;
        preview.innerHTML = `<div style="padding:22px;border:1px solid #f87171;color:#fca5a5;background:#180d0d;line-height:1.7;">${escapeHtml(message)}</div>`;
    }

    window.orderArtwork = function orderArtwork() {
        if (!currentPreview) {
            addChatBubble('Generate a design preview first, then select Order Handmade Replication.', 'assistant', true);
            return;
        }
        openOrderDialog(currentPreview);
    };

    function openOrderDialog(design) {
        let dialog = byId('auraOrderDialog');
        if (!dialog) {
            dialog = document.createElement('dialog');
            dialog.id = 'auraOrderDialog';
            dialog.style.cssText = 'width:min(680px,94vw);max-height:90vh;overflow:auto;border:1px solid #8b7440;background:#101012;color:#f5efe2;padding:24px;border-radius:10px;';
            document.body.appendChild(dialog);
        }

        const imageUrl = design.generated_image_url || design.image_url || '';
        dialog.innerHTML = `
            <form id="auraOrderForm" method="dialog" style="display:grid;gap:12px;">
                <h2 style="margin:0;color:#d7b65f;">Order Handmade Replication</h2>
                <p style="margin:0;color:#c5bda9;">Your design and generated preview will be attached to this request.</p>
                <img src="${escapeHtml(imageUrl)}" alt="Selected design" style="width:100%;max-height:260px;object-fit:contain;background:#050505;">
                <label>Requested text<textarea name="design_text" required rows="2" style="width:100%;">${escapeHtml(design.artwork_text || design.text || '')}</textarea></label>
                <label>Text to appear on artwork<textarea name="rendered_text" required rows="2" style="width:100%;">${escapeHtml(design.rendered_text || design.text || '')}</textarea></label>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;">
                    ${field('language', 'Language', design.language || 'Arabic')}
                    ${field('script', 'Script', design.script || 'Thuluth / Khat-e-Sulus')}
                    ${field('ink_color', 'Ink colour', design.ink_color || 'Metallic gold')}
                    ${field('background_color', 'Background', design.background_color || 'Obsidian black and emerald')}
                    ${field('material', 'Material', design.material || 'Canvas')}
                    ${field('size', 'Size', design.size || '12 x 16 inches')}
                </div>
                <label>Style<input name="style" required value="${escapeHtml(design.style || '')}" style="width:100%;"></label>
                <label>Notes for the artist<textarea name="customer_notes" rows="3" placeholder="Optional instructions" style="width:100%;"></textarea></label>
                <input type="hidden" name="generated_image_url" value="${escapeHtml(imageUrl)}">
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="submit" style="padding:12px 18px;background:#c9a961;color:#09090b;border:0;cursor:pointer;">Submit Custom Order Request</button>
                    <button type="button" id="auraOrderClose" style="padding:12px 18px;background:transparent;color:#c9a961;border:1px solid #8b7440;cursor:pointer;">Cancel</button>
                </div>
                <div id="auraOrderStatus" role="status" style="white-space:pre-wrap;"></div>
            </form>`;

        const form = byId('auraOrderForm');
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const status = byId('auraOrderStatus');
            const submit = form.querySelector('[type="submit"]');
            submit.disabled = true;
            status.textContent = 'Submitting request…';
            const payload = Object.fromEntries(new FormData(form).entries());
            try {
                const response = await fetch(orderUrl, {
                    method: 'POST', credentials: 'same-origin', headers: csrfHeaders(), body: JSON.stringify(payload)
                });
                const data = await parseResponse(response);
                status.textContent = `${data.message} Reference: ${data.order_id}`;
                addChatBubble(`${data.message} Order reference: ${data.order_id}`);
            } catch (error) {
                status.textContent = error.message || 'Order request could not be submitted.';
            } finally {
                submit.disabled = false;
            }
        });
        byId('auraOrderClose').addEventListener('click', () => dialog.close());
        if (!dialog.open) dialog.showModal();
    }

    function field(name, label, value) {
        return `<label>${escapeHtml(label)}<input name="${escapeHtml(name)}" required value="${escapeHtml(value)}" style="width:100%;box-sizing:border-box;"></label>`;
    }

    window.generateAnother = function generateAnother() {
        if (!currentPreview) {
            addChatBubble('Describe a design first, then I can create a preview.', 'assistant', true);
            return;
        }
        const prompt = `Create another variation of the current design. Keep the exact artwork text as: "${currentPreview.rendered_text || currentPreview.text || ''}". Keep Thuluth style but change only decorative layout. Original preferences: ${currentPreview.ink_color}; ${currentPreview.background_color}; ${currentPreview.material}; ${currentPreview.size}.`;
        if (byId('chatInput')) byId('chatInput').value = prompt;
        window.sendMessage();
    };

    window.quickFill = function quickFill(value) {
        if (byId('chatInput')) byId('chatInput').value = value;
        window.sendMessage();
    };

    window.approveDesign = function approveDesign() {
        if (!currentPreview) {
            addChatBubble('Create a preview before approving a design.', 'assistant', true);
            return;
        }
        addChatBubble('Design selected. Choose “Order Handmade Replication” to attach this exact preview and its specifications to a custom order request.');
    };

    // Keyboard support for the current Blade input.
    document.addEventListener('DOMContentLoaded', () => {
        const input = byId('chatInput');
        if (input) input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                window.sendMessage();
            }
        });
    });
})();
