<!-- Messenger Style Chat Component -->
<div x-data="{ open: false }" x-cloak class="fixed bottom-20 sm:bottom-4 lg:bottom-6 right-4 sm:right-6 z-40">
    <!-- Chat Bubble Button -->
    <button 
        @click="open = !open"
        class="group relative bg-blue-600 hover:bg-blue-700 text-white rounded-full w-12 sm:w-14 h-12 sm:h-14 flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
        :class="{ 'scale-95': open }"
        aria-label="Open chat">
        
        <!-- NNHS Logo -->
        <div class="relative">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS" class="w-6 sm:w-8 h-6 sm:h-8 rounded-full object-cover">
            <div class="absolute -top-1 -right-1 w-2 sm:w-3 h-2 sm:h-3 bg-green-400 rounded-full border-2 border-white animate-pulse"></div>
        </div>
    </button>

    <!-- Chat Window -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 transform translate-y-4 scale-95"
        class="absolute bottom-14 sm:bottom-16 right-0 w-[calc(100vw-2rem)] sm:w-72 lg:w-80 xl:w-96 max-w-md bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
        
        <!-- Header -->
        <div class="bg-blue-600 text-white px-3 sm:px-4 py-2 sm:py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="relative">
                    <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS" class="w-6 sm:w-8 h-6 sm:h-8 rounded-full object-cover">
                    <div class="absolute -bottom-1 -right-1 w-2 sm:w-3 h-2 sm:h-3 bg-green-400 rounded-full border-2 border-white"></div>
                </div>
                <div>
                    <h3 class="font-semibold text-xs sm:text-sm">Enrollment Support</h3>
                    <p class="text-xs text-blue-100">Available 24/7</p>
                </div>
            </div>
            <button @click="open = false" class="text-white hover:text-gray-200 transition-colors">
                <svg class="w-4 sm:w-5 h-4 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatMessages" class="h-56 sm:h-64 lg:h-80 overflow-y-auto bg-gray-50 p-3 sm:p-4 space-y-2 sm:space-y-3">
            <!-- Welcome Message -->
            <div class="flex items-start gap-2">
                <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS" class="w-5 sm:w-6 h-5 sm:h-6 rounded-full object-cover mt-1">
                <div class="bg-white rounded-2xl rounded-tl-md px-3 sm:px-4 py-2 shadow-sm max-w-xs">
                    <p class="text-xs sm:text-sm text-gray-800">Hello! 👋</p>
                    <p class="text-xs sm:text-sm text-gray-800 mt-1">How may I assist you today?</p>
                    <span class="text-xs text-gray-500 mt-1 block">Just now</span>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="space-y-2">
                <p class="text-xs text-gray-500 text-center">Frequently Asked Questions</p>
                <div class="grid grid-cols-2 gap-1 sm:gap-2">
                    <button onclick="sendQuickResponse('enrollment_schedule')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-2 text-left transition-colors">
                        <div class="text-blue-600 text-xs mb-1"><i class="bi bi-calendar-event"></i></div>
                        <div class="text-xs font-medium text-gray-800">Schedule</div>
                    </button>
                    <button onclick="sendQuickResponse('required_documents')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-2 text-left transition-colors">
                        <div class="text-blue-600 text-xs mb-1"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="text-xs font-medium text-gray-800">Documents</div>
                    </button>
                    <button onclick="sendQuickResponse('missing_documents')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-2 text-left transition-colors">
                        <div class="text-blue-600 text-xs mb-1"><i class="bi bi-file-earmark-x"></i></div>
                        <div class="text-xs font-medium text-gray-800">Missing Docs</div>
                    </button>
                    <button onclick="sendQuickResponse('academic_programs')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-2 text-left transition-colors">
                        <div class="text-blue-600 text-xs mb-1"><i class="bi bi-mortarboard"></i></div>
                        <div class="text-xs font-medium text-gray-800">Programs</div>
                    </button>
                    <button onclick="sendQuickResponse('contact_info')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-2 text-left transition-colors">
                        <div class="text-blue-600 text-xs mb-1"><i class="bi bi-telephone"></i></div>
                        <div class="text-xs font-medium text-gray-800">Contact</div>
                    </button>
                    <button onclick="sendQuickResponse('enrollment_process')" 
                        class="bg-white hover:bg-blue-50 border border-gray-200 rounded-lg p-2 text-left transition-colors">
                        <div class="text-blue-600 text-xs mb-1"><i class="bi bi-list-check"></i></div>
                        <div class="text-xs font-medium text-gray-800">Process</div>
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
                    class="flex-1 bg-gray-100 rounded-full px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors"
                    list="commonQuestions"
                    required>
                <datalist id="commonQuestions">
                    <option value="When does enrollment start?">
                    <option value="What documents do I need?">
                    <option value="How do I enroll online?">
                    <option value="What is my LRN?">
                    <option value="What tracks are available?">
                    <option value="How much is the tuition?">
                    <option value="Where is the school located?">
                    <option value="What are the office hours?">
                    <option value="Can I transfer from another school?">
                    <option value="What if I forgot my password?">
                    <option value="How do I recover my LRN?">
                    <option value="What is STEM strand?">
                    <option value="What is ABM strand?">
                    <option value="What is HUMSS strand?">
                    <option value="What is GAS strand?">
                    <option value="What is TVL track?">
                    <option value="School facilities available?">
                    <option value="How to contact registrar?">
                </datalist>
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white rounded-full p-2 transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('chatForm');
    const messages = document.getElementById('chatMessages');
    const input = document.getElementById('chatInput');

    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    function addMessage(content, isUser = false) {
        const messageDiv = document.createElement('div');
        const timestamp = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        if (isUser) {
            messageDiv.innerHTML = `
                <div class="flex items-start gap-2 justify-end">
                    <div class="bg-blue-600 text-white rounded-2xl rounded-tr-md px-4 py-2 shadow-sm max-w-xs">
                        <p class="text-sm">${content}</p>
                        <span class="text-xs text-blue-100 mt-1 block">${timestamp}</span>
                    </div>
                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold mt-1">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="flex items-start gap-2">
                    <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS" class="w-6 h-6 rounded-full object-cover mt-1">
                    <div class="bg-white rounded-2xl rounded-tl-md px-4 py-2 shadow-sm max-w-xs">
                        <p class="text-sm text-gray-800">${content}</p>
                        <span class="text-xs text-gray-500 mt-1 block">${timestamp}</span>
                    </div>
                </div>
            `;
        }
        
        messages.appendChild(messageDiv);
        scrollToBottom();
    }

    function showTyping() {
        const typingDiv = document.createElement('div');
        typingDiv.id = 'typing';
        typingDiv.innerHTML = `
            <div class="flex items-start gap-2">
                <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS" class="w-6 h-6 rounded-full object-cover mt-1">
                <div class="bg-white rounded-2xl rounded-tl-md px-4 py-2 shadow-sm">
                    <div class="flex space-x-1">
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            </div>
        `;
        messages.appendChild(typingDiv);
        scrollToBottom();
    }

    function hideTyping() {
        const typing = document.getElementById('typing');
        if (typing) typing.remove();
    }

    const staticResponses = {
        'enrollment_schedule': {
            question: 'When does enrollment start?',
            answer: '<i class="bi bi-calendar-event text-blue-600"></i> <strong>Enrollment Schedule 2025-2026:</strong><br><br>• Online registration: <strong>June 1 - September 15, 2025</strong><br>• Document validation: <strong>September 16-30, 2025</strong><br>• Classes start: <strong>October 20, 2025</strong><br><br>School year ends on September 20, 2026.'
        },
        'required_documents': {
            question: 'What documents do I need?',
            answer: '<i class="bi bi-file-earmark-text text-blue-600"></i> <strong>Required Documents:</strong><br><br>• Learner Reference Number (LRN)<br>• Birth Certificate (PSA copy)<br>• Report Card or Form 138<br>• Certificate of Good Moral Character<br>• Two (2) 1x1 ID photos<br><br>For transferees: SF-10 (Form 137) is also required.'
        },
        'missing_documents': {
            question: 'What if I have missing documents?',
            answer: '<i class="bi bi-file-earmark-x text-blue-600"></i> <strong>Missing Documents Help:</strong><br><br>• You may proceed with <strong>conditional enrollment</strong><br>• Submit missing documents before classes begin<br>• Contact your previous school for Form 138/SF-10<br>• Visit registrar for LRN recovery<br>• PSA birth certificates can be obtained online'
        },
        'academic_programs': {
            question: 'What programs are available?',
            answer: '<i class="bi bi-mortarboard text-blue-600"></i> <strong>Available Programs:</strong><br><br><strong>Academic Track:</strong><br>• STEM (Science, Technology, Engineering, Math)<br>• ABM (Accountancy, Business, Management)<br>• HUMSS (Humanities & Social Sciences)<br>• GAS (General Academic Strand)<br><br><strong>TVL Track:</strong><br>• ICT • Home Economics<br>• Industrial Arts • Agri-Fishery'
        },
        'contact_info': {
            question: 'How can I contact the school?',
            answer: '<i class="bi bi-telephone text-blue-600"></i> <strong>Contact Information:</strong><br><br><strong>Phone:</strong> (054) 288-1234 / (054) 288-3758<br><strong>Email:</strong> nnhsenrollment@nnhs.edu.ph<br><strong>Address:</strong> San Miguel, Nabua, Camarines Sur<br><strong>Office Hours:</strong> Monday-Friday, 8:00 AM - 5:00 PM<br><strong>Facebook:</strong> facebook.com/NabuaNHS'
        },
        'enrollment_process': {
            question: 'How do I enroll?',
            answer: '<i class="bi bi-list-check text-blue-600"></i> <strong>Enrollment Process:</strong><br><br>1. Go to NNHS enrollment portal<br>2. Enter your LRN and create password<br>3. Fill personal details<br>4. Select preferred Track/Strand<br>5. Upload required documents<br>6. Review and submit form<br>7. Wait for confirmation via email/SMS'
        }
    };

    window.sendQuickResponse = function(responseKey) {
        const response = staticResponses[responseKey];
        if (response) {
            addMessage(response.question, true);
            showTyping();
            setTimeout(() => {
                hideTyping();
                addMessage(response.answer);
            }, 1500);
        }
    };

    window.sendQuickQuestion = function(question) {
        input.value = question;
        form.dispatchEvent(new Event('submit'));
    };

    const commonResponses = {
        'when does enrollment start': 'enrollment_schedule',
        'enrollment schedule': 'enrollment_schedule',
        'what documents do i need': 'required_documents',
        'required documents': 'required_documents',
        'documents needed': 'required_documents',
        'missing documents': 'missing_documents',
        'what programs are available': 'academic_programs',
        'available programs': 'academic_programs',
        'tracks and strands': 'academic_programs',
        'contact information': 'contact_info',
        'phone number': 'contact_info',
        'how to contact': 'contact_info',
        'enrollment process': 'enrollment_process',
        'how to enroll': 'enrollment_process',
        'how do i enroll': 'enrollment_process'
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const userMessage = input.value.trim();
        if (!userMessage) return;

        addMessage(userMessage, true);
        input.value = '';
        showTyping();

        // Check for common responses first
        const lowerMessage = userMessage.toLowerCase();
        const matchedResponse = Object.keys(commonResponses).find(key => 
            lowerMessage.includes(key)
        );

        if (matchedResponse) {
            const responseKey = commonResponses[matchedResponse];
            const response = staticResponses[responseKey];
            setTimeout(() => {
                hideTyping();
                addMessage(response.answer);
            }, 1500);
            return;
        }

        try {
            const response = await fetch('/ai/ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ question: userMessage })
            });

            const data = await response.json();
            hideTyping();
            addMessage(data.answer || 'Sorry, I could not process that question.');
        } catch (error) {
            hideTyping();
            addMessage('<i class="bi bi-exclamation-triangle text-orange-500"></i> Something went wrong. Please try again later.');
        }
    });
});
</script>