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

use Fisharebest\Webtrees\Tree;

/**
 * Test the limited public home-page tree resolution.
 */
class PublicHomePageAccessTest extends \PHPUnit_Framework_TestCase
{
    public function testOnlyGedcomHomePageAndItsAjaxBlocksAreAllowed()
    {
        $this->assertTrue(Tree::isPublicHomePageRequest('index.php', 'gedcom', null));
        $this->assertTrue(Tree::isPublicHomePageRequest('index.php', 'gedcom', 'ajax'));
        $this->assertFalse(Tree::isPublicHomePageRequest('search.php', 'gedcom', null));
        $this->assertFalse(Tree::isPublicHomePageRequest('index.php', 'user', null));
        $this->assertFalse(Tree::isPublicHomePageRequest('index.php', 'gedcom', 'other'));
    }
}