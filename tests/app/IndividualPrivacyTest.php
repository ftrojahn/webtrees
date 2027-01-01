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

use Fisharebest\Webtrees\Auth;
use Fisharebest\Webtrees\IndividualPrivacy;

/**
 * Test the access levels for full details of private individuals.
 */
class IndividualPrivacyTest extends \PHPUnit_Framework_TestCase
{
    public function testMissingPreferenceKeepsMemberOnlyDefault()
    {
        $this->assertFalse(IndividualPrivacy::canShowLivingDetails(null, Auth::PRIV_PRIVATE));
        $this->assertTrue(IndividualPrivacy::canShowLivingDetails(null, Auth::PRIV_USER));
        $this->assertTrue(IndividualPrivacy::canShowLivingDetails(null, Auth::PRIV_NONE));
    }

    public function testConfiguredPrivacyLevelAppliesToFullDetails()
    {
        $this->assertTrue(IndividualPrivacy::canShowLivingDetails(Auth::PRIV_PRIVATE, Auth::PRIV_PRIVATE));
        $this->assertFalse(IndividualPrivacy::canShowLivingDetails(Auth::PRIV_USER, Auth::PRIV_PRIVATE));
        $this->assertFalse(IndividualPrivacy::canShowLivingDetails(Auth::PRIV_HIDE, Auth::PRIV_NONE));
    }
}