<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use RuntimeException;

class BlogContentSanitizer
{
    private const ALLOWED_ELEMENTS = [
        'a',
        'blockquote',
        'br',
        'code',
        'del',
        'div',
        'em',
        'h1',
        'h2',
        'h3',
        'i',
        'li',
        'ol',
        'p',
        'pre',
        's',
        'strong',
        'u',
        'ul',
    ];

    public function sanitize(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorSetting = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<!DOCTYPE html><html><body><div id="blog-content-root">'.$html.'</div></body></html>',
            LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);

        if (! $loaded) {
            throw new RuntimeException('Blog content could not be sanitized.');
        }

        $root = (new DOMXPath($document))->query('//*[@id="blog-content-root"]')->item(0);
        if (! $root instanceof DOMNode) {
            throw new RuntimeException('Blog content could not be sanitized.');
        }

        $this->sanitizeChildren($root);

        $sanitized = '';
        foreach ($root->childNodes as $child) {
            $sanitized .= $document->saveHTML($child);
        }

        return $sanitized;
    }

    private function sanitizeChildren(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                if (! $child instanceof \DOMText) {
                    $node->removeChild($child);
                }

                continue;
            }

            $tagName = strtolower($child->tagName);
            if (! \in_array($tagName, self::ALLOWED_ELEMENTS, true)) {
                if (\in_array($tagName, ['script', 'style', 'iframe', 'object', 'svg', 'math'], true)) {
                    $node->removeChild($child);

                    continue;
                }

                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                if ($tagName === 'a' && $attribute->name === 'href' && $this->isSafeLink($attribute->value)) {
                    continue;
                }

                $child->removeAttribute($attribute->name);
            }

            $this->sanitizeChildren($child);
        }
    }

    private function isSafeLink(string $url): bool
    {
        $url = trim($url);
        if (preg_match('/[\x00-\x20\x7f]/', $url) === 1) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return $scheme === null || \in_array(strtolower($scheme), ['http', 'https', 'mailto'], true);
    }
}
