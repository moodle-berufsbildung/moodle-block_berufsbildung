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
 * Callbacks fuer die Sammel-Hooks von local_berufsbildung.
 *
 * @package    block_berufsbildung
 * @copyright  2026 jsAce7
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace block_berufsbildung;

use local_berufsbildung\hook\hilfe_sammeln;

/**
 * Meldet den Block bei local_berufsbildung an, registriert in db/hooks.php.
 * Bis 0.5.0 lief das ueber block_berufsbildung_berufsbildung_hilfe() in lib.php.
 */
final class hook_callbacks {
    /**
     * Meldet die Abschnitte des Blocks an die gemeinsame Hilfeseite.
     *
     * @param hilfe_sammeln $hook
     */
    public static function hilfe_sammeln(hilfe_sammeln $hook): void {
        $hook->hinzufuegen('block_berufsbildung', static fn(): array => hilfe::abschnitte());
    }
}
