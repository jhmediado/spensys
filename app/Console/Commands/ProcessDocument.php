<?php

namespace App\Console\Commands;

use App\Models\Embedding;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

class ProcessDocument extends Command
{
    protected $signature = 'rag:process {path : The file path of the document (in storage or absolute)}';
    protected $description = 'Generate and store embeddings in the MySQL database.';

    public function handle()
    {
        $certPath = base_path('certs\cacert.pem');
        if (file_exists($certPath)) {
            putenv("CURL_CA_BUNDLE=$certPath");
            putenv("SSL_CERT_FILE=$certPath");
            $this->info("🔒 Using local certificate bundle at: $certPath");
        }

        $path = $this->argument('path');
        $fullPath = base_path($path);
        if (!file_exists($fullPath)) {
            $this->error("❌ File not found: $fullPath");
            return;
        }

        $text = strip_tags(file_get_contents($fullPath));
        $chunks = str_split($text, 1000);

        // ✅ You can call the facade directly (no `use OpenAI` needed)
        $client = \OpenAI::client(env('OPENAI_API_KEY'));

        $this->info("🧩 Generating embeddings...");

        DB::table('embeddings')->truncate();

        foreach ($chunks as $index => $chunk) {
            $response = $client->embeddings()->create([
                'model' => 'text-embedding-3-small',
                'input' => $chunk,
            ]);

            $embedding = $response->embeddings[0]->embedding;

            Embedding::create([
                'content' => $chunk,
                'embedding' => $embedding,
            ]);

            $this->info("✅ Chunk {$index} embedded and stored.");
        }

        $this->info("🎉 All embeddings saved to database.");
    }
}