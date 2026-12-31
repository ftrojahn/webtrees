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
 * Helpers for the tree manager overview.
 */
class TreeManagerOverview
{
    /**
     * Read email aliases from the tab-separated aliases file.
     *
     * Each row contains a real email address followed by comma-separated aliases.
     *
     * @param string $filename
     *
     * @return string[][] Aliases indexed by the lower-case real email address.
     */
    public static function emailAliases($filename)
    {
        if (!is_readable($filename)) {
            return array();
        }

        $file = @fopen($filename, 'r');
        if (!$file) {
            return array();
        }

        $aliases = array();
        while (($row = fgetcsv($file, 0, "\t")) !== false) {
            if (!isset($row[0], $row[1])) {
                continue;
            }

            $email = trim($row[0]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $key = strtolower($email);
            if (!isset($aliases[$key])) {
                $aliases[$key] = array();
            }

            foreach (explode(',', $row[1]) as $alias) {
                $alias = trim($alias);
                if (!filter_var($alias, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                $duplicate = false;
                foreach ($aliases[$key] as $existing_alias) {
                    if (strcasecmp($existing_alias, $alias) === 0) {
                        $duplicate = true;
                        break;
                    }
                }

                if (!$duplicate) {
                    $aliases[$key][] = $alias;
                }
            }
        }
        fclose($file);

        return $aliases;
    }
}