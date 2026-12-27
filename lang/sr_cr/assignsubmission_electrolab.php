<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Serbian (Cyrillic) strings for assignsubmission_electrolab.
 *
 * @package    assignsubmission_electrolab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Укључено подразумевано';
$string['default_help'] = 'Ако је укључено, овај тип предаје биће подразумевано активан за све нове задатке.';
$string['enabled'] = 'ElectroLab електрично коло';
$string['enabled_help'] = 'Ако је укључено, ученици могу да нацртају и симулирају електрично коло директно као предају задатка.';
$string['error_startercircuit'] = 'Унесите исправно electrolab-v1 JSON коло са бар једном компонентом (највише {$a} KB).';
$string['error_toolarge'] = 'Предато електрично коло премашује максималну дозвољену величину ({$a} KB).';
$string['pluginname'] = 'ElectroLab електрично коло';
$string['preset'] = 'Почетни пример';
$string['preset_blank'] = 'Празна радна површина';
$string['preset_help'] = 'Опциона уграђена ElectroLab вежба која се учитава ученицима. Изаберите Празна радна површина за почетак од нуле.';
$string['privacy:metadata:assignmentid'] = 'ID задатка.';
$string['privacy:metadata:payloadpurpose'] = 'Подаци предаје (ElectroLab електрично коло) које је ученик послао.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује запис са корисником.';
$string['privacy:metadata:summarycountpurpose'] = 'Број ставки у предатом раду.';
$string['privacy:metadata:tablepurpose'] = 'Чува рад (ElectroLab електрично коло) предат за сваки покушај задатка.';
$string['showanalyzer'] = 'Прикажи панел за анализу и осцилоскоп';
$string['showanalyzer_help'] = 'Приказује алате за анализу напона, струје и снаге у радном простору ученика.';
$string['showpresets'] = 'Дозволи уграђене примере';
$string['showpresets_help'] = 'Дозвољава ученицима да учитају уграђене примере кола у радном простору.';
$string['startercircuit'] = 'Прилагођено почетно коло (JSON)';
$string['startercircuit_help'] = 'Опционо electrolab-v1 JSON коло које се учитава уместо примера (подржава закључане делове и скривене вредности).';
$string['submissionlabel'] = 'ElectroLab електрично коло';
$string['summarycount'] = '{$a} компоненти';
