<?php
declare(strict_types=1);

/**
 * Engine pencocokan intent sederhana (terinspirasi konsep NLU pada Rasa).
 */
final class ChatbotEngine
{
    private const CONFIDENCE_THRESHOLD = 0.40;
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Memproses pesan pengguna, mencocokkan intent, dan menyimpan percakapan ke SQL.
     *
     * @return array{
     *   reply: string,
     *   intent: string,
     *   confidence: float,
     *   quick_replies: string[]
     * }
     */
    public function handleMessage(string $sessionId, string $userMessage): array
    {
        $trimmed = trim($userMessage);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Pesan tidak boleh kosong.');
        }

        $match = $this->matchIntent($trimmed);
        $replyText = $this->renderDynamicVariables($match['response']);

        $this->saveMessage($sessionId, 'user', $trimmed, $match['intent'], $match['confidence']);
        $this->saveMessage($sessionId, 'bot', $replyText, $match['intent'], $match['confidence']);

        return [
            'reply' => $replyText,
            'intent' => $match['intent'],
            'confidence' => $match['confidence'],
            'quick_replies' => $match['quick_replies'],
        ];
    }

    /**
     * @return array{intent: string, confidence: float, response: string, quick_replies: string[]}
     */
    public function matchIntent(string $rawInput): array
    {
        $normalizedInput = $this->normalizeText($rawInput);
        $intents = $this->pdo->query('SELECT intent_name, patterns, response, quick_replies FROM intents')->fetchAll();

        $bestScore = 0.0;
        $bestIntent = null;

        foreach ($intents as $row) {
            $patterns = array_filter(array_map('trim', explode('|', (string) $row['patterns'])));
            foreach ($patterns as $pattern) {
                $score = $this->scorePattern($normalizedInput, $this->normalizeText($pattern));
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestIntent = $row;
                }
            }
        }

        if ($bestIntent === null || $bestScore < self::CONFIDENCE_THRESHOLD) {
            return [
                'intent' => 'nlu_fallback',
                'confidence' => round($bestScore, 2),
                'response' => 'Maaf, saya belum memahami maksud pesan tersebut. Coba ketik "bantuan" atau tambahkan intent baru di panel sebelah kiri.',
                'quick_replies' => ['Bantuan', 'Siapa kamu?', 'Jam berapa sekarang?'],
            ];
        }

        return [
            'intent' => (string) $bestIntent['intent_name'],
            'confidence' => round(min(1.0, $bestScore), 2),
            'response' => (string) $bestIntent['response'],
            'quick_replies' => $this->parseQuickReplies($bestIntent['quick_replies'] ?? null),
        ];
    }

    private function scorePattern(string $input, string $pattern): float
    {
        if ($input === '' || $pattern === '') {
            return 0.0;
        }

        if ($input === $pattern) {
            return 1.0;
        }

        $quoted = preg_quote($pattern, '/');
        if (preg_match('/(?:^|\s)' . $quoted . '(?:$|\s)/', $input) === 1) {
            $lengthRatio = min(1.0, strlen($pattern) / max(1, strlen($input)));
            return 0.82 + (0.14 * $lengthRatio);
        }

        $inputTokens = $this->tokenize($input);
        $patternTokens = $this->tokenize($pattern);
        $commonTokens = array_intersect($inputTokens, $patternTokens);

        $tokenScore = 0.0;
        if (count($patternTokens) > 0 && count($commonTokens) > 0) {
            $recall = count($commonTokens) / count($patternTokens);
            $precision = count($commonTokens) / max(1, count($inputTokens));
            $tokenScore = (0.65 * $recall) + (0.20 * $precision);
        }

        similar_text($input, $pattern, $percent);
        $similarityScore = ($percent / 100.0) * 0.78;

        return max($tokenScore, $similarityScore);
    }

    private function normalizeText(string $text): string
    {
        $lower = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
        $cleaned = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $lower) ?? $lower;
        $collapsed = preg_replace('/\s+/', ' ', trim($cleaned)) ?? trim($cleaned);
        return $collapsed;
    }

    /**
     * @return string[]
     */
    private function tokenize(string $normalized): array
    {
        if ($normalized === '') {
            return [];
        }
        return array_values(array_unique(explode(' ', $normalized)));
    }

    private function renderDynamicVariables(string $template): string
    {
        $tz = new DateTimeZone('Asia/Jakarta');
        $now = new DateTimeImmutable('now', $tz);

        $replacements = [
            '{{DATE}}' => $now->format('d-m-Y'),
            '{{TIME}}' => $now->format('H:i'),
        ];

        return strtr($template, $replacements);
    }

    /**
     * @return string[]
     */
    private function parseQuickReplies(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode('|', $raw))));
    }

    private function saveMessage(
        string $sessionId,
        string $sender,
        string $message,
        ?string $intent,
        ?float $confidence
    ): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO messages (session_id, sender, message, matched_intent, confidence)
             VALUES (:session_id, :sender, :message, :matched_intent, :confidence)'
        );
        $stmt->execute([
            ':session_id' => $sessionId,
            ':sender' => $sender,
            ':message' => $message,
            ':matched_intent' => $intent,
            ':confidence' => $confidence,
        ]);
    }
}
