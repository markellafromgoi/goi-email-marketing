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

/* @bundles/CoreBundle/Helper/ImportHelper.php */
class __TwigTemplate_da924085a38061b16a62f13b8389f3bf extends Template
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

class ImportHelper
{
    public function __construct(
        private PathsHelper \$pathsHelper,
    ) {
    }

    /**
     * @return array<string, mixed>
     *
     * @throws \\RuntimeException If the ZIP file cannot be opened or JSON is invalid
     */
    public function readZipFile(string \$filePath): array
    {
        // Use Mautic setting, instead of sys_get_temp_dir. The latter is considered unsafe, because other processes are able to read from the dir.
        \$tempDir      = \$this->pathsHelper->getTemporaryPath();
        \$zip          = new \\ZipArchive();
        \$jsonFilePath = null;

        // Zip Bomb protection constants
        \$maxFiles     = 1000;  // Maximum number of files
        \$maxSize      = 100 * 1024 * 1024;  // 100MB total uncompressed size
        \$maxRatio     = 10;    // Maximum compression ratio (1:10)
        \$readLength   = 1024;  // Read buffer size

        if (true !== \$zip->open(\$filePath)) {
            throw new \\RuntimeException(sprintf(\x27Unable to open ZIP file: %s\x27, \$filePath));
        }

        \$fileCount   = 0;
        \$totalSize   = 0;
        // Store file information before closing the ZIP
        \$fileList = [];
        for (\$i = 0; \$i < \$zip->numFiles; ++\$i) {
            \$filename = \$zip->getNameIndex(\$i);
            if (!empty(\$filename)) {
                \$fileList[] = \$filename;
            }
        }

        // Validate all files before extraction
        for (\$i = 0; \$i < \$zip->numFiles; ++\$i) {
            \$filename = \$zip->getNameIndex(\$i);
            \$stat     = \$zip->statIndex(\$i);

            // Skip empty filenames
            if (empty(\$filename)) {
                continue;
            }

            // Check file count limit
            if (!str_ends_with(\$filename, \x27/\x27)) {
                ++\$fileCount;
                if (\$fileCount > \$maxFiles) {
                    \$zip->close();
                    throw new \\RuntimeException(\x27ZIP file contains too many files.\x27);
                }
            }

            // Check path traversal
            \$normalizedFilename = \$this->normalizePath(\$filename);
            if (str_contains(\$normalizedFilename, \x27..\x27) || str_starts_with(\$normalizedFilename, \x27/\x27)) {
                \$zip->close();
                throw new \\RuntimeException(\x27Unsafe file path detected in ZIP: \x27.\$filename);
            }

            // Check compression ratio for potential zip bomb
            if (isset(\$stat[\x27size\x27]) && isset(\$stat[\x27comp_size\x27]) && \$stat[\x27comp_size\x27] > 0) {
                \$ratio = \$stat[\x27size\x27] / \$stat[\x27comp_size\x27];
                if (\$ratio > \$maxRatio) {
                    \$zip->close();
                    throw new \\RuntimeException(\x27Suspicious compression ratio detected in ZIP file.\x27);
                }
            }
        }

        // Extract files using streaming to prevent zip bomb
        for (\$i = 0; \$i < \$zip->numFiles; ++\$i) {
            \$filename = \$zip->getNameIndex(\$i);
            \$stat     = \$zip->statIndex(\$i);

            if (empty(\$filename)) {
                continue;
            }

            \$normalizedFilename = \$this->normalizePath(\$filename);
            \$sourcePath         = \$tempDir.\x27/\x27.\$normalizedFilename;

            if (!str_ends_with(\$filename, \x27/\x27)) {
                // Create directory if needed
                \$dirPath = dirname(\$sourcePath);
                if (!is_dir(\$dirPath) && !mkdir(\$dirPath, 0755, true) && !is_dir(\$dirPath)) {
                    \$zip->close();
                    throw new \\RuntimeException(sprintf(\x27Failed to create directory: %s\x27, \$dirPath));
                }

                // Stream extract file to prevent zip bomb
                \$fp = \$zip->getStream(\$filename);
                if (!\$fp) {
                    \$zip->close();
                    throw new \\RuntimeException(\x27Failed to open file stream from ZIP.\x27);
                }

                \$currentSize = 0;
                \$fileHandle  = fopen(\$sourcePath, \x27wb\x27);
                if (!\$fileHandle) {
                    fclose(\$fp);
                    \$zip->close();
                    throw new \\RuntimeException(\x27Failed to create file: \x27.\$sourcePath);
                }

                while (!feof(\$fp)) {
                    \$data = fread(\$fp, \$readLength);
                    if (false === \$data) {
                        break;
                    }

                    \$currentSize += strlen(\$data);
                    \$totalSize += strlen(\$data);

                    // Check total size limit
                    if (\$totalSize > \$maxSize) {
                        fclose(\$fileHandle);
                        fclose(\$fp);
                        \$zip->close();
                        throw new \\RuntimeException(\x27Uncompressed ZIP contents exceed allowed size.\x27);
                    }

                    // Check compression ratio during extraction
                    if (isset(\$stat[\x27comp_size\x27]) && \$stat[\x27comp_size\x27] > 0) {
                        \$ratio = \$currentSize / \$stat[\x27comp_size\x27];
                        if (\$ratio > \$maxRatio) {
                            fclose(\$fileHandle);
                            fclose(\$fp);
                            \$zip->close();
                            throw new \\RuntimeException(\x27Suspicious compression ratio detected during extraction.\x27);
                        }
                    }

                    fwrite(\$fileHandle, \$data);
                }

                fclose(\$fileHandle);
                fclose(\$fp);
            } else {
                // Create directory
                if (!is_dir(\$sourcePath) && !mkdir(\$sourcePath, 0755, true) && !is_dir(\$sourcePath)) {
                    \$zip->close();
                    throw new \\RuntimeException(sprintf(\x27Failed to create directory: %s\x27, \$sourcePath));
                }
            }
        }

        \$zip->close();

        \$mediaPath = \$this->pathsHelper->getMediaPath().\x27/files/\x27;

        // Process extracted files using stored file list
        foreach (\$fileList as \$filename) {
            \$normalizedFilename = \$this->normalizePath(\$filename);
            \$sourcePath         = \$tempDir.\x27/\x27.\$normalizedFilename;
            \$destinationPath    = \$mediaPath.substr(\$normalizedFilename, strlen(\x27assets/\x27));

            if (str_starts_with(\$normalizedFilename, \x27assets/\x27)) {
                if (is_dir(\$sourcePath)) {
                    if (!is_dir(\$destinationPath) && !mkdir(\$destinationPath, 0755, true) && !is_dir(\$destinationPath)) {
                        throw new \\RuntimeException(sprintf(\x27Failed to create directory: %s\x27, \$destinationPath));
                    }
                } else {
                    \$dirPath = dirname(\$destinationPath);
                    if (!is_dir(\$dirPath) && !mkdir(\$dirPath, 0755, true) && !is_dir(\$dirPath)) {
                        throw new \\RuntimeException(sprintf(\x27Failed to create directory: %s\x27, \$dirPath));
                    }
                    if (!copy(\$sourcePath, \$destinationPath)) {
                        throw new \\RuntimeException(sprintf(\x27Failed to copy file to destination: %s\x27, \$destinationPath));
                    }
                }
            } elseif (\x27json\x27 === pathinfo(\$normalizedFilename, PATHINFO_EXTENSION)) {
                \$jsonFilePath = \$tempDir.\x27/\x27.\$normalizedFilename;
            }
        }

        if (!\$jsonFilePath || !is_readable(\$jsonFilePath)) {
            throw new \\RuntimeException(\x27JSON file not found or not readable in ZIP archive.\x27);
        }

        \$fileContents = file_get_contents(\$jsonFilePath);
        if (false === \$fileContents) {
            throw new \\RuntimeException(\x27Failed to read JSON file contents.\x27);
        }

        \$jsonData = json_decode(\$fileContents, true);
        if (JSON_ERROR_NONE !== json_last_error()) {
            unlink(\$jsonFilePath);
            throw new \\RuntimeException(\x27Invalid JSON: \x27.json_last_error_msg());
        }

        return \$jsonData;
    }

