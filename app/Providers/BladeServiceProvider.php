<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Models\ABTest;
use Illuminate\Support\Facades\Session;
use App\Jobs\GenerateVariantB;

class BladeServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Blade::directive('abtest', function ($expression) {
            // $expression will be something like: "'hero_headline', 'Unlock your potential today!'"
            return "<?php echo app('App\Providers\BladeServiceProvider')->renderABTest({$expression}); ?>";
        });
    }

    public function renderABTest($key, $originalText)
    {
        $test = ABTest::firstOrCreate(
            ['key' => $key],
            ['variant_a' => $originalText, 'status' => 'running']
        );

        // If Variant B is empty and not generating, dispatch job to generate it
        if (empty($test->variant_b) && !$test->is_generating) {
            $test->update(['is_generating' => true]);
            GenerateVariantB::dispatch($test->id);
            // Fallback to A immediately
            return $this->displayVariant('A', $test);
        }

        // If it's still generating, show A
        if (empty($test->variant_b)) {
            return $this->displayVariant('A', $test);
        }

        // We have both variants. Determine user bucket based on session.
        $bucket = Session::get("abtest_{$key}");
        if (!$bucket) {
            $bucket = rand(0, 1) === 0 ? 'A' : 'B';
            Session::put("abtest_{$key}", $bucket);
            
            // Increment impression
            $test->increment("views_{$bucket}");
        }

        return $this->displayVariant($bucket, $test);
    }

    protected function displayVariant($bucket, $test)
    {
        $text = $bucket === 'A' ? $test->variant_a : $test->variant_b;
        // Wrap in a span with data attributes for tracking
        return "<span class='ab-test-element' data-ab-key='{$test->key}' data-ab-variant='{$bucket}'>{$text}</span>";
    }
}
