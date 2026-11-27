<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PptExport extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('pptx_export');
    }
    public function download()
    {
        // ✅ Fixed autoloader — maps all PhpOffice namespaces correctly
        spl_autoload_register(function ($class) {

            // Map each namespace to its correct physical path
            $map = [
                'PhpOffice\\PhpPresentation\\'  => APPPATH . 'third_party/PhpOffice/PhpPresentation/src/PhpPresentation/',
                'PhpOffice\\Common\\'            => APPPATH . 'third_party/PhpOffice/Common/src/Common/',
                'PhpOffice\\Math\\'              => APPPATH . 'third_party/PhpOffice/Math/src/Math/',
            ];

            foreach ($map as $namespace => $baseDir) {
                $len = strlen($namespace);
                if (strncmp($class, $namespace, $len) !== 0) {
                    continue;
                }
                $relativeClass = substr($class, $len);
                $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

                // ✅ Debug — log missing files so you can trace exact path issues
                if (!file_exists($file)) {
                    error_log('PPT AUTOLOADER MISSING: ' . $file);
                    continue;
                }

                require_once $file;
                return;
            }
        });

        // ✅ Verify SlideMaster exists before proceeding
        $slideMasterFile = APPPATH . 'third_party/PhpOffice/PhpPresentation/src/PhpPresentation/Slide/SlideMaster.php';
        if (!file_exists($slideMasterFile)) {
            die('
                <pre>
                SlideMaster.php not found at:
                ' . $slideMasterFile . '

                Please verify your third_party folder structure is:
                third_party/
                └── PhpOffice/
                    └── PhpPresentation/
                        └── src/
                            └── PhpPresentation/
                                ├── PhpPresentation.php
                                ├── Slide/
                                │   ├── SlideMaster.php
                                │   └── ...
                                └── ...
                </pre>
            ');
        }

        try {
            $ppt   = new \PhpOffice\PhpPresentation\PhpPresentation();
            $slide = $ppt->getActiveSlide();

            $shape = $slide->createRichTextShape()
                ->setHeight(150)
                ->setWidth(700)
                ->setOffsetX(50)
                ->setOffsetY(50);

            $shape->createTextRun('Geeta Bhawan Dashboard');
            $shape->createBreak();
            $shape->createTextRun('PowerPoint Export Working Successfully');

            $writer = \PhpOffice\PhpPresentation\IOFactory::createWriter($ppt, 'PowerPoint2007');

            header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
            header('Content-Disposition: attachment; filename="dashboard.pptx"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } catch (Throwable $e) {
            echo '<pre>';
            echo 'ERROR: ' . $e->getMessage() . "\n";
            echo 'FILE: '  . $e->getFile()    . "\n";
            echo 'LINE: '  . $e->getLine()    . "\n";
            echo '</pre>';
            exit;
        }
    }



    public function exportFromTableAsIs()
    {
        if (ob_get_level()) ob_end_clean();

        $title    = $this->input->post('title')    ?: 'Export';
        $filename = $this->input->post('filename') ?: 'export';
        $headers  = json_decode($this->input->post('headers'), true) ?: [];
        $rawRows  = json_decode($this->input->post('rows'),    true) ?: [];

        export_table_as_is_pptx($rawRows, $headers, $title, $filename);
    }

    // ── Called from JS exportTableToPpt() ─────────────────────────
    public function exportFromTable()
    {
        if (ob_get_level()) ob_end_clean();

        $title    = $this->input->post('title')    ?: 'Export';
        $filename = $this->input->post('filename') ?: 'export';
        $headers  = json_decode($this->input->post('headers'), true) ?: [];
        $rawRows  = json_decode($this->input->post('rows'),    true) ?: [];

        $rows = [];
        foreach ($rawRows as $rawRow) {
            $assocRow = [];
            foreach ($headers as $i => $header) {
                $assocRow[$header] = $rawRow[$i] ?? '';
            }
            $rows[] = $assocRow;
        }

        $columns = array_combine($headers, $headers);
        export_to_pptx($rows, $columns, $title, $filename);
    }
}
