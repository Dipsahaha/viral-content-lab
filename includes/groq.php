<?php
require_once dirname(__DIR__) . '/config.php';

class Groq {

    public static function generate(string $prompt, float $temperature = 0.8, int $maxTokens = 2048, ?callable $streamCallback = null): array {
        if (GROQ_API_KEY === 'your_groq_api_key_here' || empty(GROQ_API_KEY)) {
            return ['success' => false, 'error' => 'Groq API key not configured. Add your key in config.php'];
        }

        $payload = [
            'model'       => GROQ_MODEL,
            'messages'    => [['role' => 'user', 'content' => $prompt]],
            'temperature' => $temperature,
            'max_tokens'  => $maxTokens,
        ];

        if ($streamCallback !== null) {
            $payload['stream'] = true;
        }

        $ch = curl_init(GROQ_API_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . GROQ_API_KEY,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        if ($streamCallback !== null) {
            $fullText = '';
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
            curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($ch, $data) use ($streamCallback, &$fullText) {
                $lines = explode("\n", $data);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (strpos($line, 'data: ') === 0) {
                        $jsonStr = substr($line, 6);
                        if ($jsonStr === '[DONE]') continue;
                        $arr = json_decode($jsonStr, true);
                        if (isset($arr['choices'][0]['delta']['content'])) {
                            $chunk = $arr['choices'][0]['delta']['content'];
                            $fullText .= $chunk;
                            call_user_func($streamCallback, $chunk); 
                        }
                    }
                }
                return strlen($data);
            });

            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError) return ['success' => false, 'error' => 'Network error: ' . $curlError];
            if ($httpCode !== 200) return ['success' => false, 'error' => 'AI generation failed (HTTP ' . $httpCode . ')'];

