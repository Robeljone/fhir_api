<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use App\Models\Patient;

class IngestFhirPatients implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $pageUrl;

    public function __construct($pageUrl = null)
    {
        $this->pageUrl = $pageUrl;
    }

    public function handle()
    {
        // 1. Fetch data
        $url = $this->pageUrl ?? 'https://hapi.fhir.org/baseR4/Patient?_count=10000';
        $response = Http::withOptions([
                'verify' => false
                ])->get('https://hapi.fhir.org/baseR4/Patient?_count=10000');
        if (!$response->ok()) {
            // Handle error
            return;
        }

        $data = $response->json();

        // 2. Loop over patients
        foreach ($data['entry'] ?? [] as $entry) {
            $resource = $entry['resource'] ?? [];
            Patient::updateOrCreate(
                ['fhir_id' => $resource['id']],
                [
                    'first_name' => $resource['name'][0]['given'][0] ?? null,
                    'last_name'  => $resource['name'][0]['family'] ?? null,
                    'dob'        => $resource['birthDate'] ?? null,
                    'gender'     => $resource['gender'] ?? null,
                    'status'     => 'registered',
                ]
            );
        }

        // 3. Handle pagination
        $next = collect($data['link'] ?? [])->firstWhere('relation', 'next');
        if ($next) {
            self::dispatch($next['url']); // Queue next page
        }
    }
}
