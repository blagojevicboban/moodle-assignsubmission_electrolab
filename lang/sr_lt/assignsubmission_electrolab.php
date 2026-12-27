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
 * Serbian (Latin) strings for assignsubmission_electrolab.
 *
 * @package    assignsubmission_electrolab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['default'] = 'Uključeno podrazumevano';
$string['default_help'] = 'Ako je uključeno, ovaj tip predaje biće podrazumevano aktivan za sve nove zadatke.';
$string['enabled'] = 'ElectroLab električno kolo';
$string['enabled_help'] = 'Ako je uključeno, učenici mogu da nacrtaju i simuliraju električno kolo direktno kao predaju zadatka.';
$string['error_startercircuit'] = 'Unesite ispravno electrolab-v1 JSON kolo sa bar jednom komponentom (najviše {$a} KB).';
$string['error_toolarge'] = 'Predato električno kolo premašuje maksimalnu dozvoljenu veličinu ({$a} KB).';
$string['pluginname'] = 'ElectroLab električno kolo';
$string['preset'] = 'Početni primer';
$string['preset_blank'] = 'Prazna radna površina';
$string['preset_help'] = 'Opciona ugrađena ElectroLab vežba koja se učitava učenicima. Izaberite Prazna radna površina za početak od nule.';
$string['privacy:metadata:assignmentid'] = 'ID zadatka.';
$string['privacy:metadata:payloadpurpose'] = 'Podaci predaje (ElectroLab električno kolo) koje je učenik poslao.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje zapis sa korisnikom.';
$string['privacy:metadata:summarycountpurpose'] = 'Broj stavki u predatom radu.';
$string['privacy:metadata:tablepurpose'] = 'Čuva rad (ElectroLab električno kolo) predat za svaki pokušaj zadatka.';
$string['showanalyzer'] = 'Prikaži panel za analizu i osciloskop';
$string['showanalyzer_help'] = 'Prikazuje alate za analizu napona, struje i snage u radnom prostoru učenika.';
$string['showpresets'] = 'Dozvoli ugrađene primere';
$string['showpresets_help'] = 'Dozvoljava učenicima da učitaju ugrađene primere kola u radnom prostoru.';
$string['startercircuit'] = 'Prilagođeno početno kolo (JSON)';
$string['startercircuit_help'] = 'Opciono electrolab-v1 JSON kolo koje se učitava umesto primera (podržava zaključane delove i skrivene vrednosti).';
$string['submissionlabel'] = 'ElectroLab električno kolo';
$string['summarycount'] = '{$a} komponenti';
