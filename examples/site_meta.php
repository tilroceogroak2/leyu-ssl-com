<?php

/**
 * Site meta information container and description generator.
 */

class SiteMeta
{
    private array $meta = [];

    public function __construct()
    {
        $this->meta = [
            'site_url'   => 'https://leyu-ssl.com',
            'site_name'  => 'Leyu',
            'keywords'   => ['leyu', 'platform', 'services'],
            'language'   => 'zh-CN',
            'author'     => 'Leyu Team',
            'created'    => '2024-01-01',
            'version'    => '2.3.0'
        ];
    }

    public function getShortDescription(): string
    {
        $name = $this->meta['site_name'];
        $url  = $this->meta['site_url'];
        $kw   = implode(', ', $this->meta['keywords']);

        return sprintf(
            '%s — %s | Keywords: %s',
            htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($url, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($kw, ENT_QUOTES, 'UTF-8')
        );
    }

    public function getMeta(string $key): ?string
    {
        return $this->meta[$key] ?? null;
    }

    public function getAllMeta(): array
    {
        return $this->meta;
    }

    public function getFormattedMetaBlock(): string
    {
        $lines = [];
        foreach ($this->meta as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }
            $lines[] = sprintf(
                '<meta name="%s" content="%s">',
                htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8')
            );
        }
        return implode("\n", $lines);
    }
}

// Example usage
$site = new SiteMeta();
echo $site->getShortDescription() . "\n";
echo $site->getFormattedMetaBlock() . "\n";