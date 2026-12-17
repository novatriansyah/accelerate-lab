<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Tags whose element and inner content must be completely removed.
     *
     * @var list<string>
     */
    private const STRIP_WITH_CONTENT_TAGS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'applet',
        'svg',
        'math',
        'noscript',
        'template',
        'textarea',
        'title',
        'form',
        'input',
        'button',
        'select',
        'meta',
        'link',
        'base',
    ];

    /**
     * Safe HTML tags allowed in rich-text CMS output.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ins', 'mark', 'small', 'sub', 'sup',
        'blockquote', 'pre', 'code',
        'ul', 'ol', 'li',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'img', 'figure', 'figcaption', 'hr',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'div', 'span',
    ];

    /**
     * Tag-specific allowed attributes (in addition to global safe attributes).
     *
     * @var array<string, list<string>>
     */
    private const TAG_ATTRIBUTES = [
        'a' => ['href', 'target', 'rel', 'title'],
        'img' => ['src', 'alt', 'width', 'height', 'title', 'loading'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan', 'scope'],
    ];

    /**
     * Global safe attributes allowed on any permitted tag.
     *
     * @var list<string>
     */
    private const GLOBAL_ATTRIBUTES = [
        'class',
        'id',
        'title',
        'dir',
        'lang',
    ];

    /**
     * Sanitize untrusted/CMS HTML using PHP's native DOMDocument.
     */
    public static function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);

        try {
            $dom = new DOMDocument('1.0', 'UTF-8');
            $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' . $html . '</body></html>';
            $dom->loadHTML($wrapped, LIBXML_NONET);

            $body = $dom->getElementsByTagName('body')->item(0);
            if (! $body instanceof DOMElement) {
                return '';
            }

            self::sanitizeChildren($body);

            $output = '';
            foreach ($body->childNodes as $child) {
                $output .= $dom->saveHTML($child);
            }

            return trim($output);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrors);
        }
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);
                continue;
            }

            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::STRIP_WITH_CONTENT_TAGS, true)) {
                $parent->removeChild($node);
                continue;
            }

            self::sanitizeChildren($node);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                self::unwrapElement($parent, $node);
                continue;
            }

            self::sanitizeAttributes($node, $tag);
        }
    }

    private static function unwrapElement(DOMNode $parent, DOMElement $element): void
    {
        while ($element->firstChild !== null) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = array_merge(self::GLOBAL_ATTRIBUTES, self::TAG_ATTRIBUTES[$tag] ?? []);
        $toRemove = [];

        foreach ($element->attributes as $attr) {
            $name = strtolower($attr->nodeName);
            if (str_starts_with($name, 'on') || ! in_array($name, $allowed, true)) {
                $toRemove[] = $attr->nodeName;
            }
        }

        foreach ($toRemove as $attrName) {
            $element->removeAttribute($attrName);
        }

        if ($tag === 'a') {
            self::sanitizeUrlAttribute($element, 'href', ['http', 'https', 'mailto', 'tel']);
            self::enforceSafeLinkTarget($element);
        } elseif ($tag === 'img') {
            self::sanitizeUrlAttribute($element, 'src', ['http', 'https']);
        }
    }

    /**
     * @param  list<string>  $allowedSchemes
     */
    private static function sanitizeUrlAttribute(DOMElement $element, string $attribute, array $allowedSchemes): void
    {
        if (! $element->hasAttribute($attribute)) {
            return;
        }

        $value = trim($element->getAttribute($attribute));
        if (! self::isSafeUrl($value, $allowedSchemes)) {
            $element->removeAttribute($attribute);
        }
    }

    /**
     * @param  list<string>  $allowedSchemes
     */
    private static function isSafeUrl(string $url, array $allowedSchemes): bool
    {
        if ($url === '') {
            return false;
        }

        $decoded = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = preg_replace('/[\x00-\x20\x7F]+/u', '', $decoded) ?? '';

        if ($normalized === '') {
            return false;
        }

        if (str_starts_with($normalized, '//')) {
            return false;
        }

        if (
            preg_match('#^/[^/]#', $normalized) === 1
            || $normalized === '/'
            || str_starts_with($normalized, './')
            || str_starts_with($normalized, '../')
            || str_starts_with($normalized, '#')
            || str_starts_with($normalized, '?')
        ) {
            return true;
        }

        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $normalized, $matches) === 1) {
            return in_array(strtolower($matches[1]), $allowedSchemes, true);
        }

        // Allow plain relative filenames/paths with no colon scheme separator
        return ! str_contains($normalized, ':');
    }

    private static function enforceSafeLinkTarget(DOMElement $element): void
    {
        if (strtolower($element->getAttribute('target')) !== '_blank') {
            return;
        }

        $existingRel = preg_split('/\s+/', trim($element->getAttribute('rel'))) ?: [];
        $relTokens = array_filter(array_map('strtolower', $existingRel));

        foreach (['noopener', 'noreferrer'] as $required) {
            if (! in_array($required, $relTokens, true)) {
                $relTokens[] = $required;
            }
        }

        $element->setAttribute('rel', implode(' ', $relTokens));
    }
}
