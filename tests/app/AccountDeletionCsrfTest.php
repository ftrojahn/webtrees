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

use Fisharebest\Webtrees\Filter;
use Fisharebest\Webtrees\Session;

/**
 * Test the CSRF token validation used by account deletion.
 */
class AccountDeletionCsrfTest extends \PHPUnit_Framework_TestCase
{
    public function setUp()
    {
        $_SESSION = array();
        Session::put('CSRF_TOKEN', 'account-deletion-test-token');
    }

    public function testOnlyTheCurrentSessionTokenIsAccepted()
    {
        $this->assertTrue(Filter::hasValidCsrfToken('account-deletion-test-token'));
        $this->assertFalse(Filter::hasValidCsrfToken('another-token'));
        $this->assertFalse(Filter::hasValidCsrfToken(null));
    }
}