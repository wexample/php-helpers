<?php

namespace Wexample\Helpers\Helper;

class DirHelper
{
    /**
     * Creates a directory recursively.
     *
     * This function checks if the directory already exists. If not, it attempts
     * to create it recursively. If the directory cannot be created, a RuntimeException
     * is thrown.
     *
     * @param string $path The path of the directory to create.
     * @param int $mode The permissions mode (default is 0755).
     * @return bool Returns true if the directory exists or was successfully created.
     * @throws \RuntimeException If the directory creation fails.
     */
    public static function createDirRecursive(
        string $path,
        int $mode = 0755
    ): bool {
        // Checked again after a failed mkdir(): another process (a parallel
        // worker, a concurrent test) may have created it in between, which is
        // the outcome wanted, not a failure. The warning mkdir() raises in that
        // case is silenced so it does not turn into an exception on its own.
        if (! is_dir($path) && ! @mkdir($path, $mode, true) && ! is_dir($path)) {
            throw new \RuntimeException("Failed to create directory: " . $path);
        }

        return true;
    }

    /**
     * Removes a directory recursively.
     *
     * This function deletes a directory and all its contents (files and subdirectories).
     * If the directory does not exist, the function returns without error.
     *
     * @param string $dir The path of the directory to remove.
     * @return void
     */
    public static function removeDirRecursive(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = "{$dir}/{$file}";
            // A link is removed itself and never entered: is_dir() follows it,
            // and what it points at, somewhere outside the tree, would be
            // emptied in its place.
            is_dir($path) && ! is_link($path) ? self::removeDirRecursive($path) : unlink($path);
        }
        rmdir($dir);
    }

    /**
     * List files in a directory using a glob pattern.
     */
    public static function listFiles(
        string $dir,
        string $pattern = '*'
    ): array {
        if (! is_dir($dir)) {
            return [];
        }

        $path = rtrim($dir, '/').'/'.$pattern;
        $files = glob($path) ?: [];

        $files = array_values(array_filter($files, 'is_file'));
        sort($files);

        return $files;
    }
}
