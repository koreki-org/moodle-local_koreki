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

namespace local_koreki;

/**
 * Shared constants and checks of local_koreki.
 *
 * @package    local_koreki
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class helper {
    /** @var string Short name of the web service. */
    const SERVICE_SHORTNAME = 'local_koreki';

    /** @var string Short name of the system role that opens the web service. */
    const ROLE_SHORTNAME = 'koreki';

    /** @var string[] What the role allows: the service itself, REST, and creating one's own token. */
    const ROLE_CAPABILITIES = ['local/koreki:use', 'webservice/rest:use', 'moodle/webservice:createtoken'];

    /**
     * HTML as plain text, keeping superscript and subscript (since 0.5).
     *
     * html_to_text() drops <sup> and <sub>, so "10<sup>2</sup>" would arrive as "102". Each one becomes a
     * small TeX formula instead, in the delimiters the Moodle equation editor uses: "10\(^{2}\)",
     * "R\(_{ges}\)". Tags inside are dropped, TeX special characters in the content are escaped, and an
     * empty tag disappears.
     *
     * @param string $html HTML from the editor
     * @return string plain text
     */
    public static function html_to_plain(string $html): string {
        $html = preg_replace_callback('~<(sup|sub)\b[^>]*>(.*?)</\1\s*>~is', function (array $m): string {
            $text = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($text === '') {
                return '';
            }
            $escaped = strtr($text, ['\\' => '\\backslash{}', '{' => '\\{', '}' => '\\}', '$' => '\\$', '%' => '\\%',
                '#' => '\\#', '&' => '\\&', '_' => '\\_', '^' => '\\^{}', '~' => '\\~{}']);
            return '\\(' . (strtolower($m[1]) === 'sup' ? '^' : '_') . '{' . s($escaped) . '}\\)';
        }, $html);
        return html_to_text($html, 0, false);
    }

    /**
     * Creates the system role "Koreki" if it is missing and gives it its capabilities.
     */
    public static function ensure_role(): void {
        global $DB;
        // The capabilities of this plugin are registered after install.php has run, so register them now.
        update_capabilities('local_koreki');

        $roleid = $DB->get_field('role', 'id', ['shortname' => self::ROLE_SHORTNAME]);
        if (!$roleid) {
            $roleid = create_role('Koreki', self::ROLE_SHORTNAME,
                'Darf abgegebene Testversuche in die eigene Koreki-Korrektur holen und Punkte zurückschreiben – nur in '
                . 'Tests, deren Berichte und Bewertung die Person ohnehin sehen darf. Den Schlüssel holt sich die Person '
                . 'unter Profil › Einstellungen › Sicherheitsschlüssel.');
        }
        set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
        $systemcontext = \context_system::instance();
        foreach (self::ROLE_CAPABILITIES as $capability) {
            assign_capability($capability, CAP_ALLOW, $roleid, $systemcontext->id, true);
        }
        $systemcontext->mark_dirty();
    }

    /**
     * Every function of the service checks the gate itself, not only the service definition.
     */
    public static function require_use(): void {
        require_capability('local/koreki:use', \context_system::instance());
    }
}
