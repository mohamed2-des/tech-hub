@php
    $chat = $getRecord()->chat;
    $messages = $chat ? $chat->messages()->orderBy('created_at', 'asc')->get() : collect();
    $currentUserId = $getRecord()->user_id;
@endphp

<div class="chat-messages-container">
    @if($messages->isEmpty())
        {{-- Empty State --}}
        <div class="chat-empty-state">
            <div class="empty-icon">
                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </div>
            <p class="empty-text">{{ __('dashboard.chat.empty_state') }}</p>
        </div>
    @else
        {{-- Chat Messages --}}
        <div class="chat-messages-wrapper" id="chatMessagesWrapper">
            @foreach($messages as $message)
                @php
                    $isCustomer = $message->sender_id == $currentUserId;
                    $sender = $message->sender;
                    $senderName = $sender ? $sender->name : __('dashboard.chat.unknown_sender');
                @endphp

                <div class="message-row {{ $isCustomer ? 'message-left' : 'message-right' }}">
                    <div class="message-bubble {{ $isCustomer ? 'bubble-customer' : 'bubble-provider' }}">
                        {{-- Sender Name --}}
                        <div class="message-sender">
                            {{ $senderName }}
                            <span class="sender-badge {{ $isCustomer ? 'badge-customer' : 'badge-provider' }}">
                                {{ $isCustomer ? __('dashboard.chat.customer') : __('dashboard.chat.provider') }}
                            </span>
                        </div>

                        {{-- Message Content --}}
                        @if($message->message)
                            <div class="message-content">
                                {{ $message->message }}
                            </div>
                        @endif

                        {{-- Image Gallery --}}
                        @if($message->getMedia('chat_file')->isNotEmpty())
                            <div class="message-images-gallery">
                                @foreach($message->getMedia('chat_file') as $media)
                                    <div class="gallery-item">
                                        <img src="{{ $media->getUrl() }}"
                                             alt="Attachment"
                                             class="gallery-image"
                                             onclick="openImageModal('{{ $media->getUrl() }}')"
                                             loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Timestamp --}}
                        <div class="message-time">
                            {{ $message->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .chat-messages-container {
        width: 100%;
        background: #f9fafb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        min-height: 400px;
        max-height: 600px;
        overflow-y: auto;
    }

    /* Empty State */
    .chat-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 400px;
        text-align: center;
    }

    .empty-icon {
        margin-bottom: 1rem;
    }

    .empty-text {
        color: #9ca3af;
        font-size: 1rem;
        font-weight: 500;
    }

    /* Chat Messages Wrapper */
    .chat-messages-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Message Row */
    .message-row {
        display: flex;
        width: 100%;
    }

    .message-left {
        justify-content: flex-start;
    }

    .message-right {
        justify-content: flex-end;
    }

    /* Message Bubble */
    .message-bubble {
        max-width: 70%;
        padding: 0.875rem 1rem;
        border-radius: 1rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        word-wrap: break-word;
    }

    .bubble-customer {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-bottom-left-radius: 0.25rem;
    }

    .bubble-provider {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-bottom-right-radius: 0.25rem;
    }

    /* Sender Name */
    .message-sender {
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .bubble-customer .message-sender {
        color: #374151;
    }

    .bubble-provider .message-sender {
        color: #e0e7ff;
    }

    /* Sender Badge */
    .sender-badge {
        display: inline-block;
        padding: 0.125rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.625rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .badge-customer {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-provider {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    /* Message Content */
    .message-content {
        font-size: 0.9375rem;
        line-height: 1.5;
        margin-bottom: 0.5rem;
    }

    .bubble-customer .message-content {
        color: #1f2937;
    }

    .bubble-provider .message-content {
        color: white;
    }

    /* Image Gallery */
    .message-images-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 0.5rem;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .gallery-item {
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
        aspect-ratio: 1;
        background: rgba(0, 0, 0, 0.05);
    }

    .gallery-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .gallery-image:hover {
        transform: scale(1.05);
        opacity: 0.9;
    }

    .bubble-customer .gallery-item {
        border: 1px solid #e5e7eb;
    }

    .bubble-provider .gallery-item {
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Image Modal */
    .image-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        animation: fadeIn 0.3s ease;
    }

    .image-modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        border-radius: 0.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: zoomIn 0.3s ease;
    }

    .modal-close {
        position: absolute;
        top: 20px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        z-index: 10000;
    }

    .modal-close:hover,
    .modal-close:focus {
        color: #bbb;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes zoomIn {
        from { transform: scale(0.8); }
        to { transform: scale(1); }
    }

    /* Timestamp */
    .message-time {
        font-size: 0.6875rem;
        opacity: 0.7;
        text-align: right;
    }

    .bubble-customer .message-time {
        color: #6b7280;
    }

    .bubble-provider .message-time {
        color: #e0e7ff;
    }

    /* RTL Support */
    [dir="rtl"] .message-left {
        justify-content: flex-end;
    }

    [dir="rtl"] .message-right {
        justify-content: flex-start;
    }

    [dir="rtl"] .bubble-customer {
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 0.25rem;
    }

    [dir="rtl"] .bubble-provider {
        border-bottom-right-radius: 1rem;
        border-bottom-left-radius: 0.25rem;
    }

    /* Scrollbar Styling */
    .chat-messages-container::-webkit-scrollbar {
        width: 8px;
    }

    .chat-messages-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }

    .chat-messages-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .chat-messages-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Responsive Design */
    @media (max-width: 640px) {
        .message-bubble {
            max-width: 85%;
        }

        .chat-messages-container {
            padding: 1rem;
            min-height: 300px;
            max-height: 500px;
        }

        .message-images-gallery {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        }

        .modal-close {
            top: 10px;
            right: 15px;
            font-size: 30px;
        }
    }
</style>

{{-- Image Modal --}}
<div id="imageModal" class="image-modal" onclick="closeImageModal(event)">
    <span class="modal-close" onclick="closeImageModal(event)">&times;</span>
    <img id="modalImage" class="modal-content">
</div>

<script>
    // Auto-scroll to bottom on load
    document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.getElementById('chatMessagesWrapper');
        if (wrapper) {
            wrapper.scrollTop = wrapper.scrollHeight;
        }
    });

    // Image modal functions
    function openImageModal(imageUrl) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        modal.classList.add('active');
        modalImg.src = imageUrl;
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal(event) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');

        // Close only if clicking on modal background or close button
        if (event.target === modal || event.target.classList.contains('modal-close')) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
            // Clear image after animation
            setTimeout(() => {
                modalImg.src = '';
            }, 300);
        }
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('imageModal');
            if (modal.classList.contains('active')) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
                setTimeout(() => {
                    document.getElementById('modalImage').src = '';
                }, 300);
            }
        }
    });
</script>
