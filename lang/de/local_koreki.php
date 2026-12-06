<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Deutsche Texte von local_koreki.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['error_markrange'] = 'Die Punkte müssen zwischen 0 und {$a} liegen.';
$string['error_noslot'] = 'Diese Frage gibt es im Versuch nicht.';
$string['error_notapplied'] = 'Moodle hat die Bewertung nicht übernommen.';
$string['error_notfinished'] = 'Nur abgeschlossene Versuche lassen sich bewerten.';
$string['koreki:use'] = 'Webservice Koreki nutzen';
$string['pluginname'] = 'Koreki';
$string['privacy:metadata'] = 'Das Plugin speichert in Moodle keine personenbezogenen Daten.';
$string['privacy:metadata:koreki'] = 'Lehrkräfte holen abgeschlossene Testversuche in ihr eigenes Koreki, korrigieren sie dort und schicken Punkte zurück. Koreki läuft auf dem Gerät der Lehrkraft oder auf dem Server der Schule.';
$string['privacy:metadata:koreki:fullname'] = 'Vollständiger Name der Schülerin oder des Schülers, nur für die Lehrkraft sichtbar.';
$string['privacy:metadata:koreki:mark'] = 'Aktuelle Punkte je Frage.';
$string['privacy:metadata:koreki:response'] = 'Antwort je Frage des Versuchs.';
$string['status'] = 'Status';
$string['status_desc'] = '<ul><li>Webservices aktiviert: {$a->webservices}</li><li>Protokoll REST aktiviert: {$a->rest}</li><li>Dienst „Koreki“ aktiviert: {$a->service}</li><li>Rolle „Koreki“: {$a->role}</li></ul><p>Lehrkräfte erhalten Zugriff über die Systemrolle <a href="{$a->assignurl}">Koreki</a>. Den Schlüssel holen sie sich selbst unter Profil › Einstellungen › Sicherheitsschlüssel. Welche Tests sie lesen und bewerten dürfen, entscheidet weiterhin ihre Rolle im Kurs.</p>';
$string['statusno'] = '❌ nein';
$string['statusyes'] = '✅ ja';
