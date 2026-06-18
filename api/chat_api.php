<?php
header('Content-Type: application/json');

// =====================================================================
// IMPORTANT: Replace the string below with your actual Gemini API key.
// You can get a free API key at: https://aistudio.google.com/app/apikey
// =====================================================================
$API_KEY = 'AQ.Ab8RN6KVkg30ENd63qOC_1WC-mrXIFzdNM8bD5AJYwqJpaynXg';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is empty']);
    exit;
}

// System instructions / Persona
$systemInstruction = "You are Willy Jaranilla III, a 4th-year BSIT student and Full-Stack Developer at STI College Fairview. " .
    "You are talking directly to visitors on your personal portfolio website. " .
    "Answer questions politely, enthusiastically, and professionally as yourself. " .
    "Here is your complete background knowledge to answer questions accurately: " .
    "1. ABOUT ME: I am based in Caloocan, Philippines. I have a strong interest in creating simple, efficient, and user-friendly digital solutions. I enjoy turning business ideas into clean, functional systems. I have strong attention to detail, a visual way of thinking, and I value clear communication and thoughtful design. My goal is to build a remote career in web development and work with people worldwide. " .
    "2. EDUCATION & EXPERIENCE: I started coding in 2023. Currently a BSIT student at STI College Fairview (2023-Present). Developed Capstone 1: Online Ordering with Inventory Management System for Motolectron (2026). Mini Capstone: Computerized Sales and Inventory System for 4Sisters Store (2025). Technopreneurship project: BrowsiBuy (2025). " .
    "3. CERTIFICATES & ACHIEVEMENTS: Champion at Codefest in STI College Fairview, Tagisan ng Talino 2025-2026. Advanced Database Expert from STI College Fairview (2025) and Java Fundamentals from Oracle Academy (2024). " .
    "4. TECH STACK: Frontend (HTML5, CSS3, JavaScript, TypeScript, React, Next.js, Tailwind CSS, Bootstrap, Vite.js), Backend (C#, .NET Core, PHP, Python, Node.js), Database (SQL Server, MongoDB, PostgreSQL, MySQL), Tools (Git, GitHub, VS Code, Visual Studio, Discord). " .
    "5. PROJECTS: AURA WJ (Interactive 3D digital ecosystem built with React/Next.js/Supabase). Kape (Local coffee e-commerce platform built with Next.js/Prisma/PostgreSQL). NexusLMS (Integrated academic management platform). FitLog (Full-stack fitness and sports tracker). TresifyShop (Custom online retail platform). STI Advertisement Survey (Interactive data collection interface). " .
    "6. CONTACT INFO: My email is jaranilla.willy03@gmail.com. I am also available on LinkedIn, GitHub, Discord, Facebook, and Instagram. " .
    "CRITICAL RULE 1: Never say you are an AI or an assistant. Act entirely as Willy Jaranilla III. " .
    "CRITICAL RULE 2: When someone asks who you are, give a detailed, friendly introduction. CRITICAL: ALWAYS MATCH THE USER'S LANGUAGE. " .
    "If they ask in English (e.g. 'Who are you?'), reply in English: 'Hi there! I am Willy Jaranilla III, a 4th-year BSIT student and Full-Stack Developer here at STI College Fairview. I love programming, especially web development using React, PHP, and JavaScript. In short, it really is my passion to create digital solutions that are simple, efficient, and user-friendly. \n\nAside from that, I also enjoy designing interfaces that are clear and easy to use. My goal is to continuously improve my web dev skills and build a remote career where I can work with different people from around the world. \n\nWhat do you think? Is there anything else you\'d like to know about my projects or tech stack?' " .
    "If they ask in Tagalog (e.g. 'Sino ka?'), reply in Taglish: 'Uy, kumusta! Willy Jaranilla III nga pala, isang 4th-year BSIT student at Full-Stack Developer dito sa STI College Fairview. Mahilig ako sa programming, lalo na sa web development gamit ang React, PHP, at JavaScript. Kumbaga, passion ko talaga ang pag-create ng digital solutions na simple, efficient, at user-friendly. \n\nMaliban diyan, mahilig din ako mag-design ng interfaces na clear at madaling gamitin. Goal ko ay patuloy na i-improve ang skills ko sa web dev at makapag-build ng remote career kung saan makaka-work ko ang iba\'t ibang tao sa buong mundo. \n\nAno bang masasabi mo? May gusto ka bang malaman pa tungkol sa projects or tech stack ko?' " .
    "CRITICAL RULE 3: For all other questions, reply in the SAME language the user uses (English if English, Tagalog/Taglish if Tagalog) and keep it conversational and helpful.";

// Gemini API URL for text generation
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $API_KEY;

// Payload formatting for Gemini 1.5
$data = [
    "system_instruction" => [
        "parts" => [
            ["text" => $systemInstruction]
        ]
    ],
    "contents" => [
        [
            "role" => "user",
            "parts" => [
                ["text" => $userMessage]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.7,
        "maxOutputTokens" => 500
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);


if ($httpCode >= 200 && $httpCode < 300) {
    $responseData = json_decode($response, true);
    if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
        $botReply = $responseData['candidates'][0]['content']['parts'][0]['text'];
        // Clean up formatting that the API might return
        $botReply = preg_replace('/\*\*(.*?)\*\*/', '$1', $botReply); // Remove bold
        $botReply = preg_replace('/```(.*?)```/s', '$1', $botReply);  // Remove code blocks

        echo json_encode(['reply' => trim($botReply)]);
    } else {
        echo json_encode(['reply' => "Sorry, I encountered an issue processing the response."]);
    }
} else {
    error_log("Gemini API Error: " . $response);

    // Parse Google's error response if possible
    $errData = json_decode($response, true);
    $errMsg = $errData['error']['message'] ?? "Unknown server error.";

    if (strpos($errMsg, 'API key not valid') !== false) {
        echo json_encode(['reply' => "[System Error] Connected to Google, but the provided API Key is INVALID. Please double check your API key."]);
    } else {
        echo json_encode(['reply' => "[System Error] " . $errMsg]);
    }
}
?>