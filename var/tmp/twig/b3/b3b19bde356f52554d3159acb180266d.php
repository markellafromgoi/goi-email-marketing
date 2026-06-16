<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/CoreBundle/Helper/ExportHelper.php */
class __TwigTemplate_d46497bebf97575f5e7c3a16ce29ccb5 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

declare(strict_types=1);

namespace Mautic\\CoreBundle\\Helper;

use Mautic\\CoreBundle\\Event\\JobExtendTimeEvent;
use Mautic\\CoreBundle\\Exception\\FilePathException;
use Mautic\\CoreBundle\\Model\\IteratorExportDataModel;
use Mautic\\CoreBundle\\ProcessSignal\\Exception\\SignalCaughtException;
use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalService;
use Mautic\\LeadBundle\\Entity\\Lead;
use PhpOffice\\PhpSpreadsheet\\IOFactory;
use PhpOffice\\PhpSpreadsheet\\Spreadsheet;
use PhpOffice\\PhpSpreadsheet\\Writer\\Csv;
use Symfony\\Component\\HttpFoundation\\BinaryFileResponse;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * Provides several functions for export-related tasks,
 * like exporting to CSV or Excel.
 */
class ExportHelper
{
    public const EXPORT_TYPE_EXCEL = \x27xlsx\x27;

    public const EXPORT_TYPE_CSV   = \x27csv\x27;

    public function __construct(
        private TranslatorInterface \$translator,
        private CoreParametersHelper \$coreParametersHelper,
        private FilePathResolver \$filePathResolver,
        private ProcessSignalService \$processSignalService,
        private EventDispatcherInterface \$eventDispatcher,
    ) {
    }

    /**
     * Returns supported export types as an array.
     */
    public function getSupportedExportTypes(): array
    {
        return [
            self::EXPORT_TYPE_CSV,
            self::EXPORT_TYPE_EXCEL,
        ];
    }

    /**
     * Exports data as the given export type. You can get available export types with getSupportedExportTypes().
     *
     * @param array|\\Iterator \$data
     */
    public function exportDataAs(\$data, string \$type, string \$filename): StreamedResponse
    {
        if (is_array(\$data)) {
            \$data = new \\ArrayIterator(\$data);
        }

        if (!\$data->valid()) {
            throw new \\Exception(\x27No or invalid data given\x27);
        }

        if (self::EXPORT_TYPE_EXCEL === \$type) {
            return \$this->exportAsExcel(\$data, \$filename);
        }

        if (self::EXPORT_TYPE_CSV === \$type) {
            return \$this->exportAsCsv(\$data, \$filename);
        }

        throw new \\InvalidArgumentException(\$this->translator->trans(\x27mautic.error.invalid.specific.export.type\x27, [\x27%type%\x27 => \$type, \x27%expected_type%\x27 => self::EXPORT_TYPE_EXCEL]));
    }

    public function exportDataIntoFile(IteratorExportDataModel \$data, string \$type, string \$fileName): string
    {
        if (!\$data->valid()) {
            throw new \\Exception(\x27No or invalid data given\x27);
        }

        if (self::EXPORT_TYPE_CSV === \$type) {
            return \$this->exportAsCsvIntoFile(\$data, \$fileName);
        }

        throw new \\InvalidArgumentException(\$this->translator->trans(\x27mautic.error.invalid.specific.export.type\x27, [\x27%type%\x27 => \$type, \x27%expected_type%\x27 => self::EXPORT_TYPE_CSV]));
    }

