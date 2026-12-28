<?php
/**
 * Donut Design - Technical SEO audit runner.
 * Usage: php tools/seo-audit.php --url=http://donutdesign-sync.local --output=seo-audit
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

function audit_arg($name, $default = null) {
    global $argv;
    foreach ($argv as $arg) {
        if (strpos($arg, '--' . $name . '=') === 0) return substr($arg, strlen($name) + 3);
    }
    return $default;
}
function audit_fetch($url, $method = 'GET') {
    $headers = "User-Agent: DonutDesign-TechnicalSEOAudit/1.0\r\nAccept: text/html,application/xml,text/xml,*/*\r\n";
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 5, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 25, CURLOPT_USERAGENT => 'DonutDesign-TechnicalSEOAudit/1.0', CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HEADER => true]);
        $raw = curl_exec($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $url;
        curl_close($ch);
        return ['status'=>$status, 'headers'=>substr((string)$raw, 0, $headerSize), 'body'=>$method === 'HEAD' ? '' : substr((string)$raw, $headerSize), 'url'=>$finalUrl, 'error'=>$error];
    }
    $context = stream_context_create(['http'=>['method'=>$method, 'header'=>$headers, 'timeout'=>25, 'ignore_errors'=>true, 'follow_location'=>1, 'max_redirects'=>5]]);
    $body = @file_get_contents($url, false, $context);
    $responseHeaders = isset($http_response_header) ? implode("\n", $http_response_header) : '';
    preg_match('/HTTP\/\S+\s+(\d+)/', $responseHeaders, $m);
    return ['status'=>isset($m[1])?(int)$m[1]:0, 'headers'=>$responseHeaders, 'body'=>$method === 'HEAD' ? '' : (string)$body, 'url'=>$url, 'error'=>$body === false ? 'Request failed (check PHP URL/SSL settings)' : ''];
}
function audit_abs_url($base, $path) {
    if (preg_match('~^https?://~i', $path)) return $path;
    if (strpos($path, '//') === 0) return parse_url($base, PHP_URL_SCHEME) . ':' . $path;
    $p = parse_url($base);
    $origin = $p['scheme'].'://'.$p['host'].(isset($p['port'])?':'.$p['port']:'');
    if (strpos($path, '/') === 0) return $origin.$path;
    $dir = isset($p['path']) ? preg_replace('~/[^/]*$~', '/', $p['path']) : '/';
    return $origin.$dir.$path;
}
function audit_length($value) {
    if (function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8');
    return preg_match_all('/./us', $value, $matches);
}
function audit_issue(&$issues, $level, $code, $message, $url = '') {
    $issues[] = ['level'=>$level, 'code'=>$code, 'message'=>$message, 'url'=>$url];
}
function audit_xml_urls($xml) {
    $urls = [];
    // WordPress/LocalWP or output buffering may prepend whitespace or a UTF-8 BOM before the XML declaration.
    $xml = preg_replace('/^\xEF\xBB\xBF/', '', (string) $xml);
    $xml = ltrim($xml);
    $sx = @simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
    if (!$sx) return $urls;
    foreach ($sx->xpath('//*[local-name()="url" or local-name()="sitemap"]') as $node) {
        $loc = $node->xpath('./*[local-name()="loc"]');
        if ($loc) $urls[] = trim((string)$loc[0]);
    }
    return $urls;
}

$base = rtrim(audit_arg('url', 'http://donutdesign-sync.local'), '/');
$limit = max(1, min(500, (int)audit_arg('max-pages', '150')));
$out = audit_arg('output', 'seo-audit');
if (!filter_var($base, FILTER_VALIDATE_URL)) { fwrite(STDERR, "Invalid --url value.\n"); exit(2); }
if (!class_exists('DOMDocument') || !function_exists('simplexml_load_string')) { fwrite(STDERR, "PHP extensions DOM and SimpleXML are required. Enable them in the LocalWP PHP configuration.\n"); exit(2); }

$issues = []; $pages = []; $seen = []; $sitemapUrls = []; $sitemapFiles = [];
$robots = audit_fetch($base.'/robots.txt');
$robotsText = $robots['body'];
if ($robots['status'] >= 400 || !$robotsText) audit_issue($issues, 'warning', 'robots_unavailable', 'robots.txt could not be retrieved; verify it manually.', $base.'/robots.txt');
if (preg_match('/Disallow:\s*\/\s*(?:#.*)?$/mi', $robotsText)) audit_issue($issues, 'critical', 'robots_block_all', 'robots.txt appears to disallow the entire site.', $base.'/robots.txt');
if (preg_match_all('/^Sitemap:\s*(\S+)/mi', $robotsText, $sm)) $sitemapFiles = array_merge($sitemapFiles, $sm[1]);
$sitemapFiles[] = $base.'/wp-sitemap.xml';
$sitemapFiles[] = $base.'/sitemap_index.xml';
$sitemapFiles = array_values(array_unique($sitemapFiles));
foreach ($sitemapFiles as $smUrl) {
    $res = audit_fetch($smUrl);
    if ($res['status'] < 200 || $res['status'] >= 300 || !$res['body']) continue;
    $locs = audit_xml_urls($res['body']);
    foreach ($locs as $loc) {
        if (preg_match('/\.xml(?:\?|$)/i', $loc)) {
            $child = audit_fetch($loc);
            if ($child['status'] >= 200 && $child['status'] < 300) $sitemapUrls = array_merge($sitemapUrls, audit_xml_urls($child['body']));
        } else $sitemapUrls[] = $loc;
    }
    if ($locs) break;
}
if (!$sitemapUrls) {
    audit_issue($issues, 'warning', 'sitemap_not_found', 'No readable WordPress or SEO-plugin sitemap was found. Check the sitemap URL and plugin settings.', $base.'/wp-sitemap.xml');
    $sitemapUrls = [$base.'/'];
}
$sitemapUrls = array_values(array_unique(array_filter($sitemapUrls, function($u) use ($base) { return strpos($u, $base) === 0; })));
if (count($sitemapUrls) > $limit) audit_issue($issues, 'info', 'page_limit', 'Audit limited to '.$limit.' URLs; sitemap contains at least '.count($sitemapUrls).' same-origin URLs.');
$sitemapUrls = array_slice($sitemapUrls, 0, $limit);

foreach ($sitemapUrls as $url) {
    $res = audit_fetch($url);
    $page = ['url'=>$url, 'status'=>$res['status'], 'title'=>'', 'description'=>'', 'canonical'=>'', 'robots'=>'', 'h1'=>[], 'hreflang'=>[], 'og'=>[], 'schema_types'=>[], 'images'=>['total'=>0,'missing_alt'=>0], 'internal_links'=>0];
    if ($res['status'] < 200 || $res['status'] >= 400 || !$res['body']) {
        audit_issue($issues, 'error', 'page_unavailable', 'Page returned HTTP '.$res['status'].'. '.$res['error'], $url);
        $pages[] = $page; continue;
    }
    $dom = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$res['body']);
    libxml_clear_errors(); libxml_use_internal_errors($previous);
    $xp = new DOMXPath($dom);
    $titleNodes = $xp->query('//title');
    $page['title'] = $titleNodes->length ? trim($titleNodes->item(0)->textContent) : '';
    $desc = $xp->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"]/@content');
    $page['description'] = '';
    foreach ($desc as $descriptionNode) {
        $candidate = trim($descriptionNode->nodeValue);
        if ($candidate !== '') { $page['description'] = $candidate; break; }
    }
    $canon = $xp->query('//link[contains(concat(" ", normalize-space(translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")), " "), " canonical ")]/@href');
    $page['canonical'] = $canon->length ? trim($canon->item(0)->nodeValue) : '';
    $robotsMeta = $xp->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="robots"]/@content');
    $page['robots'] = $robotsMeta->length ? strtolower(trim($robotsMeta->item(0)->nodeValue)) : '';
    foreach ($xp->query('//h1') as $n) $page['h1'][] = trim(preg_replace('/\s+/u', ' ', $n->textContent));
    foreach ($xp->query('//link[@rel="alternate" and @hreflang]') as $n) $page['hreflang'][] = ['lang'=>$n->getAttribute('hreflang'), 'href'=>$n->getAttribute('href')];
    foreach ($xp->query('//meta[starts-with(translate(@property,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"og:") or starts-with(translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"twitter:")]') as $n) {
        $key = $n->getAttribute('property') ?: $n->getAttribute('name');
        $content = trim($n->getAttribute('content'));
        if ($content !== '' || !array_key_exists($key, $page['og'])) $page['og'][$key] = $content;
    }
    foreach ($xp->query('//script[@type="application/ld+json"]') as $n) {
        $data = json_decode(trim($n->textContent), true);
        if (json_last_error() !== JSON_ERROR_NONE) { audit_issue($issues, 'error', 'schema_invalid_json', 'JSON-LD block is not valid JSON.', $url); continue; }
        $walk = function($v) use (&$walk, &$page) {
            if (!is_array($v)) return;
            if (isset($v['@type'])) foreach ((array)$v['@type'] as $type) $page['schema_types'][] = $type;
            foreach ($v as $child) if (is_array($child)) $walk($child);
        };
        $walk($data);
    }
    foreach ($xp->query('//img') as $img) {
        $page['images']['total']++;
        if (!$img->hasAttribute('alt')) $page['images']['missing_alt']++;
    }
    foreach ($xp->query('//a[@href]') as $a) {
        $href = trim($a->getAttribute('href'));
        if ($href && strpos($href, '#') !== 0 && strpos($href, 'mailto:') !== 0 && strpos($href, 'tel:') !== 0) {
            $absolute = audit_abs_url($url, $href);
            if (strpos($absolute, $base) === 0) $page['internal_links']++;
        }
    }
    if (!$page['title']) audit_issue($issues, 'error', 'missing_title', 'Missing document title.', $url);
    elseif (audit_length($page['title']) < 15 || audit_length($page['title']) > 65) audit_issue($issues, 'warning', 'title_length', 'Title length is '.audit_length($page['title']).' characters; review clarity and SERP display.', $url);
    if (!$page['description']) audit_issue($issues, 'error', 'missing_description', 'Missing meta description.', $url);
    elseif (audit_length($page['description']) < 70 || audit_length($page['description']) > 170) audit_issue($issues, 'warning', 'description_length', 'Meta description length is '.audit_length($page['description']).' characters; review snippet quality.', $url);
    if (!$page['canonical']) audit_issue($issues, 'error', 'missing_canonical', 'Missing canonical link.', $url);
    elseif (strpos($page['canonical'], $base) !== 0) audit_issue($issues, 'warning', 'canonical_external', 'Canonical points outside the audited site; verify it is intentional.', $url);
    if (count($page['h1']) !== 1) audit_issue($issues, 'warning', 'h1_count', 'Found '.count($page['h1']).' H1 elements; expected one clear primary heading.', $url);
    if (strpos($page['robots'], 'noindex') !== false) audit_issue($issues, 'warning', 'noindex', 'Page contains noindex; confirm this is intentional.', $url);
    if (!$page['hreflang']) audit_issue($issues, 'warning', 'hreflang_missing', 'No hreflang alternate links detected.', $url);
    if (empty($page['og']['og:title']) || empty($page['og']['og:description']) || empty($page['og']['og:image'])) audit_issue($issues, 'warning', 'og_incomplete', 'One or more key Open Graph fields (title, description, image) are missing.', $url);
    if (!$page['schema_types']) audit_issue($issues, 'warning', 'schema_missing', 'No JSON-LD @type detected.', $url);
    if ($page['images']['missing_alt']) audit_issue($issues, 'warning', 'image_alt_missing', $page['images']['missing_alt'].' of '.$page['images']['total'].' images have no alt attribute.', $url);
    $pages[] = $page;
}
$titleCounts=[]; $descCounts=[]; $canonCounts=[];
foreach ($pages as $p) {
    if ($p['title']!=='') $titleCounts[$p['title']] = ($titleCounts[$p['title']] ?? 0)+1;
    if ($p['description']!=='') $descCounts[$p['description']] = ($descCounts[$p['description']] ?? 0)+1;
    if ($p['canonical']!=='') $canonCounts[$p['canonical']] = ($canonCounts[$p['canonical']] ?? 0)+1;
}
foreach ($pages as $p) {
    if (($titleCounts[$p['title']] ?? 0)>1) audit_issue($issues, 'warning', 'duplicate_title', 'Document title is duplicated across audited pages.', $p['url']);
    if (($descCounts[$p['description']] ?? 0)>1) audit_issue($issues, 'warning', 'duplicate_description', 'Meta description is duplicated across audited pages.', $p['url']);
    if (($canonCounts[$p['canonical']] ?? 0)>1) audit_issue($issues, 'warning', 'duplicate_canonical', 'Canonical URL is repeated across different pages.', $p['url']);
}
$counts=['critical'=>0,'error'=>0,'warning'=>0,'info'=>0];
foreach ($issues as $i) $counts[$i['level']] = ($counts[$i['level']] ?? 0)+1;
$report=['generated_at'=>date(DATE_ATOM),'site'=>$base,'pages_audited'=>count($pages),'sitemap_urls_discovered'=>count($sitemapUrls),'summary'=>$counts,'robots'=>['status'=>$robots['status'],'body'=>$robotsText],'pages'=>$pages,'issues'=>$issues];
$jsonPath=$out.'.json'; $htmlPath=$out.'.html';
file_put_contents($jsonPath, json_encode($report, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
$rows='';
foreach ($issues as $i) $rows.='<tr><td>'.htmlspecialchars(strtoupper($i['level'])).'</td><td>'.htmlspecialchars($i['code']).'</td><td>'.htmlspecialchars($i['message']).'</td><td><a href="'.htmlspecialchars($i['url']).'">'.htmlspecialchars($i['url']).'</a></td></tr>';
$pageRows='';
foreach ($pages as $p) $pageRows.='<tr><td><a href="'.htmlspecialchars($p['url']).'">'.htmlspecialchars($p['url']).'</a></td><td>'.(int)$p['status'].'</td><td>'.htmlspecialchars($p['title']).'</td><td>'.count($p['h1']).'</td><td>'.htmlspecialchars($p['canonical']).'</td></tr>';
$html='<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Donut Design SEO Audit</title><style>body{font:14px/1.5 system-ui;margin:32px;color:#242424}h1{font-size:26px}.stats{display:flex;gap:12px;flex-wrap:wrap}.stat{padding:14px 18px;background:#f2f2f2;border-radius:10px}table{border-collapse:collapse;width:100%;margin:18px 0}th,td{text-align:left;padding:9px;border-bottom:1px solid #ddd;vertical-align:top}th{background:#f5f5f5}a{overflow-wrap:anywhere}.note{color:#666}</style><h1>Donut Design — Technical SEO Audit</h1><p class="note">Generated '.htmlspecialchars($report['generated_at']).' · '.htmlspecialchars($base).'</p><div class="stats"><div class="stat">Pages audited: <b>'.count($pages).'</b></div><div class="stat">Critical: <b>'.$counts['critical'].'</b></div><div class="stat">Errors: <b>'.$counts['error'].'</b></div><div class="stat">Warnings: <b>'.$counts['warning'].'</b></div><div class="stat">Info: <b>'.$counts['info'].'</b></div></div><h2>Issues</h2><table><tr><th>Level</th><th>Code</th><th>Finding</th><th>URL</th></tr>'.$rows.'</table><h2>Pages</h2><table><tr><th>URL</th><th>HTTP</th><th>Title</th><th>H1 count</th><th>Canonical</th></tr>'.$pageRows.'</table><p class="note">This is an automated technical screening, not a Google ranking score. Review warnings in context; decorative images may intentionally have empty alt text.</p></html>';
file_put_contents($htmlPath,$html);
echo "SEO audit complete.\nPages audited: ".count($pages)."\nIssues: critical {$counts['critical']}, errors {$counts['error']}, warnings {$counts['warning']}, info {$counts['info']}\nReports: {$htmlPath} and {$jsonPath}\n";
