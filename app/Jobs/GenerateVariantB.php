<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ABTest;
use OpenAI;
use Illuminate\Support\Facades\Log;

class GenerateVariantB implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $testId;

    public function __construct($testId)
    {
        $this->testId = $testId;
    }

    public function handle()
    {
        $test = ABTest::find($this->testId);
        if (!$test) return;

        try {
            if (env('OPENAI_API_KEY', 'mock') === 'mock') {
                $variantB = "Mock AI Generated Variant for: " . $test->variant_a;
            } else {
                $client = OpenAI::client(env('OPENAI_API_KEY'));
                
                $prompt = "You are an expert copywriter using the AIDA framework. " .
                          "Rewrite the following headline to be more persuasive and click-driven. " .
                          "Return ONLY the rewritten headline string, no quotes.\n\n" .
                          "Original: " . $test->variant_a;

                $result = $client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'max_tokens' => 100
                ]);

                $variantB = trim($result->choices[0]->message->content);
            }

            $test->update([
                'variant_b' => $variantB,
                'is_generating' => false,
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to generate variant B for test {$this->testId}: " . $e->getMessage());
            $test->update(['is_generating' => false]);
        }
    }
}
