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
 * Privacy rules for individual records.
 */
class IndividualPrivacy
{
    /**
     * Can a user at this access level see full details of a private individual?
     *
     * @param int|null $privacy_level
     * @param int      $access_level
     *
     * @return bool
     */
    public static function canShowLivingDetails($privacy_level, $access_level)
    {
        if ($privacy_level === null) {
            $privacy_level = Auth::PRIV_USER;
        }

        return $privacy_level >= $access_level;
    }
}