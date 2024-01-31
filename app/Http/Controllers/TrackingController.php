<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ABTest;
use Illuminate\Support\Facades\Session;

class TrackingController extends Controller
{
    public function trackConversion(Request $request)
    {
        $request->validate([
            'key' => 'required|string|exists:ab_tests,key',
        ]);

        $key = $request->key;
        $bucket = Session::get("abtest_{$key}");

        if ($bucket) {
            $test = ABTest::where('key', $key)->first();
            
            // To prevent double counting, we could set a session flag
            if (!Session::has("abtest_converted_{$key}")) {
                $test->increment("conversions_{$bucket}");
                Session::put("abtest_converted_{$key}", true);
                
                return response()->json(['status' => 'tracked', 'variant' => $bucket]);
            }
            return response()->json(['status' => 'already_tracked']);
        }

        return response()->json(['status' => 'ignored'], 200);
    }
}