    public function zipFile(string \$filePath, string \$fileName): string
    {
        \$zipFilePath = str_replace(\x27.csv\x27, \x27.zip\x27, \$filePath);
        \$zipArchive  = new \\ZipArchive();

        if (true === \$zipArchive->open(\$zipFilePath, \\ZipArchive::OVERWRITE | \\ZipArchive::CREATE)) {
            \$zipArchive->addFile(\$filePath, \$fileName);
            \$zipArchive->close();
            \$this->filePathResolver->delete(\$filePath);

            return \$zipFilePath;
        }

        throw new FilePathException(\"Could not create zip archive at \$zipFilePath.\");
    }

    private function exportAsExcel(\\Iterator \$data, string \$filename): StreamedResponse
    {
        \$spreadsheet = \$this->getSpreadsheetGeneric(\$data, \$filename);

        \$objWriter = IOFactory::createWriter(\$spreadsheet, \x27Xlsx\x27);
        \$objWriter->setPreCalculateFormulas(false);

        \$response = new StreamedResponse(
            function () use (\$objWriter): void {
                \$objWriter->save(\x27php://output\x27);
            }
        );

        \$response->headers->set(\x27Content-Type\x27, \x27application/vnd.openxmlformats-officedocument.spreadsheetml.sheet\x27);
        \$response->headers->set(\x27Content-Disposition\x27, \x27attachment; filename=\"\x27.\$filename.\x27\"\x27);
        \$response->headers->set(\x27Expires\x27, \x270\x27);
        \$response->headers->set(\x27Cache-Control\x27, \x27must-revalidate\x27);
        \$response->headers->set(\x27Pragma\x27, \x27public\x27);

        return \$response;
    }

    private function getSpreadsheetGeneric(\\Iterator \$data, string \$filename): Spreadsheet
    {
        \$spreadsheet = new Spreadsheet();
        \$spreadsheet->getProperties()->setTitle(\$filename);
        \$spreadsheet->createSheet();

        \$rowCount = 2;
        foreach (\$data as \$key => \$row) {
            if (0 === \$key) {
                // Build the header row from keys in the current row.
                \$spreadsheet->getActiveSheet()->fromArray(array_keys(\$row), null, \x27A1\x27);
            }

            \$spreadsheet->getActiveSheet()->fromArray(\$row, null, \"A{\$rowCount}\");

            // Increment row
            ++\$rowCount;
        }

        return \$spreadsheet;
    }

    private function exportAsCsv(\\Iterator \$data, string \$filename): StreamedResponse
    {
        \$spreadsheet = \$this->getSpreadsheetGeneric(\$data, \$filename);
        \$objWriter   = new Csv(\$spreadsheet);
        \$objWriter->setPreCalculateFormulas(false);
        // For UTF-8 support
        \$objWriter->setUseBOM(true);

        \$response = new StreamedResponse(
            function () use (\$objWriter): void {
                \$objWriter->save(\x27php://output\x27);
            }
        );

        \$response->headers->set(\x27Content-Type\x27, \x27text/csv\x27);
        \$response->headers->set(\x27Content-Disposition\x27, \x27attachment; filename=\"\x27.\$filename.\x27\"\x27);
        \$response->headers->set(\x27Expires\x27, \x270\x27);
        \$response->headers->set(\x27Cache-Control\x27, \x27must-revalidate\x27);
        \$response->headers->set(\x27Pragma\x27, \x27public\x27);

        return \$response;
    }

    /**
     * @param \\Iterator<mixed> \$data
     *
     * @throws SignalCaughtException
     */
    private function exportAsCsvIntoFile(\\Iterator \$data, string \$fileName): string
    {
        \$filePath  = \$this->getValidContactExportFileName(\$fileName);
        \$handler   = @fopen(\$filePath, \x27ab+\x27);
        \$headerSet = false;

        foreach (\$data as \$row) {
            if (!\$headerSet) {
                CsvHelper::putCsv(\$handler, array_keys(\$row));
                \$headerSet = true;
            }

            \$this->eventDispatcher->dispatch(new JobExtendTimeEvent());
            CsvHelper::putCsv(\$handler, \$row);

            // Check if signal caught here
            \$this->processSignalService->throwExceptionIfSignalIsCaught();
        }

        fclose(\$handler);

        return \$filePath;
    }

    private function getValidContactExportFileName(string \$fileName): string
    {
        \$contactExportDir = \$this->coreParametersHelper->get(\x27contact_export_dir\x27);
        \$this->filePathResolver->createDirectory(\$contactExportDir);
        \$filePath     = \$contactExportDir.\x27/\x27.\$fileName;
        \$fileName     = (string) pathinfo(\$filePath, PATHINFO_FILENAME);
        \$extension    = (string) pathinfo(\$filePath, PATHINFO_EXTENSION);
        \$originalName = \$fileName;
        \$i            = 1;

        while (file_exists(\$filePath)) {
            \$fileName = \$originalName.\x27_\x27.\$i;
            \$filePath = \$contactExportDir.\x27/\x27.\$fileName.\x27.\x27.\$extension;
            ++\$i;
        }

        return \$filePath;
    }

    /**
     * @return array<string, string>
     */
    public function parseLeadToExport(Lead \$lead): array
    {
        \$leadExport = \$lead->getProfileFields();

        \$stage               = \$lead->getStage();
        \$leadExport[\x27stage\x27] = \$stage ? \$stage->getName() : null;

        return \$leadExport;
    }

    public function downloadAsZip(string \$filePath, string \$fileName): BinaryFileResponse
    {
        return new BinaryFileResponse(
            \$filePath,
            Response::HTTP_OK,
            [
                \x27Content-Type\x27        => \x27application/zip\x27,
                \x27Content-Disposition\x27 => \x27attachment; filename=\"\x27.\$fileName.\x27\"\x27,
                \x27Expires\x27             => 0,
                \x27Cache-Control\x27       => \x27must-revalidate\x27,
                \x27Pragma\x27              => \x27public\x27,
            ]
        );
    }

    /**
     * @param array<string|int, string> \$assetList
     */
    public function writeToZipFile(string \$jsonOutput, array \$assetList, string \$path): string
    {
        if (\x27\x27 === \$path) {
            \$tempDir      = sys_get_temp_dir();
            \$jsonFilePath = sprintf(\x27%s/entity_data.json\x27, \$tempDir);
            \$zipFilePath  = sprintf(\x27%s/entity_data.zip\x27, \$tempDir);
        } else {
            \$jsonFilePath = sprintf(\x27%s/entity_data.json\x27, \$path);
            \$zipFilePath  = sprintf(\x27%s/entity_data.zip\x27, \$path);
        }

        if (file_exists(\$jsonFilePath)) {
            unlink(\$jsonFilePath);
        }

        if (file_exists(\$zipFilePath)) {
            unlink(\$zipFilePath);
        }

        file_put_contents(\$jsonFilePath, \$jsonOutput);

        \$zip = new \\ZipArchive();
        if (true === \$zip->open(\$zipFilePath, \\ZipArchive::CREATE)) {
            \$zip->addFile(\$jsonFilePath, \x27entity_data.json\x27);
            foreach (\$assetList as \$assetPath) {
                if (file_exists(\$assetPath)) {
                    \$zip->addFile(\$assetPath, \x27assets/\x27.basename(\$assetPath));
                }
            }

            \$zip->close();
            @unlink(\$jsonFilePath);
        }

        return \$zipFilePath;
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Helper/ExportHelper.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Helper/ExportHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/ExportHelper.php");
    }
}
