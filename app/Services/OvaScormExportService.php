<?php

namespace App\Services;

use App\Models\Ova;
use DOMDocument;

class OvaScormExportService
{
    public function exportToScorm(Ova $ova, string $version = '1.2'): string
    {
        $htmlService = new OvaHtmlExportService;
        $htmlPath = $htmlService->exportToFile($ova, 'auto');
        $exportDir = dirname($htmlPath);

        $this->writeScormApiFile($exportDir);
        $this->generateManifest($ova, $exportDir);

        $zipPath = dirname($exportDir) . '/ova-' . $ova->id . '.scorm.zip';
        $zip = new \ZipArchive;
        $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        $zip->addFile($exportDir . '/imsmanifest.xml', 'imsmanifest.xml');
        $zip->addFile($exportDir . '/index.html', 'index.html');

        $assetsDir = $exportDir . '/assets';
        if (is_dir($assetsDir)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($assetsDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );
            foreach ($files as $file) {
                $relativePath = 'assets/' . substr($file->getPathname(), strlen($assetsDir) + 1);
                $zip->addFile($file->getPathname(), $relativePath);
            }
        }

        $zip->close();

        return $zipPath;
    }

    private function writeScormApiFile(string $exportDir): void
    {
        $jsDir = $exportDir . '/assets/js';
        if (!is_dir($jsDir)) {
            mkdir($jsDir, 0755, true);
        }

        $jsContent = <<<'JS'
(function(){if(typeof window.SCORM_API!=='undefined')return;var e=null;function n(t,o){if(o>10)return null;if(!t)return null;try{if(t.API!=null)return t.API;if(t.API_1484_11!=null)return t.API_1484_11}catch(r){}return n(t.parent,o+1)}window.SCORM_API={initialize:function(){if(e)return true;e=n(window,0);if(e&&e.LMSInitialize){try{e.LMSInitialize('')}catch(t){}}return e!=null},isReady:function(){return e!=null},setScore:function(n,t,o){if(!e)return;try{e.LMSSetValue('cmi.core.score.raw',String(n));e.LMSSetValue('cmi.core.score.max',String(t));e.LMSSetValue('cmi.core.score.min',String(o||0))}catch(r){}},setStatus:function(n){if(!e)return;try{e.LMSSetValue('cmi.core.lesson_status',n)}catch(t){}},setLocation:function(n){if(!e)return;try{e.LMSSetValue('cmi.core.lesson_location',n)}catch(t){}},commit:function(){if(!e)return;try{e.LMSCommit('')}catch(n){}},finish:function(){if(!e)return;try{e.LMSFinish('')}catch(n){}}};document.addEventListener('DOMContentLoaded',function(){window.SCORM_API.initialize()});window.addEventListener('beforeunload',function(){window.SCORM_API.commit();window.SCORM_API.finish()})})();
JS;

        file_put_contents($jsDir . '/scorm-api.js', $jsContent);
    }

    private function generateManifest(Ova $ova, string $exportDir): void
    {
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput = true;

        $manifest = $dom->createElementNS('http://www.imscp.org/xsd/imscp_rootv1p1p2', 'manifest');
        $manifest->setAttribute('identifier', 'ova_' . $ova->id);
        $manifest->setAttribute('version', '1.0');
        $manifest->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:adlcp', 'http://www.adlnet.org/xsd/adlcp_rootv1p2');
        $manifest->setAttributeNS(
            'http://www.w3.org/2001/XMLSchema-instance',
            'xsi:schemaLocation',
            'http://www.imscp.org/xsd/imscp_rootv1p1p2 imscp_rootv1p1p2.xsd http://www.adlnet.org/xsd/adlcp_rootv1p2 adlcp_rootv1p2.xsd'
        );

        $metadata = $dom->createElement('metadata');
        $schema = $dom->createElement('schema', 'ADL SCORM');
        $schemaversion = $dom->createElement('schemaversion', '1.2');
        $metadata->appendChild($schema);
        $metadata->appendChild($schemaversion);
        $manifest->appendChild($metadata);

        $organizations = $dom->createElement('organizations');
        $organizations->setAttribute('default', 'org_1');

        $organization = $dom->createElement('organization');
        $organization->setAttribute('identifier', 'org_1');
        $organization->setAttribute('title', $ova->titulo);

        foreach ($ova->lecciones as $leccion) {
            $item = $dom->createElement('item');
            $item->setAttribute('identifier', 'lec_' . $leccion->id);
            $item->setAttribute('identifierref', 'res_html');
            $item->setAttribute('title', $leccion->titulo);

            if ($leccion->actividadesRefuerzo && $leccion->actividadesRefuerzo->count() > 0) {
                foreach ($leccion->actividadesRefuerzo as $actividad) {
                    $subitem = $dom->createElement('item');
                    $subitem->setAttribute('identifier', 'act_' . $actividad->id);
                    $subitem->setAttribute('identifierref', 'res_html');
                    $subitem->setAttribute('title', $actividad->subtipo . ' - ' . $leccion->titulo);
                    $item->appendChild($subitem);
                }
            }

            $organization->appendChild($item);
        }

        $organizations->appendChild($organization);
        $manifest->appendChild($organizations);

        $resources = $dom->createElement('resources');
        $resource = $dom->createElement('resource');
        $resource->setAttribute('identifier', 'res_html');
        $resource->setAttribute('type', 'webcontent');
        $resource->setAttributeNS('http://www.adlnet.org/xsd/adlcp_rootv1p2', 'adlcp:scormtype', 'sco');
        $resource->setAttribute('href', 'index.html');

        $file = $dom->createElement('file');
        $file->setAttribute('href', 'index.html');
        $resource->appendChild($file);

        $assetsDir = $exportDir . '/assets';
        if (is_dir($assetsDir)) {
            $assetFiles = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($assetsDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );
            foreach ($assetFiles as $assetFile) {
                $relativePath = 'assets/' . substr($assetFile->getPathname(), strlen($assetsDir) + 1);
                $f = $dom->createElement('file');
                $f->setAttribute('href', str_replace('\\', '/', $relativePath));
                $resource->appendChild($f);
            }
        }

        $resources->appendChild($resource);
        $manifest->appendChild($resources);

        $dom->appendChild($manifest);
        $dom->save($exportDir . '/imsmanifest.xml');
    }
}
