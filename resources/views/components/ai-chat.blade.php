<!-- Enrollment Assistant Chat Bubble -->
<div id="chatbot-container">
    <!-- Floating Button -->
    <button 
        id="chatbot-toggle"
        class="fixed bottom-6 right-6 bg-blue-600 hover:bg-blue-700 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 z-[9999] chat-bounce"
        aria-label="Toggle chat"
        style="z-index: 9999 !important;">
        
        <!-- Bot Logo -->
        <div class="relative">
            <img src="{{ asset('image/bot.png') }}" alt="AI Bot" class="w-8 h-8 rounded-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="w-8 h-8 bg-blue-800 rounded-full items-center justify-center text-white font-bold text-sm" style="display: none;">
                AI
            </div>
            <div class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white animate-pulse"></div>
        </div>
    </button>

    <!-- Chat Window -->
    <div 
        id="chatbot-window"
        class="fixed bottom-16 sm:bottom-24 right-2 sm:right-6 w-[calc(100vw-1rem)] sm:w-80 lg:w-96 max-w-md max-h-[80vh] sm:max-h-[32rem] bg-white 
               rounded-2xl shadow-2xl overflow-hidden z-[9998] border border-gray-100 hidden"
        style="z-index: 99998 !important; display: none !important; position: fixed !important; visibility: hidden !important; opacity: 0 !important;">

        <!-- Header -->
        <div class="bg-blue-600 text-white px-3 sm:px-4 py-2 sm:py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="relative">
                    <img src="{{ asset('image/bot.png') }}" alt="AI Bot" class="w-6 sm:w-8 h-6 sm:h-8 rounded-full object-cover">
                    <div class="absolute -bottom-1 -right-1 w-2 sm:w-3 h-2 sm:h-3 bg-green-400 rounded-full border-2 border-white"></div>
                </div>
                <div>
                    <h3 class="font-semibold text-xs sm:text-sm">Enrollment Support</h3>
                    <p class="text-xs text-blue-100">Available 24/7</p>
                </div>
            </div>
            <button id="chatbot-close" class="text-white hover:text-gray-200 transition-colors p-1">
                <svg class="w-4 sm:w-5 h-4 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Messages -->
        <div id="chatMessages" class="h-64 sm:h-80 overflow-y-auto bg-gray-50 p-3 sm:p-4 space-y-2 sm:space-y-3">
            <!-- Welcome Message -->
            <div class="flex items-start gap-2">
                <img src="{{ asset('image/bot.png') }}" alt="AI Bot" class="w-6 h-6 rounded-full object-cover mt-1">
                <div class="bg-white rounded-2xl rounded-tl-md px-4 py-2 shadow-sm max-w-xs">
                    <p class="text-sm text-gray-800">Hello! 👋</p>
                    <p class="text-sm text-gray-800 mt-1">How may I assist you today?</p>
                    <span class="text-xs text-gray-500 mt-1 block">Just now</span>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="space-y-2">
                <p class="text-xs text-gray-500 text-center">Frequently Asked Questions</p>
                <div class="grid grid-cols-2 gap-1 sm:gap-2">
                    <button onclick="sendQuickQuestion('When does enrollment start?')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg sm:rounded-xl p-2 sm:p-3 text-left transition-colors">
                        <div class="text-blue-600 text-xs sm:text-sm mb-1">📅</div>
                        <div class="text-xs font-medium text-gray-800">Enrollment Schedule</div>
                    </button>
                    <button onclick="sendQuickQuestion('What documents do I need?')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg sm:rounded-xl p-2 sm:p-3 text-left transition-colors">
                        <div class="text-blue-600 text-xs sm:text-sm mb-1">📋</div>
                        <div class="text-xs font-medium text-gray-800">Required Documents</div>
                    </button>
                    <button onclick="sendQuickQuestion('Missing documents help')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg sm:rounded-xl p-2 sm:p-3 text-left transition-colors">
                        <div class="text-blue-600 text-xs sm:text-sm mb-1">📄</div>
                        <div class="text-xs font-medium text-gray-800">Missing Documents</div>
                    </button>
                    <button onclick="sendQuickQuestion('What programs are available?')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg sm:rounded-xl p-2 sm:p-3 text-left transition-colors">
                        <div class="text-blue-600 text-xs sm:text-sm mb-1">🎓</div>
                        <div class="text-xs font-medium text-gray-800">Academic Programs</div>
                    </button>
                    <button onclick="sendQuickQuestion('Contact information')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg sm:rounded-xl p-2 sm:p-3 text-left transition-colors col-span-2">
                        <div class="text-blue-600 text-xs sm:text-sm mb-1">📞</div>
                        <div class="text-xs font-medium text-gray-800">Contact Information</div>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Input Area -->
        <form id="chatForm" class="border-t border-gray-200 bg-white p-2 sm:p-3">
            <div class="flex items-center gap-2">
                <input 
                    type="text" 
                    id="chatInput"
                    placeholder="Ask about enrollment..."
                    class="flex-1 bg-gray-100 rounded-full px-3 sm:px-4 py-2 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors"
                    required>
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-2 transition-colors">
                    <svg class="w-3 sm:w-4 h-3 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <style>
        /* Ensure AI chat button is always visible */
        #chatbot-toggle {
            position: fixed !important;
            bottom: 24px !important;
            right: 24px !important;
            z-index: 99999 !important;
            pointer-events: auto !important;
            display: flex !important;
        }
        
        #chatbot-window {
            position: fixed !important;
            z-index: 99998 !important;
            background: white !important;
            bottom: 100px !important;
            right: 24px !important;
            width: 350px !important;
            max-height: 500px !important;
            border-radius: 16px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
            display: flex !important;
            flex-direction: column !important;
        }
        
        .message-wrapper {
            transition: all 0.3s ease-out;
            margin: 0;                /* remove top and bottom margins */
            padding: 0;               /* remove internal padding */
            line-height: 1.4;         /* cleaner text alignment */
        }
        .message-wrapper > div {
            margin: 2px 0 !important; /* small, even spacing between bubbles */
        }
        .message-wrapper:first-child {
            margin-top: 0 !important;
        }
        .message-wrapper:last-child {
            margin-bottom: 0 !important;
        }
        #chatMessages {
            padding-top: 8px;         /* minimal top padding inside the chat */
            padding-bottom: 8px;
        }

        /* Typing animation */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 8px 12px;
            background: #e5e7eb;
            border-radius: 18px;
            max-width: fit-content;
        }
        
        .typing-dots {
            display: flex;
            gap: 2px;
        }
        
        .typing-dots span {
            width: 6px;
            height: 6px;
            background-color: #6b7280;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }
        
        .typing-dots span:nth-child(1) { animation-delay: 0s; }
        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
        
        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
            30% { transform: translateY(-10px); opacity: 1; }
        }
        
        @keyframes chatBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        
        .chat-bounce {
            animation: chatBounce 2s ease-in-out infinite;
        }
    </style>

   <script>
        // Chatbot toggle functionality
        document.addEventListener('DOMContentLoaded', function () {
            console.log('AI Chat component loaded');
            const toggleBtn = document.getElementById('chatbot-toggle');
            const chatWindow = document.getElementById('chatbot-window');
            const closeBtn = document.getElementById('chatbot-close');
            
            console.log('Toggle button:', toggleBtn);
            console.log('Chat window:', chatWindow);
            console.log('Close button:', closeBtn);
            
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    console.log('AI Chat button clicked!');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (chatWindow.style.display === 'none' || chatWindow.classList.contains('hidden')) {
                        console.log('Opening chat window');
                        chatWindow.style.display = 'block';
                        chatWindow.style.visibility = 'visible';
                        chatWindow.style.opacity = '1';
                        chatWindow.classList.remove('hidden');
                    } else {
                        console.log('Closing chat window');
                        chatWindow.style.display = 'none';
                        chatWindow.style.visibility = 'hidden';
                        chatWindow.style.opacity = '0';
                        chatWindow.classList.add('hidden');
                    }
                });
            } else {
                console.error('AI Chat toggle button not found!');
            }
            
            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    console.log('AI Chat close button clicked!');
                    e.preventDefault();
                    e.stopPropagation();
                    chatWindow.style.display = 'none';
                    chatWindow.style.visibility = 'hidden';
                    chatWindow.style.opacity = '0';
                    chatWindow.classList.add('hidden');
                });
            } else {
                console.error('AI Chat close button not found!');
            }
            
            // Chat functionality
            const form = document.getElementById('chatForm');
            const messages = document.getElementById('chatMessages');
            const input = document.getElementById('chatInput');

            function smoothScrollToBottom() {
                messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });
            }

            // Create chat bubble
            function createMessageHTML(role, text) {
                const isUser = role === 'user';
                const alignment = isUser ? 'justify-end' : 'justify-start';
                
                const formattedText = text.replace(/\n/g, '<br>');

                const wrapper = document.createElement('div');
                wrapper.className = `flex ${alignment} mb-4 message-wrapper`;
                
                const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                
                if (isUser) {
                    wrapper.innerHTML = `
                        <div class="flex items-start gap-2 justify-end">
                            <div class="bg-blue-600 text-white rounded-2xl rounded-tr-md px-4 py-2 shadow-sm max-w-xs">
                                <p class="text-sm">${formattedText}</p>
                                <span class="text-xs text-blue-100 mt-1 block">${timestamp}</span>
                            </div>
                            <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold mt-1">
                                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                            </div>
                        </div>
                    `;
                } else {
                    wrapper.innerHTML = `
                        <div class="flex items-start gap-2">
                            <img src="{{ asset('image/bot.png') }}" alt="AI Bot" class="w-6 h-6 rounded-full object-cover mt-1">
                            <div class="bg-white rounded-2xl rounded-tl-md px-4 py-2 shadow-sm max-w-xs">
                                <p class="text-sm text-gray-800">${formattedText}</p>
                                <span class="text-xs text-gray-500 mt-1 block">${timestamp}</span>
                            </div>
                        </div>
                    `;
                }
                
                messages.appendChild(wrapper);
                smoothScrollToBottom();
            }

            // Typing animation
            function showTyping() {
                const typing = document.createElement('div');
                typing.id = 'typingIndicator';
                typing.className = 'flex justify-start mb-4 message-wrapper';
                typing.innerHTML = `
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-slate-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-headset text-slate-600 text-xs"></i>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-2xl rounded-bl-md px-4 py-3 shadow-sm">
                            <div class="typing-dots flex items-center gap-1">
                                <span class="text-xs text-slate-500 mr-2">Typing</span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                `;
                messages.appendChild(typing);
                smoothScrollToBottom();
            }

            function hideTyping() {
                const typing = document.getElementById('typingIndicator');
                if (typing) typing.remove();
            }

            // 💡 Add dynamic follow-up suggestions
            function addFollowUpSuggestions(question) {
                // Remove existing follow-up section
                const old = document.getElementById('followUpContainer');
                if (old) old.remove();

                let suggestions = [];
                let followupId = 'followup-default'; // default id
                const q = question.toLowerCase();

                // 🧭 Keyword-based suggestion logic
                if (q.includes('enrollment')) {
                    suggestions = [
                        '📋 What are the enrollment requirements?',
                        '📅 When does enrollment close?',
                        '💻 Can I enroll online?'
                    ];
                    followupId = 'followup-enrollment';
                } else if (q.includes('requirement') || q.includes('document')) {
                    suggestions = [
                        '🧾 Can I submit documents later?',
                        '📍 Where do I submit my requirements?',
                        '❓ What if I lost my Form 138?'
                    ];
                    followupId = 'followup-requirements';
                } else if (q.includes('track') || q.includes('strand')) {
                    suggestions = [
                        '🎓 What is the best strand for STEM?',
                        '💼 What is ABM about?',
                        '📖 Tell me about HUMSS.'
                    ];
                    followupId = 'followup-track';
                } else {
                    suggestions = [
                        '📅 When do classes start?',
                        '📍 Where is the school located?',
                        '☎️ How do I contact the registrar?'
                    ];
                    followupId = 'followup-general';
                }

                // 🎨 Build suggestion container
                const container = document.createElement('div');
                container.id = 'followUpContainer';
                container.setAttribute('data-type', followupId); // ✅ add type identifier
                container.className = 'flex flex-wrap gap-2 mt-2 text-xs opacity-0 transition-opacity duration-500 ease-in';

                suggestions.forEach((text) => {
                    const btn = document.createElement('button');
                    btn.className =
                        'bg-white border border-gray-300 hover:bg-[#E6F3E9] rounded-lg px-2 py-1 text-gray-700 transition';
                    btn.textContent = text;

                    // remove all follow-ups when one clicked
                    btn.addEventListener('click', () => {
                        container.remove();
                        sendQuickQuestion(text);
                    });

                    container.appendChild(btn);
                });

                const wrapper = document.createElement('div');
                wrapper.className = 'text-left message-wrapper';
                wrapper.appendChild(container);
                messages.appendChild(wrapper);

                // Fade in animation
                setTimeout(() => container.classList.remove('opacity-0'), 50);
                smoothScrollToBottom();

                console.log(`💬 Displayed follow-up suggestions: ${followupId}`);
            }

            // 📨 Trigger question programmatically
            window.sendQuickQuestion = function (questionText) {
                const event = new Event('submit');
                input.value = questionText;
                form.dispatchEvent(event);
            };

            // 💬 Main form handler
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const userMsg = input.value.trim();
                if (!userMsg) return;

                createMessageHTML('user', userMsg);
                input.value = '';
                showTyping();

                try {
                    const res = await fetch('/ai/ask', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ question: userMsg })
                    });

                    const data = await res.json();
                    hideTyping();

                    const aiReply = data.answer || 'Sorry, I could not process that question.';
                    createMessageHTML('assistant', aiReply);

                    // 🎯 Show relevant follow-ups based on question
                    addFollowUpSuggestions(userMsg);

                } catch (error) {
                    hideTyping();
                    createMessageHTML('assistant', 'I apologize, but I\'m currently experiencing technical difficulties. Please try again in a moment or contact our enrollment office directly at (054) 288-1234 for immediate assistance.');
                    console.error(error);
                }
            });
        });
    </script>
</div>
