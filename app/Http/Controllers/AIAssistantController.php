<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Embedding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AIAssistantController extends Controller
{
    /** 🧭 Main endpoint */
    public function ask(Request $request)
    {
        $request->validate(['question' => 'required|string|max:500']);

        /** 1️⃣ Check API key */
        $apiKey = env('OPENAI_API_KEY');
        if (empty($apiKey)) {
            \Log::error('❌ Missing OPENAI_API_KEY');
            return response()->json(['error' => 'Missing OPENAI_API_KEY'], 500);
        }

        /** 2️⃣ Initialize client */
        try {
            $client = \OpenAI::client($apiKey);
        } catch (\Throwable $t) {
            \Log::error('❌ Failed to initialize OpenAI client: ' . $t->getMessage());
            return response()->json(['error' => 'Failed to initialize OpenAI client'], 500);
        }

        /** 3️⃣ Session & user meta */
        $question   = trim($request->input('question'));
        $lower      = strtolower($question);
        $userIp     = $request->ip();
        $userId     = Auth::check() ? Auth::id() : null;
        $sessionId  = session('chat_session_id') ?? Str::uuid()->toString();
        session(['chat_session_id' => $sessionId, 'chat_last_active' => now()]);

        /** 🧠 Auto-set LRN if a logged-in student */
        if (Auth::check() && Auth::user()->role->name === 'student' && !session()->has('LRN')) {
            $student = \App\Models\Student::where('user_id', Auth::id())->first();
            if ($student && !empty($student->LRN)) {
                session(['LRN' => $student->LRN]);
            }
        }

        /** 🧠 Continue LRN verification if in progress */
        if (session()->get('pending_enrollment_check') === true) {
            return $this->continueEnrollmentCheck($request, $userId, $sessionId, $userIp, $question);
        }

        /** 🌐 Step 1: Always ask for language first (no auto detection) */
        if (!session()->has('preferred_language')) {
            $greetings = ['hi', 'hello', 'hey', 'good morning', 'good afternoon', 'good evening', 'kamusta', 'kumusta', 'magandang umaga', 'magandang hapon', 'magandang gabi'];
            foreach ($greetings as $greet) {
                if (preg_match("/\b{$greet}\b/i", $lower)) {
                    $responseText = "Hi! 👋 I’m SPENSYS, your enrollment assistant for Nabua National High School Senior High School.\n\nPlease choose your preferred language:\n1️⃣ English\n2️⃣ Tagalog";

                    session(['awaiting_language_choice' => true]);
                    $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);

                    return response()->json(['answer' => nl2br($responseText)]);
                }
            }
        }

        /** 🌐 Step 2: Handle language choice */
        if (session('awaiting_language_choice') === true) {
            if (preg_match('/\b1\b/', $lower)) {
                session(['preferred_language' => 'english']);
                session()->forget('awaiting_language_choice');
                $responseText = "Alright! We'll continue in English. How can I help you with your enrollment today?";
            } elseif (preg_match('/\b2\b/', $lower)) {
                session(['preferred_language' => 'tagalog']);
                session()->forget('awaiting_language_choice');
                $responseText = "Sige! Magpapatuloy tayo sa Tagalog. Paano kita matutulungan sa enrollment mo ngayon?";
            } else {
                $responseText = "Please type 1 for English or 2 for Tagalog to continue.";
            }

            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => nl2br($responseText)]);
        }

        /** 🌐 Step 3: Change language anytime */
        if (preg_match('/(change language|baguhin ang wika)/i', $lower)) {
            session()->forget(['preferred_language']);
            $responseText = "Sure! Please choose your preferred language again:\n1️⃣ English\n2️⃣ Tagalog";
            session(['awaiting_language_choice' => true]);

            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => nl2br($responseText)]);
        }

        /** 🌐 Step 4: Greeting after setup */
        $language = session('preferred_language', 'english');
        $greetings = ['hi', 'hello', 'hey', 'good morning', 'good afternoon', 'good evening'];
        foreach ($greetings as $greet) {
            if (preg_match("/\b{$greet}\b/i", $lower)) {
                $responseText = $language === 'tagalog'
                    ? "Kamusta! 👋 Ako si SPENSYS, ang enrollment assistant ng Nabua National High School. Paano kita matutulungan sa Senior High School enrollment mo ngayon?"
                    : "Hello! 👋 I’m SPENSYS, your enrollment assistant at Nabua National High School. How can I help you with Senior High School enrollment today?";

                $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
                return response()->json(['answer' => $responseText]);
            }
        }

        /** 💬 Step 4.5: Handle thank you or appreciation */
        if (preg_match('/\b(thank you|thanks|salamat|ty|thank u)\b/i', $lower)) {
            $responseText = $language === 'tagalog'
                ? "Walang anuman! 😊 Masaya akong makatulong. Kung may iba ka pang tanong tungkol sa enrollment o paaralan, itanong mo lang!"
                : "You're very welcome! 😊 I'm glad to help. If you have any more questions about enrollment or the school, feel free to ask!";

            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => $responseText]);
        }

        /** 5️⃣ Enrollment status check intent */
        if (preg_match('/\b(am i enrolled|check (my )?enrollment|verify (my )?status|enrollment status|enrolled na ba ako|status ng enrollment ko)\b/i', $question)) {
            $session = session();
            $session->put('pending_enrollment_check', true);

            $responseText = $language === 'tagalog'
                ? "Sige! Pakibigay ang Learner Reference Number (LRN) mo para ma-check ko kung enrolled ka na."
                : "Sure! Please provide your Learner Reference Number (LRN) so I can check your enrollment status.";

            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => $responseText]);
        }

        /** 🎓 Step 5.1: Check subject grades intent */
        if (preg_match('/\b(grade|mark|subject|grades?|marka|markahan|grado|score)\b/i', $lower)) {
            // Always try to auto-detect the student LRN
            $LRN = session('LRN') ?? null;

            if (Auth::check() && Auth::user()->role->name === 'student' && !$LRN) {
                $student = \App\Models\Student::where('user_id', Auth::id())->first();
                if ($student && !empty($student->LRN)) {
                    session(['LRN' => $student->LRN]);
                    $LRN = $student->LRN;
                }
            }

            // Call grade checker directly — no need to ask for LRN
            return $this->checkSubjectGrade($request, $LRN, $language, $userId, $sessionId, $userIp, $question);
        }

        /** 🧩 Continue grade check if LRN pending */
        if (session('pending_grade_check') === true) {
            $input = preg_replace('/[^0-9]/', '', $question);
            if (strlen($input) === 12) {
                session(['LRN' => $input]);
                session()->forget('pending_grade_check');
                return $this->checkSubjectGrade($request, $input, $language, $userId, $sessionId, $userIp, null);
            }

            $responseText = $language === 'tagalog'
                ? "Pakilagay ang tamang 12-digit na LRN para mahanap ko ang iyong mga grado."
                : "Please enter your 12-digit LRN so I can look up your grades.";
            return response()->json(['answer' => $responseText]);
        }

        /** 6️⃣ AI-assisted answer with bilingual + scoped logic */
        try {
            $embeddings = Embedding::all(['content', 'embedding']);
            if ($embeddings->isEmpty()) {
                throw new \Exception('No embeddings found. Run php artisan rag:process first.');
            }

            $embedResp = $client->embeddings()->create([
                'model' => 'text-embedding-3-small',
                'input' => $question,
            ]);
            $qVector = $embedResp->embeddings[0]->embedding;

            $ranked = $embeddings->map(fn($item) => [
                'content' => $item->content,
                'score'   => $this->cosineSimilarity($qVector, $item->embedding),
            ])
            ->sortByDesc('score')
            ->take(3)
            ->pluck('content')
            ->toArray();

            $context = implode("\n---\n", $ranked);
            $answer = $this->runChainedAssistant($client, $question, $context, $sessionId, $userId, $userIp, $language);

            return response()->json(['answer' => $answer]);
        } catch (\Throwable $e) {
            \Log::error('🚨 SPENSYS error: ' . $e->getMessage());
            return response()->json([
                'answer' => '⚠️ Sorry, something went wrong. Please try again later.',
                'error'  => $e->getMessage(),
            ], 500);
        }
    }

    /** 🧩 Continue LRN verification */
    private function continueEnrollmentCheck(Request $request, $userId, $sessionId, $userIp, $question)
    {
        $language = session('preferred_language', 'english');
        $session = session();
        $input = preg_replace('/[^0-9]/', '', $question);

        if (strlen($input) === 12) {
            $LRN = $input;
            $session->put('LRN', $LRN);

            $student = \App\Models\Student::where('LRN', $LRN)->first();

            if ($student) {
                $masked = substr($LRN, -4);

                if ($student->is_passed === 1) {

                    // ✅ ENROLLED
                    $responseText = $language === 'tagalog'
                        ? "Oo, {$student->first_name} {$student->last_name}, officially enrolled ka na sa Nabua National High School Senior High School. (LRN nagtatapos sa {$masked}) 🎉"
                        : "Yes, {$student->first_name} {$student->last_name}, you are officially enrolled at Nabua National High School Senior High School. (LRN ending in {$masked}) 🎉";

                }
                elseif ($student->is_passed === 0) {

                    // ❌ REJECTED
                    $responseText = $language === 'tagalog'
                        ? "Paumanhin, ang iyong enrollment application ay *hindi tinanggap*.\n\n"
                            . "Ang desisyong ito ay maaaring dahil sa limitadong slots, eligibility requirements, "
                            . "o hindi kumpletong dokumento.\n\n"
                            . "Maaari kang makipag-ugnayan sa enrollment office para sa paglilinaw o gabay "
                            . "sa mga susunod na pagkakataon ng enrollment."
                        : "We’re sorry, but your enrollment application has been *rejected*.\n\n"
                            . "This decision may be due to limited slots, eligibility requirements, "
                            . "or incomplete documentation.\n\n"
                            . "You may contact the enrollment office for clarification or guidance "
                            . "on future enrollment opportunities.";

                }
                else {

                    // ⏳ PENDING
                    $responseText = $language === 'tagalog'
                        ? "May record ako na natagpuan, ngunit ang enrollment mo ay *pending pa*.\n\n"
                            . "Pakikumpleto ang mga kinakailangang dokumento o makipag-ugnayan sa registrar."
                        : "Your record was found, but your enrollment status is still *pending*.\n\n"
                            . "Please complete the required steps or contact the registrar for assistance.";

                }

            } else {
                $responseText = $language === 'tagalog'
                    ? "Wala akong nahanap na record gamit ang LRN na iyon. Siguraduhin na tama ang iyong numero o makipag-ugnayan sa registrar."
                    : "I couldn’t find any student record with that LRN. Please make sure your number is correct or contact the registrar.";
            }

            $session->forget(['pending_enrollment_check', 'LRN']);
            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => $responseText]);
        }

        $responseText = $language === 'tagalog'
            ? "Pakilagay ang tamang 12-digit na LRN para ma-verify ko ang status mo."
            : "Please enter your 12-digit LRN so I can verify your enrollment.";
        return response()->json(['answer' => $responseText]);
    }

   /** 🧮 Check subject grades (auto-LRN only, no manual request) */
    private function checkSubjectGrade(Request $request, ?string $LRN, string $language, ?int $userId, string $sessionId, string $userIp, ?string $question)
    {
        // ✅ Auto-use session LRN if available (for logged-in students)
        if (empty($LRN) && session()->has('LRN')) {
            $LRN = session('LRN');
        }

        // ✅ If still no LRN, just return a polite message — no prompt to provide one
       if (empty($LRN)) {
            $responseText = $language === 'tagalog'
                ? "Kailangan mong mag-login sa iyong student account muna bago ko ma-access ang iyong mga grado."
                : "You need to log in to your student account first before I can access your grades.";
            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => $responseText]);
        }

        // 🧭 Step 1: Get student record
        $student = \App\Models\Student::where('LRN', $LRN)->first();

        if (!$student) {
            $responseText = $language === 'tagalog'
                ? "Walang nahanap na record para sa LRN na iyon."
                : "I couldn’t find any record for that LRN.";
            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => $responseText]);
        }

        // 🧭 Step 2: Detect specific subject if user mentioned it
        $subjectQuery = null;
        if ($question) {
            if (preg_match('/math|mathematics|maths|math subject/i', $question)) $subjectQuery = 'math';
            elseif (preg_match('/english/i', $question)) $subjectQuery = 'english';
            elseif (preg_match('/science/i', $question)) $subjectQuery = 'science';
            elseif (preg_match('/filipino|tagalog/i', $question)) $subjectQuery = 'filipino';
            elseif (preg_match('/pe|physical education/i', $question)) $subjectQuery = 'pe';
        }

        // 🧭 Step 3: Fetch subject assignments with grades
        $subjectsQuery = \App\Models\StudentSubjectAssignment::where('student_id', $student->id)
            ->with('assignedSubject.subject')
            ->latest();

        if ($subjectQuery) {
            // ✅ Dynamic subject name detection (title for CoreSubject, name for Elective)
            $subjectsQuery->whereHas('assignedSubject.subject', function ($q) use ($subjectQuery) {
                $q->where(function ($inner) use ($subjectQuery) {
                    $inner->where('title', 'LIKE', "%{$subjectQuery}%")
                        ->orWhere('name', 'LIKE', "%{$subjectQuery}%");
                });
            });
        }

        $subjects = $subjectsQuery->get();

        if ($subjects->isEmpty()) {
            $responseText = $language === 'tagalog'
                ? "Wala akong nahanap na subject record para sa estudyanteng ito."
                : "I couldn’t find any subject records for this student.";
            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return response()->json(['answer' => $responseText]);
        }

        // 🧮 Step 4: Format grades properly
        if ($subjectQuery) {
            $sub = $subjects->first();
            $subjectModel = optional($sub->assignedSubject->subject);
            $subjectName = $subjectModel->title ?? $subjectModel->name ?? 'Unknown Subject';
            $average = collect([$sub->q1, $sub->q2, $sub->q3, $sub->q4])->filter()->avg();

            $responseText = $language === 'tagalog'
                ? "Ang iyong grado sa {$subjectName} ay " . number_format($average, 2) . "."
                : "Your grade in {$subjectName} is " . number_format($average, 2) . ".";
        } else {
            $responseText = $language === 'tagalog'
                ? "Narito ang mga subject at mga grado mo:\n"
                : "Here are your subjects and grades:\n";

            foreach ($subjects as $s) {
                $subjectModel = optional($s->assignedSubject->subject);
                $subjectName = $subjectModel->title ?? $subjectModel->name ?? 'Unknown';
                $average = collect([$s->q1, $s->q2, $s->q3, $s->q4])->filter()->avg();
                $responseText .= "{$subjectName}: " . number_format($average, 2) . "\n";
            }
        }

        // 🪪 Step 5: Add friendly confirmation if user is logged in
        if (Auth::check() && Auth::user()->role->name === 'student') {
            $masked = substr($LRN, -4);
            $prefix = $language === 'tagalog'
                ? "✅ Nahanap ko ang iyong record base sa iyong account (LRN nagtatapos sa {$masked}).\n\n"
                : "✅ I’ve found your record based on your account (LRN ending in {$masked}).\n\n";
            $responseText = $prefix . $responseText;
        }

        // 💾 Step 6: Save conversation
        $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
        return response()->json(['answer' => nl2br($responseText)]);
    }




    /** 🤖 Scope classifier (bilingual-aware) */
    private function aiJudgeScope(\OpenAI\Client $client, string $question, string $language = 'english'): bool
        {
            try {
                // Expanded bilingual prompt
                $promptIntro = $language === 'tagalog'
                    ? "Ikaw ay isang matalinong tagasuri ng tanong. Alamin kung ang tanong ng user ay may kaugnayan sa Nabua National High School — kabilang ang anumang impormasyon tungkol sa paaralan, enrollment, Senior High School (SHS), mga strand, requirements, admission, contact details, o anumang serbisyo ng paaralan. Sagutin lamang ng 'oo' o 'hindi'."
                    : "You are a smart and strict classifier. Determine if the user's question is related to Nabua National High School — including school information, enrollment, Senior High School (SHS), tracks, requirements, admission, contact details, or any school services. Reply ONLY with 'yes' or 'no'.";

                $classification = [
                    ['role' => 'system', 'content' => $promptIntro],
                    ['role' => 'user', 'content' => $question],
                ];

                $resp = $client->chat()->create([
                    'model' => 'gpt-4o-mini',
                    'temperature' => 0,
                    'max_tokens' => 5,
                    'messages' => $classification,
                ]);

                $ans = strtolower(trim($resp->choices[0]->message->content ?? 'yes'));
                return str_contains($ans, 'yes') || str_contains($ans, 'oo');
            } catch (\Throwable $e) {
                \Log::error('Scope Judge error: ' . $e->getMessage());
                return true; // Default to "yes" if AI classification fails
            }
        }


    /** 🧠 Load conversation memory */
    private function loadConversationMemory(string $sessionId, int $limit = 6): array
    {
        return Conversation::query()
            ->where('session_id', $sessionId)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get()
            ->reverse()
            ->map(fn($msg) => [
                'role' => $msg->role,
                'content' => $msg->content,
            ])
            ->toArray();
    }

    /** 💬 Chained assistant (bilingual + scoped) */
    private function runChainedAssistant(\OpenAI\Client $client, string $question, string $context, string $sessionId, ?int $userId, string $userIp, string $language)
    {
        if (preg_match('/nabua|nnhs|school|enroll|strand|track|shs|student|requirement|admission|register|apply|cluster|electives|core|LRN|principal|public|private|approved|pay|log in|login/i', $question)) {
            $isInScope = true;
        } else {
            $isInScope = $this->aiJudgeScope($client, $question, $language);
        }

        if (!$isInScope) {
            $responseText = $language === 'tagalog'
                ? "Pasensya na, pero maaari lamang akong tumulong sa mga tanong tungkol sa proseso ng enrollment o Senior High School sa Nabua National High School."
                : "I'm sorry, but I can only help with questions related to the enrollment process or Senior High School offerings at Nabua National High School.";
            $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $responseText);
            return $responseText;
        }

        $languagePrompt = $language === 'tagalog'
            ? "Laging sumagot sa malinaw, maikli, at magalang na Tagalog. Iwasan ang sobrang teknikal na salita."
            : "Always respond in clear, concise, and polite English. Avoid overly technical language.";

        $messages = [
            ['role' => 'system', 'content' => "You are SPENSYS, the enrollment assistant for Nabua National High School (NNHS) Senior High School."],
            ['role' => 'system', 'content' => $languagePrompt],
            ['role' => 'system', 'content' => "OFFICIAL CONTEXT:\n{$context}"],
        ];

        $history = $this->loadConversationMemory($sessionId);
        foreach ($history as $m) {
            if ($m['role'] !== 'system') {
                $messages[] = $m;
            }
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        $response = $client->chat()->create([
            'model'       => 'gpt-4o-mini',
            'temperature' => 0.3,
            'max_tokens'  => 700,
            'messages'    => $messages,
        ]);

        $answer = trim($response->choices[0]->message->content ?? 'Sorry, I could not process that question.');
        $this->storeConversation($userId, $sessionId, $userIp, 'assistant', $answer);
        return $answer;
    }

    

    /** 💾 Store chat */
    private function storeConversation($userId, $sessionId, $userIp, $role, $content)
    {
        Conversation::create([
            'user_id'    => $userId,
            'session_id' => $sessionId,
            'ip_address' => $userIp,
            'role'       => $role,
            'content'    => $content,
        ]);
    }

    /** 🧮 Cosine similarity */
    private function cosineSimilarity(array $v1, array $v2): float
    {
        $dot = $normA = $normB = 0.0;
        $len = min(count($v1), count($v2));
        for ($i = 0; $i < $len; $i++) {
            $dot += $v1[$i] * $v2[$i];
            $normA += pow($v1[$i], 2);
            $normB += pow($v2[$i], 2);
        }
        return ($normA && $normB) ? $dot / (sqrt($normA) * sqrt($normB)) : 0.0;
    }
}
