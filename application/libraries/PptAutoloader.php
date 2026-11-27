<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PptExport extends CI_Controller
{
    public function download()
    {
        // ================= AUTOLOADER (IMPORTANT FIX) =================
        spl_autoload_register(function ($class) {

            $prefix = 'PhpOffice\\';

            $baseDir = APPPATH . 'third_party/PhpOffice/';

            $len = strlen($prefix);

            if (strncmp($class, $prefix, $len) !== 0) {
                return;
            }

            $relativeClass = substr($class, $len);

            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

            if (file_exists($file)) {
                require_once $file;
            }
        });

        try {

            // ================= CREATE PPT =================
            $ppt = new \PhpOffice\PhpPresentation\PhpPresentation();

            $slide = $ppt->getActiveSlide();

            $shape = $slide->createRichTextShape()
                ->setHeight(150)
                ->setWidth(700)
                ->setOffsetX(50)
                ->setOffsetY(50);

            $shape->createTextRun("Geeta Bhawan Dashboard");
            $shape->createBreak();
            $shape->createTextRun("PowerPoint Export Working Successfully");

            // ================= DOWNLOAD =================
            $writer = \PhpOffice\PhpPresentation\IOFactory::createWriter(
                $ppt,
                'PowerPoint2007'
            );

            header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
            header('Content-Disposition: attachment; filename="dashboard.pptx"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;

        } catch (Throwable $e) {

            echo "<pre>";
            echo "ERROR: " . $e->getMessage() . "\n";
            echo "FILE: " . $e->getFile() . "\n";
            echo "LINE: " . $e->getLine() . "\n";
            echo "</pre>";
            exit;
        }
    }
}