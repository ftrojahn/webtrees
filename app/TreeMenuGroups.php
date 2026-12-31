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
 * Build safe, nested groups for the family-tree menu.
 */
class TreeMenuGroups
{
    /**
     * Add an item to a group path described by a colon-separated title.
     *
     * @param array  $groups
     * @param string $title
     * @param mixed  $item
     * @param string $miscellaneous_label
     */
    public static function add(&$groups, $title, $item, $miscellaneous_label)
    {
        $parts = array_map('trim', explode(':', $title));
        array_pop($parts);

        if (strpos($title, ':') === false) {
            $path = array($miscellaneous_label);
        } else {
            $path = array_values(array_filter($parts, 'strlen'));
            if (!$path) {
                $path = array($miscellaneous_label);
            }
        }

        self::addToPath($groups, $path, $item);
    }

    /**
     * Escape a menu title and apply configured abbreviations.
     *
     * @param string   $title
     * @param string[] $abbreviations
     *
     * @return string
     */
    public static function displayTitle($title, array $abbreviations = array())
    {
        $label = Filter::escapeHtml($title);
        foreach ($abbreviations as $abbreviation) {
            if (empty($abbreviation['full']) || empty($abbreviation['short'])) {
                continue;
            }

            $full  = Filter::escapeHtml($abbreviation['full']);
            $short = Filter::escapeHtml($abbreviation['short']);
            $label = str_replace($full, '<abbr title="' . $full . '">' . $short . '</abbr>', $label);
        }

        return '<span dir="auto">' . $label . '</span>';
    }

    /**
     * The final title segment is displayed within a nested group.
     *
     * @param string $title
     *
     * @return string
     */
    public static function leafTitle($title)
    {
        $parts = explode(':', $title);

        return trim(end($parts));
    }

    /**
     * Insert an item at the end of a nested group path.
     *
     * @param array   $groups
     * @param string[] $path
     * @param mixed   $item
     */
    private static function addToPath(&$groups, array $path, $item)
    {
        $group = array_shift($path);
        if ($group === null) {
            $groups[] = $item;

            return;
        }

        if (!isset($groups[$group])) {
            $groups[$group] = array();
        }

        self::addToPath($groups[$group], $path, $item);
    }
}