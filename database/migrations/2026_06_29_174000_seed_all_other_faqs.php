<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $dir = resource_path('views/frontend');
        if (!is_dir($dir)) {
            return;
        }

        $files = glob($dir . '/*.blade.php');

        $viewToPageMap = [
            'e-commerce' => 'ecommerce-web-development',
            'education' => 'education-software-development',
            'supply-chain' => 'supply-chain-software-solutions',
            'fintech' => 'fintech-app-development',
            'professional-service' => 'professional-services-digital-solutions',
        ];

        foreach ($files as $file) {
            $content = file_get_contents($file);
            $filename = basename($file, '.blade.php');
            
            // Skip the pages we already seeded or that have their own custom flow
            if (in_array($filename, ['home', 'artificial-intelligence', 'digital-marketing', 'software-development'])) {
                continue;
            }
            
            // Find @include('frontend.components.faq-cta',
            $startPos = strpos($content, "@include('frontend.components.faq-cta',");
            if ($startPos === false) {
                $startPos = strpos($content, '@include("frontend.components.faq-cta",');
            }
            
            if ($startPos !== false) {
                // Find matching brace [...]
                $arrayStart = strpos($content, '[', $startPos);
                if ($arrayStart !== false) {
                    $depth = 0;
                    $length = strlen($content);
                    $arrayEnd = false;
                    for ($i = $arrayStart; $i < $length; $i++) {
                        $char = $content[$i];
                        if ($char === '[') {
                            $depth++;
                        } else if ($char === ']') {
                            $depth--;
                            if ($depth === 0) {
                                $arrayEnd = $i;
                                break;
                            }
                        }
                    }
                    if ($arrayEnd !== false) {
                        $arrayText = substr($content, $arrayStart, $arrayEnd - $arrayStart + 1);
                        
                        // Locate the 'faqs' key within this array
                        $faqsPos = strpos($arrayText, "'faqs' =>");
                        if ($faqsPos === false) {
                            $faqsPos = strpos($arrayText, '"faqs" =>');
                        }
                        
                        if ($faqsPos !== false) {
                            // Find the first '[' after 'faqs' =>
                            $faqsStart = strpos($arrayText, '[', $faqsPos);
                            if ($faqsStart !== false) {
                                $fDepth = 0;
                                $fLength = strlen($arrayText);
                                $faqsEnd = false;
                                for ($j = $faqsStart; $j < $fLength; $j++) {
                                    $char = $arrayText[$j];
                                    if ($char === '[') {
                                        $fDepth++;
                                    } else if ($char === ']') {
                                        $fDepth--;
                                        if ($fDepth === 0) {
                                            $faqsEnd = $j;
                                            break;
                                        }
                                    }
                                }
                                if ($faqsEnd !== false) {
                                    $faqsText = substr($arrayText, $faqsStart, $faqsEnd - $faqsStart + 1);
                                    
                                    try {
                                        $faqsArray = eval("return " . $faqsText . ";");
                                        if (is_array($faqsArray)) {
                                            $pageKey = isset($viewToPageMap[$filename]) ? $viewToPageMap[$filename] : $filename;
                                            
                                            foreach ($faqsArray as $index => $faq) {
                                                $q = $faq['question'] ?? '';
                                                $a = $faq['answer'] ?? '';
                                                $cat = $faq['category'] ?? 'services';
                                                
                                                if (empty($q) || empty($a)) {
                                                    continue;
                                                }
                                                
                                                $exists = DB::table('faqs')
                                                    ->where('page', $pageKey)
                                                    ->where('question', $q)
                                                    ->exists();
                                                    
                                                if (!$exists) {
                                                    DB::table('faqs')->insert([
                                                        'question' => $q,
                                                        'answer' => $a,
                                                        'category' => $cat,
                                                        'page' => $pageKey,
                                                        'sort_order' => $index + 1,
                                                        'created_at' => now(),
                                                        'updated_at' => now(),
                                                    ]);
                                                }
                                            }
                                        }
                                    } catch (\Throwable $e) {
                                        // Fail silently to prevent migration lock in case of malformed syntax
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        
        Cache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // To preserve any edits users might make in the admin panel, we keep down empty
    }
};