    private function normalizePath(string \$path): string
    {
        \$parts    = [];
        \$unixPath = str_replace(\x27\\\\\x27, \x27/\x27, \$path);
        \$absolute = str_starts_with(\$unixPath, \x27/\x27);
        \$segments = explode(\x27/\x27, \$unixPath);

        foreach (\$segments as \$segment) {
            if (\x27\x27 === \$segment || \x27.\x27 === \$segment) {
                continue;
            }
            if (\x27..\x27 === \$segment) {
                if (!empty(\$parts)) {
                    array_pop(\$parts);
                } else {
                    // Cannot resolve upward — preserve so callers detect traversal.
                    \$parts[] = \x27..\x27;
                }
            } else {
                \$parts[] = \$segment;
            }
        }

        return (\$absolute ? \x27/\x27 : \x27\x27).implode(\x27/\x27, \$parts);
    }

    /**
     * @param array<string, string|array<mixed, mixed>> &\$input
     */
    public function recursiveRemoveEmailaddress(array &\$input): void
    {
        foreach (\$input as &\$value) {
            if (is_string(\$value)) {
                if (filter_var(\$value, FILTER_VALIDATE_EMAIL)) {
                    \$value = \x27\x27;
                } else {
                    \$value = preg_replace(
                        \x27/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}/\x27,
                        \x27\x27,
                        \$value
                    );
                }
            } elseif (is_array(\$value)) {
                \$this->recursiveRemoveEmailaddress(\$value);
            }
        }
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
        return "@bundles/CoreBundle/Helper/ImportHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/ImportHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/ImportHelper.php");
    }
}
