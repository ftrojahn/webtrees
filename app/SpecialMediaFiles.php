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
namespace Fisharebest\Webtrees;

/**
 * Read the explicitly published files list and resolve files within its media directory.
 */
class SpecialMediaFiles
{
    /**
     * Read valid, existing files from a semicolon-separated publication list.
     *
     * @param string $list_file
     * @param string $media_directory
     *
     * @return array[]
     */
    public static function publishedFiles($list_file, $media_directory)
    {
        $root = realpath($media_directory);
        if ($root === false || !is_dir($root)) {
            return array();
        }

        $list = realpath($list_file);
        if ($list === false || !self::isWithinDirectory($list, $root) || !is_readable($list)) {
            return array();
        }

        $file = @fopen($list, 'r');
        if (!$file) {
            return array();
        }

        $published = array();
        while (($row = fgetcsv($file, 0, ';')) !== false) {
            if (!isset($row[0], $row[1])) {
                continue;
            }

            $name     = trim($row[0]);
            $filename = trim($row[1]);
            $path     = self::resolve($filename, $root);
            if ($name !== '' && $path !== null) {
                $published[] = array(
                    'name'     => $name,
                    'filename' => $filename,
                    'path'     => $path,
                );
            }
        }
        fclose($file);

        return $published;
    }

    /**
     * Find a filename only when it is present in the publication list.
     *
     * @param string $filename
     * @param string $list_file
     * @param string $media_directory
     *
     * @return null|string
     */
    public static function findPublishedFile($filename, $list_file, $media_directory)
    {
        foreach (self::publishedFiles($list_file, $media_directory) as $published_file) {
            if ($published_file['filename'] === $filename) {
                return $published_file['path'];
            }
        }

        return null;
    }

    /**
     * Resolve a relative filename while preventing traversal and symlink escapes.
     *
     * @param string $filename
     * @param string $root
     *
     * @return null|string
     */
    private static function resolve($filename, $root)
    {
        if ($filename === '' || strpos($filename, "\0") !== false || strpos($filename, '\\') !== false || $filename[0] === '/') {
            return null;
        }

        if (preg_match('/(^|\/)\.\.?($|\/)/', $filename) || preg_match('/^[A-Za-z][A-Za-z0-9+.-]*:/', $filename)) {
            return null;
        }

        $path = realpath($root . DIRECTORY_SEPARATOR . $filename);
        if ($path === false || !self::isWithinDirectory($path, $root) || !is_file($path) || !is_readable($path)) {
            return null;
        }

        return $path;
    }

    /**
     * Check that a path is a child of a canonical directory.
     *
     * @param string $path
     * @param string $root
     *
     * @return bool
     */
    private static function isWithinDirectory($path, $root)
    {
        $prefix = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if ($prefix === DIRECTORY_SEPARATOR) {
            return strpos($path, DIRECTORY_SEPARATOR) === 0;
        }

        return strpos($path, $prefix) === 0;
    }
}