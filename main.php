<?php declare(strict_types=1);

namespace App;

use Rejuvenate\Core\Scanner\ScannerContainer\ScannerContainer;
use Rejuvenate\RejuvenateContainer;
use Rejuvenate\Shopware\Twig\TwigCompilerPass;
use Rejuvenate\Shopware\Twig\TwigParser;

require_once __DIR__ . "/vendor/autoload.php";

$container = new RejuvenateContainer();

$container->addExtension(__DIR__."/src/Shopware/Twig", "config.php", TwigCompilerPass::class);
$container->compile();

$scannerContainer = new ScannerContainer($container, __DIR__."/folder", __DIR__."/folder/plugin-dump");
$scanner = $scannerContainer->getScanner("DTSTemplate");
$scanner = $scanner->initParser(TwigParser::class);
$scanner->processRules();