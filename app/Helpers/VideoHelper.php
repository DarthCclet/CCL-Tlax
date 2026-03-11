<?php

namespace App\Helpers;

class VideoHelper
{
    /**
     * Convierte URLs de video a formato embebido
     */
    public static function getEmbedUrl($url)
    {
        if (empty($url)) {
            return null;
        }

        // YouTube
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}";
        }

        // Google Drive - dos formatos posibles
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://drive.google.com/file/d/{$matches[1]}/preview";
        }

        if (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://drive.google.com/file/d/{$matches[1]}/preview";
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/([0-9]+)/', $url, $matches)) {
            return "https://player.vimeo.com/video/{$matches[1]}";
        }

        // Si ya es una URL embed, devolverla tal cual
        if (strpos($url, 'embed') !== false || strpos($url, 'preview') !== false) {
            return $url;
        }

        return null;
    }

    /**
     * Detecta el tipo de plataforma de video
     */
    public static function getPlatform($url)
    {
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            return 'youtube';
        }
        if (strpos($url, 'drive.google.com') !== false) {
            return 'google-drive';
        }
        if (strpos($url, 'vimeo.com') !== false) {
            return 'vimeo';
        }
        return 'unknown';
    }
}