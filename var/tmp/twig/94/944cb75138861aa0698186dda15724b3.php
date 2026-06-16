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

/* @bundles/CoreBundle/ErrorHandler/ErrorHandler.php */
class __TwigTemplate_58860098cb4f154fcb7c51172cff6cae extends Template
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

namespace Mautic\\CoreBundle\\ErrorHandler {
    use Mautic\\CoreBundle\\Exception\\DatabaseConnectionException;
    use Mautic\\CoreBundle\\Exception\\ErrorHandlerException;
    use Mautic\\CoreBundle\\Exception\\MessageOnlyErrorHandlerException;
    use Psr\\Log\\LoggerInterface;
    use Psr\\Log\\LogLevel;
    use Symfony\\Component\\ErrorHandler\\Debug;
    use Symfony\\Component\\ErrorHandler\\Error\\FatalError;
    use Symfony\\Component\\ErrorHandler\\Error\\OutOfMemoryError;
    use Symfony\\Component\\ErrorHandler\\Exception\\FlattenException;

    class ErrorHandler
    {
        public static \$handler;

        /**
         * @var string
         */
        private static \$environment;

        /**
         * @var LoggerInterface
         */
        private \$debugLogger;

        /**
         * @var LoggerInterface
         */
        private \$displayErrors;

        /**
         * @var LoggerInterface
         */
        private \$logger;

        private \$mainLogger;

        /**
         * @var string
         */
        private static \$root;

        public function __construct()
        {
            self::\$root = realpath(__DIR__.\x27/../../../../\x27);
        }

        /**
         * @param mixed               \$log
         * @param string|array<mixed> \$context
         * @param bool                \$backtrace
         */
        public static function logDebugEntry(\$log, \$context = \x27null\x27, \$backtrace = false): void
        {
            if (\$debugLogger = self::\$handler->getDebugLogger()) {
                if (!is_array(\$context)) {
                    if (null === \$context) {
                        \$context = [\x27null\x27];
                    } else {
                        \$context = (array) \$context;
                    }
                }

                if (is_array(\$log)) {
                    array_unshift(\$context, \$log);
                    \$log = \x27Array (\x27.count(\$log).\x27)\x27;
                } elseif (!is_string(\$log)) {
                    \$log = var_export(\$log, true);
                }

                \$debug = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
                if (true === \$backtrace) {
                    \$context[\x27trace\x27] = array_slice(\$debug, 1, 5);
                }

                if (__FILE__ === \$debug[0][\x27file\x27]) {
                    \$file             = \$debug[1];
                    \$file[\x27function\x27] = \$debug[2][\x27function\x27];
                } else {
                    \$file             = \$debug[1];
                    \$file[\x27function\x27] = \$debug[1][\x27function\x27];
                }

                \$log = str_replace(self::\$root, \x27\x27, \$file[\x27file\x27]).\x27:\x27.\$file[\x27line\x27].\x27 in \x27.\$file[\x27function\x27].\x27(): \x27.\$log;

                \$debugLogger->debug(\$log, \$context);
            }
        }

        /**
         * @return mixed
         */
        public function getDebugLogger()
        {
            return \$this->debugLogger;
        }

        public function setDebugLogger(\$logger): void
        {
            \$this->debugLogger = \$logger;
        }

        /**
         * @return ErrorHandler
         */
        public static function getHandler()
        {
            if (!self::\$handler) {
                // Handler has not been created so likely coming in through browser-kit client for tests
                self::register();
            }

            return self::\$handler;
        }

