<?php

declare(strict_types=1);

namespace Wexample\Helpers\Tests\Unit\Helper;

use PHPUnit\Framework\TestCase;
use Wexample\Helpers\Helper\DirHelper;

class DirHelperTest extends TestCase
{
    public function testDirectoryIsCreatedOnceAndThenFound(): void
    {
        $root = sys_get_temp_dir() . '/php-helpers-' . bin2hex(random_bytes(4));
        $path = $root . '/a/b';

        try {
            $this->assertTrue(DirHelper::createDirRecursive($path));
            $this->assertDirectoryExists($path);
            $this->assertTrue(DirHelper::createDirRecursive($path));
        } finally {
            DirHelper::removeDirRecursive($root);
        }

        $this->assertDirectoryDoesNotExist($root);
    }

    public function testALinkMetInTheTreeIsRemovedAndWhatItPointsAtIsKept(): void
    {
        $root = sys_get_temp_dir() . '/php-helpers-' . bin2hex(random_bytes(4));
        $tree = $root . '/tree';
        $outside = $root . '/outside';

        try {
            DirHelper::createDirRecursive($tree . '/sub');
            DirHelper::createDirRecursive($outside);
            file_put_contents($tree . '/sub/file.txt', 'in the tree');
            file_put_contents($outside . '/kept.txt', 'outside the tree');
            symlink($outside, $tree . '/linked-dir');
            symlink($outside . '/kept.txt', $tree . '/linked-file');

            DirHelper::removeDirRecursive($tree);

            $this->assertFileExists($outside . '/kept.txt');
            $this->assertDirectoryDoesNotExist($tree);
        } finally {
            DirHelper::removeDirRecursive($root);
        }
    }
}
