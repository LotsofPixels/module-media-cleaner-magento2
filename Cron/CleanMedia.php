<?php
namespace Tinx\MediaCleaner\Cron;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Psr\Log\LoggerInterface;

class CleanMedia
{
    private Filesystem $filesystem;
    private LoggerInterface $logger;

    private array $targetPaths = [
        'custom_options/quote',
        'customer_address',
    ];

    public function __construct(
        Filesystem $filesystem,
        LoggerInterface $logger
    ) {
        $this->filesystem = $filesystem;
        $this->logger = $logger;
    }

    public function execute(): void
    {
        $mediaDir = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA)->getAbsolutePath();

        foreach ($this->targetPaths as $relativePath) {
            $fullPath = rtrim($mediaDir, '/') . '/' . $relativePath;

            if (!is_dir($fullPath)) {
                $this->logger->warning("Tinx MediaCleaner: Directory not found: $fullPath");
                continue;
            }

            $count = 0;
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($fullPath, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );

            foreach ($iterator as $file) {
                try {
                    if ($file->isLink() || $file->isFile()) {
                        unlink($file->getRealPath());
                        $count++;
                    } elseif ($file->isDir()) {
                        rmdir($file->getRealPath());
                        $count++;
                    }
                } catch (\Exception $e) {
                    $this->logger->error("Tinx MediaCleaner: Error deleting {$file->getRealPath()}: {$e->getMessage()}");
                }
            }

            $this->logger->info("Tinx MediaCleaner: Cleaned $fullPath — $count item(s) removed.");
        }
    }
}
