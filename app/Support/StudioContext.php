<?php

namespace App\Support;

use Illuminate\Support\Collection;

class StudioContext
{
    /**
     * Build a single normalized studio settings map from SiteSetting values.
     *
     * @param  Collection<string, mixed>|array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function fromSettings(Collection|array $settings): array
    {
        $map = $settings instanceof Collection ? $settings : collect($settings);

        $get = static function (string $key, mixed $default = null) use ($map): mixed {
            $value = $map->get($key);
            if (is_string($value) && trim($value) === '') {
                return $default;
            }

            return $value ?? $default;
        };

        $legalName = (string) $get('legal_name', 'PT Akselerasi Digital Mandiri');
        $email = (string) $get('contact_email', 'nova@acceleratelab.id');
        $careersEmail = (string) $get('careers_email', $email);
        $phoneDisplay = (string) $get('contact_whatsapp', $get('contact_phone', '+62 877 2131 2985'));
        $whatsappDigits = preg_replace('/[^0-9]/', '', $phoneDisplay) ?: '6287721312985';
        $city = (string) $get('registered_city', $get('contact_address', 'Greater Area Jakarta Raya, Indonesia'));
        $address = (string) $get('contact_address', 'Jalan Bintara 9 RT 005 RW 005 No 75');
        $linkedinUrl = (string) $get('linkedin_url', 'https://linkedin.com/company/accelerate-lab');
        $companyProfilePdfUrl = $get('company_profile_pdf_url', null);

        return [
            'legal_name' => $legalName,
            'email' => $email,
            'careers_email' => $careersEmail,
            'phone_display' => $phoneDisplay,
            'whatsapp_digits' => $whatsappDigits,
            'whatsapp_url' => static fn (
                string $message = 'Hello Accelerate Lab! I would like to discuss a software engineering project.'
            ): string => "https://wa.me/{$whatsappDigits}?text=" . urlencode($message),
            'city' => $city,
            'address' => $address,
            'linkedin_url' => $linkedinUrl,
            'company_profile_pdf_url' => $companyProfilePdfUrl,
        ];
    }
}
