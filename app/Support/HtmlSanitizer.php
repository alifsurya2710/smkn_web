<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowed HTML tags for rich-text content.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'strike',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'pre', 'code', 'hr', 'a', 'img',
        'table', 'thead', 'tbody', 'tr', 'th', 'td', 'span', 'div',
    ];

    /**
     * Allowed attributes per tag.
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        'a'   => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        '*'   => ['class'],
    ];

    /**
     * Sanitize rich-text HTML to prevent Stored XSS while preserving safe formatting.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previousUseErrors = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><body><div id="__sanitize_root__">' . $html . '</div></body></html>';
        $dom->loadHTML(mb_convert_encoding($wrapped, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);

        $root = $dom->getElementById('__sanitize_root__');
        if (!$root) {
            return strip_tags($html);
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        if (!$node->hasChildNodes()) {
            return;
        }

        // Iterate over a static copy because we may remove/replace nodes
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Completely remove dangerous tags and their contents
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select'], true)) {
                $node->removeChild($child);
                continue;
            }

            // Unwrap disallowed tags but keep their sanitized children/text
            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                self::sanitizeNode($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            // Filter attributes
            $allowedForTag = array_merge(
                self::ALLOWED_ATTRIBUTES['*'] ?? [],
                self::ALLOWED_ATTRIBUTES[$tag] ?? []
            );

            $attrsToRemove = [];
            foreach ($child->attributes as $attr) {
                $attrName = strtolower($attr->nodeName);
                $attrValue = trim($attr->nodeValue);

                if (!in_array($attrName, $allowedForTag, true)) {
                    $attrsToRemove[] = $attr->nodeName;
                    continue;
                }

                if (in_array($attrName, ['href', 'src'], true) && !self::isSafeUrl($attrValue, $attrName === 'src')) {
                    $attrsToRemove[] = $attr->nodeName;
                }
            }

            foreach ($attrsToRemove as $attrName) {
                $child->removeAttribute($attrName);
            }

            if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }

            self::sanitizeNode($child);
        }
    }

    private static function isSafeUrl(string $url, bool $allowRelative): bool
    {
        if ($url === '') {
            return false;
        }

        // Allow relative URLs (e.g. /storage/...)
        if ($allowRelative && str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return true;
        }

        if (str_starts_with($url, '#')) {
            return true;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if ($scheme === null) {
            return $allowRelative && !str_contains($url, ':');
        }

        return in_array(strtolower($scheme), ['http', 'https', 'mailto'], true);
    }
}
