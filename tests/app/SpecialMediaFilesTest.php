<?php

/**
 * webtrees: online genealogy
 * Copyright (C) 2019 webtrees development team
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */

use Fisharebest\Webtrees\SpecialMediaFiles;

/**
 * Test publication-list and path checks for special media files.
 */
class SpecialMediaFilesTest extends \PHPUnit_Framework_TestCase
{
    public function testOnlyListedReadableFilesInsideTheMediaDirectoryAreResolved()
    {
        $media_directory = __DIR__ . '/../data/media';
        $list_file       = $media_directory . '/files.csv';
        $published_files = SpecialMediaFiles::publishedFiles($list_file, $media_directory);

        $this->assertCount(1, $published_files);
        $this->assertSame('public.txt', $published_files[0]['filename']);
        $this->assertSame(realpath($media_directory . '/public.txt'), SpecialMediaFiles::findPublishedFile('public.txt', $list_file, $media_directory));
        $this->assertNull(SpecialMediaFiles::findPublishedFile('../README.md', $list_file, $media_directory));
        $this->assertNull(SpecialMediaFiles::findPublishedFile('missing.txt', $list_file, $media_directory));
    }
}