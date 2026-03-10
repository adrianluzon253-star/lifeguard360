<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FirebaseService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.firebase.database_url'), '/');
    }

    public function getEmergencyReports(string $label): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/{$label}.json");

            if ($response->failed()) {
                return [];
            }

            return $response->json() ?? [];
        } catch (\Exception $e) {
            \Log::error("Firebase getEmergencyReports error: " . $e->getMessage());
            return [];
        }
    }

    public function getAllEmergencyReports(): array
    {
        $labels = [
            'crime-report',
            'medical-report',
            'fire-report',
            'flood-report',
            'accident-report',
            'other-report',
            'emergency-high-red',
        ];

        $reports = [];

        foreach ($labels as $label) {
            $data = $this->getEmergencyReports($label);
            foreach ($data as $id => $report) {
                $report['firebase_id']    = $id;
                $report['firebase_label'] = $label;
                $reports[]                = $report;
            }
        }

        usort($reports, fn($a, $b) => strcmp(
            $b['CreatedAt'] ?? '',
            $a['CreatedAt'] ?? ''
        ));

        return $reports;
    }

    public function getReportById(string $label, string $reportId): ?array
    {
        try {
            $response = Http::get("{$this->baseUrl}/{$label}/{$reportId}.json");

            if ($response->failed()) {
                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            \Log::error("Firebase getReportById error: " . $e->getMessage());
            return null;
        }
    }

    public function updateReportStatus(string $label, string $reportId, string $status): bool
    {
        try {
            $response = Http::patch(
                "{$this->baseUrl}/{$label}/{$reportId}.json",
                ['Status' => $status]
            );

            return $response->successful();
        } catch (\Exception $e) {
            \Log::error("Firebase updateReportStatus error: " . $e->getMessage());
            return false;
        }
    }

    public function updateReport(string $label, string $reportId, array $data): bool
    {
        try {
            $response = Http::patch(
                "{$this->baseUrl}/{$label}/{$reportId}.json",
                $data
            );

            return $response->successful();
        } catch (\Exception $e) {
            \Log::error("Firebase updateReport error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllAccounts(): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/Accounts.json");
            return $response->json() ?? [];
        } catch (\Exception $e) {
            \Log::error("Firebase getAllAccounts error: " . $e->getMessage());
            return [];
        }
    }

    public function getAccount(string $userId): ?array
    {
        try {
            $response = Http::get("{$this->baseUrl}/Accounts/{$userId}.json");
            return $response->json();
        } catch (\Exception $e) {
            \Log::error("Firebase getAccount error: " . $e->getMessage());
            return null;
        }
    }

    public function getFamilyMembers(string $familyCode): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/Families/{$familyCode}/Members.json");
            return $response->json() ?? [];
        } catch (\Exception $e) {
            \Log::error("Firebase getFamilyMembers error: " . $e->getMessage());
            return [];
        }
    }

    public function getFamilySOS(string $familyCode): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/Families/{$familyCode}/SOS.json");
            return $response->json() ?? [];
        } catch (\Exception $e) {
            \Log::error("Firebase getFamilySOS error: " . $e->getMessage());
            return [];
        }
    }

    public function getFamilyReports(string $familyCode): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/Families/{$familyCode}/FamilyReports.json");
            return $response->json() ?? [];
        } catch (\Exception $e) {
            \Log::error("Firebase getFamilyReports error: " . $e->getMessage());
            return [];
        }
    }

    public function getUserReports(string $userId): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/UserEmergencyReports/{$userId}.json");
            return $response->json() ?? [];
        } catch (\Exception $e) {
            \Log::error("Firebase getUserReports error: " . $e->getMessage());
            return [];
        }
    }
}