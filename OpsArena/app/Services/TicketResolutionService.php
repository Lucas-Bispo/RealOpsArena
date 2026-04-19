<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Repositories\TicketResponseRepositoryInterface;
use App\Contracts\Services\TicketResolutionServiceInterface;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service responsible for scoring ticket answers and persisting the outcome.
 */
class TicketResolutionService implements TicketResolutionServiceInterface
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected TicketResponseRepositoryInterface $ticketResponseRepository,
    ) {}

    /**
     * Evaluate and persist a submitted response for the provided ticket.
     *
     * @param  array<string, mixed>  $payload
     */
    public function resolve(Ticket $ticket, User $user, array $payload): TicketResponse
    {
        /** @var TicketResponse $response */
        $response = DB::transaction(function () use ($ticket, $user, $payload): TicketResponse {
            $evaluation = $this->evaluate($ticket, $payload);
            $attempts = $ticket->attempts_count + 1;

            $response = $this->ticketResponseRepository->createForTicket($ticket, $user, [
                'selected_option' => $payload['selected_option'] ?? null,
                'command_text' => $payload['command_text'] ?? null,
                'free_text_answer' => $payload['free_text_answer'] ?? null,
                'evaluation_metadata' => $evaluation['evaluation_metadata'],
                'is_correct' => $evaluation['is_correct'],
                'score' => $evaluation['score'],
                'time_spent_seconds' => $payload['time_spent_seconds'],
                'feedback' => $evaluation['feedback'],
                'explanation' => $evaluation['explanation'],
                'submitted_at' => now(),
            ]);

            $this->ticketRepository->updateRuntimeState($ticket, [
                'attempts_count' => $attempts,
                'time_spent_seconds' => $ticket->time_spent_seconds + (int) $payload['time_spent_seconds'],
                'score' => max($ticket->score ?? 0, $evaluation['score']),
                'answered_at' => now(),
                'status' => $this->determineNextStatus($evaluation['is_correct'], $attempts)->value,
                'resolved_at' => $evaluation['is_correct'] ? now() : null,
            ]);

            return $response;
        });

        return $response;
    }

    /**
     * Evaluate the submitted payload against the ticket solution.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function evaluate(Ticket $ticket, array $payload): array
    {
        /** @var array{keywords?: array<int, string>, recommended_option?: string} $solution */
        $solution = $ticket->expected_solution;
        $recommendedOption = $solution['recommended_option'] ?? null;
        $keywords = $solution['keywords'] ?? [];

        $freeformText = Str::lower(trim(
            implode(' ', array_filter([
                $payload['command_text'] ?? null,
                $payload['free_text_answer'] ?? null,
            ]))
        ));

        $matchedKeywords = array_values(array_filter(
            $keywords,
            static fn (string $keyword): bool => Str::contains($freeformText, Str::lower($keyword))
        ));

        $keywordScore = count($keywords) > 0
            ? (int) round((count($matchedKeywords) / count($keywords)) * 60)
            : 0;

        $optionScore = ($payload['selected_option'] ?? null) === $recommendedOption ? 40 : 0;
        $score = min(100, $keywordScore + $optionScore);
        $minimumKeywordHits = count($keywords) > 0 ? max(1, (int) ceil(count($keywords) / 2)) : 0;
        $isCorrect = $score >= 70 && count($matchedKeywords) >= $minimumKeywordHits;

        $missingKeywords = array_values(array_diff($keywords, $matchedKeywords));

        return [
            'score' => $score,
            'is_correct' => $isCorrect,
            'feedback' => $isCorrect
                ? 'Resposta validada com sucesso. A análise indica que você identificou a linha de correção esperada.'
                : 'A resposta ainda não atingiu a correção esperada. Revise a causa raiz e refine a proposta de resolução.',
            'explanation' => $this->buildExplanation($ticket, $matchedKeywords, $missingKeywords, $recommendedOption),
            'evaluation_metadata' => [
                'recommended_option' => $recommendedOption,
                'matched_keywords' => $matchedKeywords,
                'missing_keywords' => $missingKeywords,
                'keyword_score' => $keywordScore,
                'option_score' => $optionScore,
            ],
        ];
    }

    /**
     * Build a human-readable explanation for the evaluated answer.
     *
     * @param  array<int, string>  $matchedKeywords
     * @param  array<int, string>  $missingKeywords
     */
    protected function buildExplanation(
        Ticket $ticket,
        array $matchedKeywords,
        array $missingKeywords,
        ?string $recommendedOption,
    ): string {
        $matchedText = count($matchedKeywords) > 0
            ? 'Sinais corretos encontrados: '.implode(', ', $matchedKeywords).'.'
            : 'Nenhuma palavra-chave crítica da solução esperada foi identificada.';

        $missingText = count($missingKeywords) > 0
            ? 'Pontos ainda ausentes: '.implode(', ', $missingKeywords).'.'
            : 'Todos os sinais críticos configurados para este cenário foram cobertos.';

        $optionText = $recommendedOption !== null
            ? "A alternativa operacional esperada para este cenário é {$recommendedOption}."
            : 'Este cenário depende principalmente da análise textual e dos comandos propostos.';

        return "No incidente de {$ticket->aws_service}, a resposta precisa equilibrar diagnóstico e correção segura. {$optionText} {$matchedText} {$missingText}";
    }

    /**
     * Determine the next lifecycle state for the ticket.
     */
    protected function determineNextStatus(bool $isCorrect, int $attempts): TicketStatus
    {
        if ($isCorrect) {
            return TicketStatus::RESOLVED;
        }

        return $attempts >= 3
            ? TicketStatus::FAILED
            : TicketStatus::IN_REVIEW;
    }
}
