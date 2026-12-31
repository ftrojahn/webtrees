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

define('WT_SCRIPT_NAME', 'mediafirewall2.php');
require './includes/session.php';

if (!Auth::check()) {
    header('Location: ' . WT_LOGIN_URL, true, 302);

    return;
}

$default_tree = null;
foreach (Tree::getAll() as $tree) {
    if ($tree->getName() === Site::getPreference('DEFAULT_GEDCOM')) {
        $default_tree = $tree;
        break;
    }
}

$media_directory = $default_tree ? realpath(WT_DATA_DIR . $default_tree->getPreference('MEDIA_DIRECTORY')) : false;
$filename        = Filter::get('file');
$server_filename = $media_directory === false ? null : SpecialMediaFiles::findPublishedFile(
    $filename,
    $media_directory . DIRECTORY_SEPARATOR . 'files.csv',
    $media_directory
);

if ($server_filename === null) {
    header('HTTP/1.1 404 Not Found');
    header('Content-Type: text/plain; charset=UTF-8');
    echo I18N::translate('The file was not found');

    return;
}

$mime_type = 'application/octet-stream';
if (function_exists('finfo_open')) {
    $file_info = @finfo_open(FILEINFO_MIME_TYPE);
    if ($file_info) {
        $detected_type = finfo_file($file_info, $server_filename);
        finfo_close($file_info);
        if (is_string($detected_type) && preg_match('~^[a-zA-Z0-9.+-]+/[a-zA-Z0-9.+-]+$~', $detected_type)) {
            $mime_type = $detected_type;
        }
    }
} elseif (function_exists('mime_content_type')) {
    $detected_type = mime_content_type($server_filename);
    if (is_string($detected_type) && preg_match('~^[a-zA-Z0-9.+-]+/[a-zA-Z0-9.+-]+$~', $detected_type)) {
        $mime_type = $detected_type;
    }
}

$download_name = preg_replace('/[\x00-\x1F\x7F"\\\\]/', '_', basename($filename));
header('Content-Type: ' . $mime_type);
header('Content-Disposition: attachment; filename="' . $download_name . '"');
header('Content-Length: ' . filesize($server_filename));
header('X-Content-Type-Options: nosniff');
readfile($server_filename);