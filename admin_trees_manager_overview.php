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

use Fisharebest\Webtrees\Controller\PageController;

define('WT_SCRIPT_NAME', 'admin_trees_manager_overview.php');
require 'includes/session.php';

$controller = new PageController;
$controller
    ->restrictAccess(Auth::isAdmin())
    ->setPageTitle(I18N::translate('Tree Manager Overview'));

$all_trees     = Tree::getAll();
$email_aliases = TreeManagerOverview::emailAliases(WT_DATA_DIR . 'aliases.csv');

$controller->pageHeader();

?>
<ol class="breadcrumb small">
    <li><a href="admin.php"><?php echo I18N::translate('Control panel'); ?></a></li>
    <li><a href="admin_trees_manage.php"><?php echo I18N::translate('Manage family trees'); ?></a></li>
    <li class="active"><?php echo $controller->getPageTitle(); ?></li>
</ol>

<h1><?php echo $controller->getPageTitle(); ?></h1>

<table class="table table-bordered table-hover table-condensed table-module-administration">
    <caption class="sr-only"><?php echo I18N::translate('Tree Manager Overview'); ?></caption>
    <thead>
        <tr>
            <th><?php echo I18N::translate('Family tree title'); ?></th>
            <th><?php echo I18N::translate('Family tree'); ?></th>
            <th><?php echo I18N::translate('Real name'); ?></th>
            <th><?php echo I18N::translate('Username'); ?></th>
            <th><?php echo I18N::translate('Role'); ?></th>
            <th><?php echo I18N::translate('Email address'); ?></th>
            <th><?php echo I18N::translate('Email address alias'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $roles = array(
            'edit'   => /* I18N: Listbox entry; name of a role */ I18N::translate('Editor'),
            'accept' => /* I18N: Listbox entry; name of a role */ I18N::translate('Moderator'),
            'admin'  => /* I18N: Listbox entry; name of a role */ I18N::translate('Manager'),
        );

        foreach ($all_trees as $tree) {
            $users = Database::prepare(
                "SELECT tu.user_id, tugs.setting_value" .
                " FROM `##user` AS tu" .
                " JOIN `##user_gedcom_setting` AS tugs ON tu.user_id = tugs.user_id" .
                " WHERE tugs.gedcom_id = ? AND tugs.setting_name = 'canedit'" .
                " AND tugs.setting_value IN ('admin', 'accept', 'edit')"
            )->execute(array($tree->getTreeId()))->fetchAll();

            $tree_users = array();
            foreach ($users as $user_row) {
                $user = User::find($user_row->user_id);
                if ($user) {
                    $tree_users[] = array($user, $user_row->setting_value);
                }
            }

            $rowspan   = max(1, count($tree_users));
            $tree_link = 'admin_trees_config.php?action=general&amp;ged=' . $tree->getNameUrl();
            $home_link = 'index.php?ctype=gedcom&amp;ged=' . $tree->getNameUrl();

            if (!$tree_users) {
                echo '<tr>';
                echo '<td><a href="', $home_link, '">', $tree->getTitleHtml(), '</a></td>';
                echo '<td><a href="', $tree_link, '">', $tree->getNameHtml(), '</a></td>';
                echo '<td colspan="5"></td>';
                echo '</tr>';
                continue;
            }

            foreach ($tree_users as $index => $tree_user) {
                list($user, $role) = $tree_user;
                echo '<tr>';
                if ($index === 0) {
                    echo '<td rowspan="', $rowspan, '"><a href="', $home_link, '">', $tree->getTitleHtml(), '</a></td>';
                    echo '<td rowspan="', $rowspan, '"><a href="', $tree_link, '">', $tree->getNameHtml(), '</a></td>';
                }

                $user_link = 'admin_users.php?action=edit&amp;user_id=' . (int) $user->getUserId();
                echo '<td><a href="', $user_link, '">', $user->getRealNameHtml(), '</a></td>';
                echo '<td><a href="', $user_link, '"><span dir="auto">', Filter::escapeHtml($user->getUserName()), '</span></a></td>';
                echo '<td>', $roles[$role], '</td>';
                echo '<td>', Filter::escapeHtml($user->getEmail()), '</td>';
                echo '<td><span dir="auto">';

                $aliases = isset($email_aliases[strtolower($user->getEmail())]) ? $email_aliases[strtolower($user->getEmail())] : array();
                foreach ($aliases as $alias) {
                    echo Filter::escapeHtml($alias), '<br>';
                }

                echo '</span></td></tr>';
            }
        }
        ?>
    </tbody>
</table>