        /**
         * @param string \$file
         * @param int    \$line
         * @param array  \$context
         *
         * @throws \\ErrorException
         */
        public function handleError(\$level, \$message, \$file = \x27unknown\x27, \$line = 0, \$context = []): bool
        {
            \$errorReporting = (\x27dev\x27 === self::\$environment) ? -1 : error_reporting();
            if (\$level & \$errorReporting) {
                switch (true) {
                    case \$level & E_STRICT:
                    case \$level & E_NOTICE:
                    case \$level & E_USER_NOTICE:
                        \$logLevel = LogLevel::NOTICE;
                        break;
                    case \$level & E_WARNING:
                    case \$level & E_USER_WARNING:
                        \$logLevel = LogLevel::WARNING;
                        break;
                    case \$level & E_DEPRECATED:
                    case \$level & E_USER_DEPRECATED:
                        \$logLevel = LogLevel::DEBUG;
                        break;
                    default:
                        \$logLevel = LogLevel::ERROR;
                }

                \$message = \x27PHP \x27.\$this->getErrorName(\$level).\" - \$message\";
                if (LogLevel::DEBUG === \$logLevel) {
                    \$this->log(\$logLevel, \"\$message - in file \$file - at line \$line\", \$context);
                } elseif (\$this->displayErrors) {
                    throw new \\ErrorException(\$message, 0, \$level, \$file, \$line);
                } else {
                    \$this->log(\$logLevel, \"\$message - in file \$file - at line \$line\", \$context);
                }
            }

            return false;
        }

        /**
         * @param bool \$returnContent
         * @param bool \$inTemplate
         *
         * @return bool|string|void
         */
        public function handleException(\$exception, \$returnContent = false, \$inTemplate = false)
        {
            if (!\$error = self::prepareExceptionForOutput(\$exception)) {
                return false;
            }

            \$content = \$this->generateResponse(\$error, \$inTemplate);

            \$message = \$error[\x27logMessage\x27] ?? \$error[\x27message\x27];
            \$this->log(LogLevel::ERROR, \"\$message - in file {\$error[\x27file\x27]} - at line {\$error[\x27line\x27]}\", [], \$error[\x27trace\x27]);

            if (\$returnContent) {
                return \$content;
            }

            http_response_code(500);

            if (!empty(\$GLOBALS[\x27MAUTIC_AJAX_DIRECT_RENDER\x27])) {
                header(\x27Content-Type: application/json\x27);
                \$content = json_encode([\x27newContent\x27 => \$content]);
            }

            echo \$content;

            return false;
        }

        /**
         * Log fatal error to Mautic\x27s logs and throw exception for the parent generic error page to catch.
         *
         * @throws \\Exception
         */
        public function handleFatal(): bool
        {
            static \$handlingFatal = false;
            \$error                = error_get_last();

            if (null !== \$error) {
                \$name = \$this->getErrorName(\$error[\x27type\x27]);
                if (\$error[\x27type\x27] & (E_PARSE | E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR)) {
                    if (!\$handlingFatal) {
                        // Prevent fatal loop
                        \$handlingFatal = true;
                        \$this->log(LogLevel::ERROR, \"PHP \$name: {\$error[\x27message\x27]} - in file {\$error[\x27file\x27]} - at line {\$error[\x27line\x27]}\");

                        if (str_starts_with(\$error[\x27message\x27], \x27Allowed memory\x27) || str_starts_with(\$error[\x27message\x27], \x27Out of memory\x27)) {
                            \$exception = new OutOfMemoryError(
                                \$this->getErrorName(\$error[\x27type\x27]).\x27: \x27.\$error[\x27message\x27],
                                0,
                                \$error,
                                2,
                                false
                            );
                        } else {
                            \$exception = new FatalError(
                                \$this->getErrorName(\$error[\x27type\x27]).\x27: \x27.\$error[\x27message\x27],
                                0,
                                \$error,
                                2,
                                true
                            );
                        }

                        \$this->handleException(\$exception);
                    }
                }
            }

            return false;
        }

        /**
         * @return array
         */
        public static function prepareExceptionForOutput(\$exception)
        {
            \$inline             = null;
            \$logMessage         = null;

            if (!\$exception instanceof \\Exception && !\$exception instanceof FlattenException) {
                if (\$exception instanceof \\Throwable) {
                    \$exception = new FatalError(\$exception->getMessage(), \$exception->getCode(), [\x27file\x27 => \$exception->getFile(), \x27line\x27 => \$exception->getLine()], 2, true);
                    \$inline    = false;
                } else {
                    return false;
                }
            }

            \$showExceptionMessage = false;
            \$showExceptionDetails = false;
            if (\$exception instanceof ErrorHandlerException) {
                \$showExceptionMessage = \$exception->showMessage();
                \$showExceptionDetails = true;
                \$message              = \$exception->getMessage();

                if (\$previous = \$exception->getPrevious()) {
                    \$exception  = \$previous;
                    \$logMessage = \$exception->getMessage();

                    if (\x27dev\x27 === self::\$environment) {
                        \$message = \x27<strong>\x27.\$exception::class.\x27:</strong> \x27.\$exception->getMessage();
                    }
                }
            } elseif (\$exception instanceof DatabaseConnectionException) {
                \$showExceptionMessage = true;
            }

            if (\$exception instanceof MessageOnlyErrorHandlerException) {
                \$showExceptionDetails = false;
            }

            \$type = (\$exception instanceof \\ErrorException) ? \$exception->getSeverity() : E_ERROR;

            if (!\$exception instanceof FlattenException) {
                \$exception = FlattenException::createFromThrowable(\$exception);
            }

            if (empty(\$message)) {
                \$message = (\$showExceptionMessage && \x27dev\x27 !== self::\$environment) ? \$exception->getMessage()
                    : \x27<strong>\x27.\$exception->getClass().\x27:</strong> \x27.\$exception->getMessage();
            }

            if (\$previous = \$exception->getPrevious()) {
                if (\$previous = self::prepareExceptionForOutput(\$previous)) {
                    \$previous[\x27isPrevious\x27] = true;
                }
            }

            \$handlingException = true;
            \$line              = \$exception->getLine();
            \$file              = \$exception->getFile();
            \$trace             = \$exception->getTrace();
            \$context           = (method_exists(\$exception, \x27getContext\x27)) ? \$exception->getContext() : [];

            return compact([\x27inline\x27, \x27type\x27, \x27message\x27, \x27logMessage\x27, \x27line\x27, \x27file\x27, \x27trace\x27, \x27context\x27, \x27showExceptionMessage\x27, \x27showExceptionDetails\x27, \x27previous\x27]);
        }

        /**
         * @param string \$environment
         *
         * @return ErrorHandler
         */
        public static function register(\$environment = \x27prod\x27)
        {
            if (\x27dev\x27 === \$environment) {
                Debug::enable();
            }

            self::\$handler = new self();
            self::\$handler->setEnvironment(\$environment);

            /**
             * We need PHPUnit to convert notices/warnings/etc. to exceptions, so
             * we can\x27t use our own ErrorHandler in that case.
             */
            if (!defined(\x27IS_PHPUNIT\x27)) {
                // Log PHP fatal errors
                register_shutdown_function([self::\$handler, \x27handleFatal\x27]);

                // Log general PHP errors
                set_exception_handler([self::\$handler, \x27handleException\x27]);
                set_error_handler([self::\$handler, \x27handleError\x27]);

                // Hide errors by default so we can format them
                self::\$handler->setDisplayErrors((\x27dev\x27 === \$environment) ? 1 : 0); // ini_get(\x27display_errors\x27));
                ini_set(\x27display_errors\x27, \x270\x27);
            }

            return self::\$handler;
        }

        /**
         * @param mixed \$displayErrors
         *
         * @return ErrorHandler
         */
        public function setDisplayErrors(\$displayErrors)
        {
            \$this->displayErrors = \$displayErrors;

            return \$this;
        }

        /**
         * @param string \$environment
         *
         * @return ErrorHandler
         */
        public function setEnvironment(\$environment)
        {
            self::\$environment = \$environment;

            return \$this;
        }

        /**
         * @param LoggerInterface \$logger
         *
         * @return ErrorHandler
         */
        public function setLogger(\$logger)
        {
            \$this->logger = \$logger;

            return \$this;
        }

        /**
         * @param mixed \$mainLogger
         *
         * @return ErrorHandler
         */
        public function setMainLogger(\$mainLogger)
        {
            \$this->mainLogger = \$mainLogger;

            return \$this;
        }

        /**
         * @param array \$context
         */
        protected function log(\$logLevel, \$message, \$context = [], \$debugTrace = null)
        {
            \$message = strip_tags(\$message);
            if (\$this->logger) {
                if (LogLevel::DEBUG === \$logLevel) {
                    \$this->mainLogger->log(\$logLevel, \$message, \$context);
                } else {
                    \$this->logger->log(\$logLevel, \$message, \$context);

                    if (\$this->debugLogger) {
                        if (\$debugTrace) {
                            // Just a snippet
                            \$context[\x27trace\x27] = array_slice(\$debugTrace, 0, 50);
                        }
                        \$this->debugLogger->log(\$logLevel, \$message, \$context);
                    }
                }
            } else {
                error_log(\$message);
            }
        }

        /**
         * @param mixed[] \$error
         * @param bool    \$inTemplate
         *
         * @return mixed|string
         */
        private function generateResponse(\$error, \$inTemplate = false)
        {
            // Get a trace
            if (\x27dev\x27 == self::\$environment) {
                if (empty(\$error[\x27trace\x27])) {
                    ob_start();
                    debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
                    \$trace = ob_get_contents();
                    ob_end_clean();

                    // Remove first item from backtrace as it\x27s this function which
                    // is redundant.
                    \$error[\x27trace\x27] = preg_replace(\x27/^#0\\s+\x27.__FUNCTION__.\"[^\\n]*\\n/\", \x27\x27, \$trace, 1);

                    // Renumber backtrace items.
                    \$error[\x27trace\x27] = preg_replace_callback(
                        \x27/^#(\\d+)/m\x27,
                        fn (\$matches): string => \x27#\x27.(\$matches[1] + 1).\x27&nbsp;&nbsp;\x27,
                        \$error[\x27trace\x27]
                    );
                }
            }

            \$isAjax = (isset(\$_SERVER[\x27HTTP_X_REQUESTED_WITH\x27]) && \x27XMLHttpRequest\x27 == \$_SERVER[\x27HTTP_X_REQUESTED_WITH\x27])
                || (isset(\$_SERVER[\x27HTTP_ACCEPT\x27]) && \x27application/json\x27 === \$_SERVER[\x27HTTP_ACCEPT\x27]);

            if (!\$inTemplate && !defined(\x27MAUTIC_RENDERING_TEMPLATE\x27) && \$isAjax) {
                \$dataArray = [];
                if (!\$this->displayErrors && empty(\$error[\x27showExceptionMessage\x27])) {
                    \$error[\x27message\x27] = \x27The site is currently offline due to encountering an error. If the problem persists, please contact the system administrator. System administrators, check server logs for errors.\x27;
                }

                \$error[\x27message\x27]    = strip_tags(\$error[\x27message\x27]);
                \$dataArray[\x27errors\x27] = [
                    [
                        \x27message\x27 => \$error[\x27message\x27],
                        \x27code\x27    => 500,
                        \x27type\x27    => null,
                    ],
                ];

                if (\x27dev\x27 == self::\$environment) {
                    \$dataArray[\x27trace\x27] = \$error[\x27trace\x27];
                    if (isset(\$error[\x27context\x27])) {
                        \$dataArray[\x27context\x27] = \$error[\x27context\x27];
                    }

                    foreach (\$dataArray[\x27trace\x27] as &\$trace) {
                        unset(\$trace[\x27args\x27]);
                    }
                }

                header(\x27Content-Type: application/json\x27);

                return json_encode(\$dataArray);
            }

            if (\x27dev\x27 == self::\$environment || \$this->displayErrors) {
                \$error[\x27file\x27]          = str_replace(self::\$root, \x27\x27, \$error[\x27file\x27]);
                \$errorMessage           = \$error[\x27logMessage\x27] ?? \$error[\x27message\x27];
                \$error[\x27message\x27]       = \"\$errorMessage - in file {\$error[\x27file\x27]} - at line {\$error[\x27line\x27]}\";
            } else {
                if (empty(\$error[\x27showExceptionMessage\x27]) && empty(\$error[\x27showExceptionDetails\x27])) {
                    unset(\$error);
                    \$error[\x27message\x27]    = \x27The site is currently offline due to encountering an error. If the problem persists, please contact the system administrator.\x27;
                    \$error[\x27submessage\x27] = \x27System administrators, check server logs for errors.\x27;
                }
                if (!empty(\$error[\x27showExceptionMessage\x27]) && empty(\$error[\x27showExceptionDetails\x27])) {
                    unset(\$error[\x27file\x27]);
                    unset(\$error[\x27trace\x27]);
                    unset(\$error[\x27context\x27]);
                    unset(\$error[\x27line\x27]);
                }
            }

            defined(\x27MAUTIC_OFFLINE\x27) or define(\x27MAUTIC_OFFLINE\x27, 1);

            try {
                // Get the URLs base path
                \$base  = str_replace([\x27index.php\x27], \x27\x27, \$_SERVER[\x27SCRIPT_NAME\x27]);

                // Determine if there is an asset prefix
                \$root = self::\$root;

                /** @var array<string, mixed> \$paths */
                \$paths = [];
                include self::\$root.\x27/app/config/paths.php\x27;

                \$assetPrefix = \$paths[\x27asset_prefix\x27];
                if (!empty(\$assetPrefix)) {
                    if (str_ends_with(\$assetPrefix, \x27/\x27)) {
                        \$assetPrefix = substr(\$assetPrefix, 0, -1);
                    }
                }
                \$mediaBase          = \$assetPrefix.\$base.\$paths[\x27media\x27];
                \$error[\x27mediaBase\x27] = \$mediaBase;

                \$assetBase          = \$assetPrefix.\$base.\$paths[\x27assets\x27];
                \$error[\x27assetBase\x27] = \$assetBase;

                // Allow a custom error page
                \$loader             = new \\Twig\\Loader\\FilesystemLoader([\x27app/bundles/CoreBundle/Resources/views/Offline\x27, \x27app/bundles/CoreBundle/Resources/views/Exception\x27]);
                \$twig               = new \\Twig\\Environment(\$loader);
                // This is the same filter Located at Mautic\\CoreBundle\\Twig\\Extension\\ExceptionExtension;
                \$twig->addFunction(new \\Twig\\TwigFunction(\x27getRootPath\x27, fn () => realpath(__DIR__.\x27/../../../../\x27)));

                if (\$loader->exists(\x27custom_offline.html.twig\x27)) {
                    \$content = \$twig->render(\x27custom_offline.html.twig\x27, [\x27error\x27 => \$error]);
                } else {
                    \$content = \$twig->render(\x27offline.html.twig\x27, [\x27error\x27 => \$error]);
                }
            } catch (\\Exception \$exception) {
                return \$exception->getMessage();
            }

            if (\x27dev\x27 == self::\$environment && !empty(\$error[\x27previous\x27])) {
                \$previousContent = \x27<div><h4>Previous Exceptions</h4>\x27.\$this->generateResponse(\$error[\x27previous\x27]).\x27</div>\x27;
                \$content         = str_replace(\x27<div id=\"previous\"></div>\x27, \$previousContent, \$content);
            }

            return \$content;
        }

        private function getErrorName(\$bit): string
        {
            return match (\$bit) {
                E_PARSE => \x27Parse Error\x27,
                E_ERROR, E_USER_ERROR, E_CORE_ERROR, E_RECOVERABLE_ERROR => \x27Error\x27,
                E_WARNING, E_USER_WARNING, E_CORE_WARNING => \x27Warning\x27,
                E_DEPRECATED, E_USER_DEPRECATED => \x27Deprecation\x27,
                default => \x27Notice\x27,
            };
        }
    }
}

namespace {
    use Mautic\\CoreBundle\\ErrorHandler\\ErrorHandler;

    if (!function_exists(\x27debugIt\x27)) {
        function debug_it(\$log, ...\$context): void
        {
            if (\x27dev\x27 === MAUTIC_ENV) {
                // Only allowing dev mode just in case uses accidentally left in code
                if (1 === count(\$context) && true === \$context[0]) {
                    ErrorHandler::logDebugEntry(\$log, \$context, true);
                } else {
                    ErrorHandler::logDebugEntry(\$log, (empty(\$context)) ? [] : \$context);
                }
            }
        }

        // Call this at each point of interest, passing a descriptive string
        function prof_flag(\$str): void
        {
            global \$prof_timing, \$prof_names;
            \$prof_timing[] = microtime(true);
            \$prof_names[]  = \$str;
        }

        // Call this when you\x27re done and want to see the results
        function prof_print(): void
        {
            global \$prof_timing, \$prof_names;
            \$size = count(\$prof_timing);
            for (\$i=0; \$i < \$size - 1; ++\$i) {
                echo \"<b>{\$prof_names[\$i]}</b><br>\";
                echo sprintf(\x27&nbsp;&nbsp;&nbsp;%f<br>\x27, \$prof_timing[\$i + 1] - \$prof_timing[\$i]);
            }
            echo \"<b>{\$prof_names[\$size - 1]}</b><br>\";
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
        return "@bundles/CoreBundle/ErrorHandler/ErrorHandler.php";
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
        return new Source("", "@bundles/CoreBundle/ErrorHandler/ErrorHandler.php", "/var/www/html/mautic/app/bundles/CoreBundle/ErrorHandler/ErrorHandler.php");
    }
}
