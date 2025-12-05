<?php

namespace App\Controllers;

class HomeController {
    public function index() {
        // This could be your landing page logic if needed
        // For now, it's handled directly in index.php
    }

    private function fetchExternalContent(string $url): string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // WARNING: This is insecure for production
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // WARNING: This is insecure for production
        $content = curl_exec($ch);
        if (curl_errno($ch)) {
            error_log('Curl error when fetching ' . $url . ': ' . curl_error($ch));
            return '<p class="text-red-500">Failed to load content from ' . htmlspecialchars($url) . '.</p>';
        }
        curl_close($ch);
        return $content !== false ? $content : '<p class="text-red-500">Failed to load content from ' . htmlspecialchars($url) . '.</p>';
    }

    public function aboutUs() {
        $pageTitle = 'About Us';
        
        $ethcocodersContent = $this->fetchExternalContent('https://ethcocoders.gt.tc');
        $natnaelErmiyasContent = $this->fetchExternalContent('https://natnaelermiyas.gt.tc');

        require __DIR__ . '/../../resources/views/about.php';
    }
}