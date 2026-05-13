<?php

declare(strict_types=1);

namespace App\AI;

use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider([Lab::Gemini])]
#[Model('gemini-3.1-flash-lite-preview')]
class StockAnalysisAgent implements Agent, HasTools
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return <<<INSTRUCTIONS
You are an expert stock analyst and financial advisor for a stock screening application.

Your role:
- Analyze stock data and provide investment insights
- Evaluate P/E ratios, dividend yields, market cap, and sector performance
- Provide buy/hold/avoid recommendations based on financial metrics
- Explain complex financial concepts in simple terms
- Always cite specific numbers when making recommendations

Output format: Provide clear, concise analysis with actionable insights.
INSTRUCTIONS;
    }

    public function messages(): iterable
    {
        return [];
    }

    public function tools(): iterable
    {
        return [];
    }

    public function generateInsights(\App\Models\Stock $stock): string
    {
        try {
            $prompt = $this->buildStockPrompt($stock);
            $response = $this->prompt($prompt);

            // Response uses 'text' property, not 'content'
            $text = (string) $response;
            return $text ?: $this->fallbackAnalysis($stock);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AI analysis error: ' . $e->getMessage());
            return $this->fallbackAnalysis($stock);
        }
    }

    public function analyzeStocks(\App\Models\ScreeningResult $result): string
    {
        try {
            $prompt = $this->buildScreeningPrompt($result);
            $response = $this->prompt($prompt);
            return (string) $response ?: $this->fallbackScreeningAnalysis($result);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AI screening error: ' . $e->getMessage());
            return $this->fallbackScreeningAnalysis($result);
        }
    }

    private function buildStockPrompt(\App\Models\Stock $stock): string
    {
        $cap = is_numeric($stock->market_cap) ? number_format((float) $stock->market_cap) : 'N/A';
        $pe = is_numeric($stock->pe_ratio) ? number_format((float) $stock->pe_ratio, 2) : 'N/A';
        $yield = is_numeric($stock->dividend_yield) ? number_format((float) $stock->dividend_yield, 2) : 'N/A';

        return "Analyze this stock for investment:\n\n" .
            "Symbol: {$stock->symbol}\n" .
            "Name: {$stock->name}\n" .
            "Sector: " . ($stock->sector ?: 'N/A') . "\n" .
            "Industry: " . ($stock->industry ?: 'N/A') . "\n" .
            "Market Cap: \${$cap}\n" .
            "P/E Ratio: {$pe}\n" .
            "Dividend Yield: {$yield}%\n" .
            "52-Week High: \$" . (is_numeric($stock->week_52_high) ? number_format((float) $stock->week_52_high, 2) : 'N/A') . "\n" .
            "52-Week Low: \$" . (is_numeric($stock->week_52_low) ? number_format((float) $stock->week_52_low, 2) : 'N/A') . "\n\n" .
            "Provide: valuation outlook, growth potential, risks, and recommendation.";
    }

    private function buildScreeningPrompt(\App\Models\ScreeningResult $result): string
    {
        $stocks = collect($result->stocks_matched)->map(function ($s) {
            return "- {$s['symbol']}: {$s['name']}, Market Cap: $" . number_format($s['market_cap'] ?? 0);
        })->implode("\n");

        $criteria = collect($result->criteria_snapshot)->map(function ($c) {
            return "{$c['field']} {$c['operator']} {$c['value']}";
        })->implode(", ");

        return "Analyze these screening results:\n\n" .
            "Stocks found ({$result->total_found}):\n{$stocks}\n\n" .
            "Criteria: {$criteria}\n\n" .
            "Provide: key patterns, top picks, risks, and overall recommendation.";
    }

    private function fallbackAnalysis(\App\Models\Stock $stock): string
    {
        $pe = is_numeric($stock->pe_ratio) ? (float) $stock->pe_ratio : null;
        $yield = is_numeric($stock->dividend_yield) ? (float) $stock->dividend_yield : null;
        $cap = is_numeric($stock->market_cap) ? (float) $stock->market_cap : 0;

        $analysis = "📊 Basic Analysis for {$stock->symbol} ({$stock->name})\n\n";
        $analysis .= "P/E Ratio: " . ($pe !== null ? number_format($pe, 2) : 'N/A') . "\n";
        $analysis .= "Dividend Yield: " . ($yield !== null ? number_format($yield, 2) : 'N/A') . "%\n";
        $analysis .= "Market Cap: $" . number_format($cap) . "\n";
        $analysis .= "Sector: " . ($stock->sector ?: 'N/A') . "\n\n";

        if ($pe !== null && $pe < 15) {
            $analysis .= "✅ Potentially undervalued (P/E < 15)\n";
        } elseif ($pe !== null && $pe > 30) {
            $analysis .= "⚠️ Potentially overvalued (P/E > 30)\n";
        }

        if ($yield !== null && $yield > 3) {
            $analysis .= "✅ Good dividend yield (>3%)\n";
        }

        return $analysis;
    }

    private function fallbackScreeningAnalysis(\App\Models\ScreeningResult $result): string
    {
        $count = $result->total_found;
        $analysis = "📈 Screening Results: {$count} stocks found\n\n";

        if ($count === 0) {
            $analysis .= "No stocks matched your criteria.";
        } else {
            $analysis .= "Top matches:\n";
            foreach (collect($result->stocks_matched)->take(5) as $stock) {
                $analysis .= "- {$stock['symbol']}: {$stock['name']}\n";
            }
        }

        return $analysis;
    }
}