            return [
                'success' => true,
                'text'    => $fullText,
                'model'   => GROQ_MODEL,
                'tokens'  => 0,
            ];
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return ['success' => false, 'error' => 'Network error: ' . $curlError];
        }

        $data = json_decode($response, true);

        if ($httpCode === 429) {
            return ['success' => false, 'error' => 'Rate limit reached. Please wait a moment and try again.'];
        }

        if ($httpCode === 401) {
            return ['success' => false, 'error' => 'Invalid Groq API key. Check your config.php'];
        }

        if ($httpCode !== 200) {
            $msg = $data['error']['message'] ?? 'AI generation failed (HTTP ' . $httpCode . ')';
            return ['success' => false, 'error' => $msg];
        }

        $text = $data['choices'][0]['message']['content'] ?? '';
        if (empty($text)) {
            return ['success' => false, 'error' => 'AI returned an empty response. Try again.'];
        }

        return [
            'success' => true,
            'text'    => $text,
            'model'   => $data['model'] ?? GROQ_MODEL,
            'tokens'  => $data['usage']['total_tokens'] ?? 0,
        ];
    }

    public static function viralIdeas(array $p, ?callable $streamCallback = null): array {
        $count    = (int)($p['count']   ?? 5);
        $niche    = htmlspecialchars($p['niche']       ?? '');
        $platform = htmlspecialchars($p['platform']    ?? 'TikTok');
        $type     = htmlspecialchars($p['contentType'] ?? 'any');
        $tone     = htmlspecialchars($p['tone']        ?? 'engaging');
        $lang     = htmlspecialchars($p['language']    ?? 'English');

        $prompt = "You are a viral content strategist. 
Write the final output entirely in {$lang}.

Generate {$count} HIGHLY VIRAL content ideas for:
- Niche: {$niche}
- Platform: {$platform}
- Content Type: {$type}
- Tone: {$tone}

For each idea provide:
1. TITLE: Compelling title (max 10 words)
2. HOOK: Irresistible opening hook (1-2 sentences)
3. CONCEPT: Core concept in 2-3 sentences
4. WHY IT GOES VIRAL: What makes this shareable
5. VIRAL POTENTIAL: Score from 1-10

Format as numbered list. Focus on emotional triggers, controversy, relatability, or shock value.";

        return self::generate($prompt, 0.9, 2000, $streamCallback);
    }

    public static function hookGenerator(array $p, ?callable $streamCallback = null): array {
        $topic    = htmlspecialchars($p['topic']    ?? '');
        $platform = htmlspecialchars($p['platform'] ?? 'TikTok');
        $hookType = htmlspecialchars($p['hookType'] ?? 'mixed');
        $audience = htmlspecialchars($p['audience'] ?? 'general social media users');
        $lang     = htmlspecialchars($p['language'] ?? 'English');

        $prompt = "You are a master copywriter specializing in viral social media hooks that stop the scroll.
Write the final output entirely in {$lang}.

Generate 8 high-converting hooks for:
- Topic: {$topic}
- Platform: {$platform}
- Hook Style: {$hookType}
- Target Audience: {$audience}

For each hook:
HOOK: [The actual hook text - under 15 words]
TYPE: [curiosity/controversy/value/story/shock/question/challenge]
WHY IT WORKS: [1 sentence explanation]

Make hooks punchy, specific, and designed to stop scrolling immediately.";

        return self::generate($prompt, 0.85, 1500, $streamCallback);
    }

    public static function scriptGenerator(array $p, ?callable $streamCallback = null): array {
        $topic    = htmlspecialchars($p['topic']    ?? '');
        $platform = htmlspecialchars($p['platform'] ?? 'TikTok');
        $duration = htmlspecialchars($p['duration'] ?? '60 seconds');
        $style    = htmlspecialchars($p['style']    ?? 'edutainment');
        $cta      = htmlspecialchars($p['cta']      ?? 'follow for more');
        $lang     = htmlspecialchars($p['language'] ?? 'English');

        $prompt = "You are an elite content creator who writes viral scripts.
Write the final script entirely in {$lang}.

Write a complete, ready-to-film script:
- Topic: {$topic}
- Platform: {$platform}
- Duration: {$duration}
- Style: {$style}
- CTA: {$cta}

Format:
[HOOK - 0-3 seconds]
[SETUP - 3-15 seconds]
[CONTENT - 15-50 seconds]
[CLIMAX - 50-55 seconds]
[CTA - 55-60 seconds]

Include exact words, [stage directions], (emotional beats), {b-roll suggestions}.
Write conversationally — contractions are good. Optimize for high watch-time retention.";

        return self::generate($prompt, 0.75, 2500, $streamCallback);
    }

    public static function thumbnailIdeas(array $p, ?callable $streamCallback = null): array {
        $title   = htmlspecialchars($p['title']   ?? '');
        $niche   = htmlspecialchars($p['niche']   ?? 'general');
        $emotion = htmlspecialchars($p['emotion'] ?? 'curiosity');
        $style   = htmlspecialchars($p['style']   ?? 'bold high-contrast');
        $lang    = htmlspecialchars($p['language']?? 'English');

        $prompt = "You are a YouTube thumbnail designer creating thumbnails with 10%+ click-through rates.
Write the final output entirely in {$lang}.

Generate 6 thumbnail concepts for:
- Video Title: {$title}
- Niche: {$niche}
- Desired Emotion: {$emotion}
- Style: {$style}

For each thumbnail:
THUMBNAIL #[N]:
LAYOUT: [Visual composition and layout]
MAIN VISUAL: [Central image/subject]
FACE/EXPRESSION: [Expression and position if applicable]
TEXT OVERLAY: [Exact text, font style, size hierarchy]
COLOR SCHEME: [Primary colors, contrast, background]
GRAPHIC ELEMENTS: [Arrows, borders, emojis, callouts]
CLICK TRIGGER: [Psychological trigger making it irresistible]
STYLE REF: [Reference creator style]

Make them bold, high-contrast, emotionally charged, optimized for mobile.";

        return self::generate($prompt, 0.85, 2000, $streamCallback);
    }

    public static function seoOptimizer(array $p, ?callable $streamCallback = null): array {
        $title    = htmlspecialchars($p['title']    ?? '');
        $platform = htmlspecialchars($p['platform'] ?? 'YouTube');
        $keywords = htmlspecialchars($p['keywords'] ?? 'general');
        $lang     = htmlspecialchars($p['language'] ?? 'English');

        $prompt = "You are an expert social media SEO specialist and algorithm hacker.
Write the final output entirely in {$lang}.

Create a highly optimized description and tag set for:
- Title/Topic: {$title}
- Platform: {$platform}
- Target Keywords: {$keywords}

Provide:
1. SEO DESCRIPTION: A highly engaging, algorithm-friendly description.
2. HASHTAGS: 5-7 highly targeted hashtags.
3. SEARCH TAGS: 15 comma-separated backend tags optimized for search volume.
4. PINNED COMMENT: A suggested pinned comment to drive engagement.

Make it ready to copy and paste. Use persuasive copywriting and maximize search discoverability.";

        return self::generate($prompt, 0.75, 1500, $streamCallback);
    }

    public static function viralScore(array $p, ?callable $streamCallback = null): array {
        $content  = htmlspecialchars($p['content']     ?? '');
        $platform = htmlspecialchars($p['platform']    ?? 'TikTok');
        $type     = htmlspecialchars($p['contentType'] ?? 'hook/title');
        $lang     = htmlspecialchars($p['language']    ?? 'English');

        $prompt = "You are a viral content analyst with deep expertise in social media algorithms.
Write the final analysis entirely in {$lang}.

Analyze this content for viral potential:
---
{$content}
---
Platform: {$platform}
Content Type: {$type}

Provide detailed viral analysis:
## OVERALL VIRAL SCORE: [X/100]
### CATEGORY BREAKDOWN:
- Hook Strength: [X/20]
- Emotional Trigger: [X/20]
- Shareability: [X/20]
- Trend Alignment: [X/20]
- Algorithm Optimization: [X/20]

### STRENGTHS:
[3-4 things driving virality]
### WEAKNESSES:
[2-3 things holding it back]
### OPTIMIZATION SUGGESTIONS:
[5 specific actionable improvements]
### VERDICT:
[2-3 sentence final assessment]";

        return self::generate($prompt, 0.6, 2000, $streamCallback);
    }

    public static function shortForm(array $p, ?callable $streamCallback = null): array {
        $topic    = htmlspecialchars($p['topic']    ?? '');
        $platform = htmlspecialchars($p['platform'] ?? 'Twitter/X and LinkedIn');
        $formats  = htmlspecialchars($p['formats']  ?? 'mixed');
        $count    = (int)($p['count'] ?? 5);
        $lang     = htmlspecialchars($p['language'] ?? 'English');

        $prompt = "You are a short-form content specialist creating bite-sized content that dominates feeds.
Write the final content entirely in {$lang}.

Create {$count} pieces of ready-to-post short-form content:
- Topic: {$topic}
- Platform: {$platform}
- Formats: {$formats}

For each piece:
---
FORMAT: [Format Type]
CONTENT:
[The actual post content, ready to copy-paste]

HASHTAGS: [3-5 relevant hashtags]
ENGAGEMENT HOOK: [Question or CTA to boost comments]
---

Make each: platform-native in tone, optimized for engagement, standalone (no context needed), action-driving.";

        return self::generate($prompt, 0.85, 2500, $streamCallback);
    }
}