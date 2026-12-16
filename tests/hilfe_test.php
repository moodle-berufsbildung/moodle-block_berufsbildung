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
 * Tests fuer die Hilfeabschnitte.
 *
 * @package    block_berufsbildung
 * @copyright  2026 jsAce7
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace block_berufsbildung;

use advanced_testcase;
use core\context;
use local_berufsbildung\hook\hilfe_sammeln;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Wer welche Abschnitte sieht, und dass sie rendern.
 */
#[CoversClass(\block_berufsbildung\hilfe::class)]
#[CoversClass(hook_callbacks::class)]
final class hilfe_test extends advanced_testcase {
    public function test_ohne_lehre_und_zuordnung_keine_abschnitte(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());

        $this->assertSame([], hilfe::abschnitte());
    }

    public function test_admin_sieht_die_einrichtung_und_alles_rendert(): void {
        global $OUTPUT, $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->set_url('/local/berufsbildung/hilfe.php');
        $PAGE->set_context(context\system::instance());

        $anker = array_map(static fn ($a) => $a->anker, hilfe::abschnitte());
        $this->assertSame(['dashboard-einrichten'], $anker);

        foreach (['lernende', 'berufsbildner', 'einrichten'] as $name) {
            $html = $OUTPUT->render_from_template('block_berufsbildung/hilfe/' . $name, []);
            $this->assertStringContainsString('Dashboard', $html);
        }
    }

    public function test_hook_meldet_die_abschnitte(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $hook = \core\di::get(\core\hook\manager::class)->dispatch(new hilfe_sammeln());
        $this->assertCount(1, $hook->angemeldet()['block_berufsbildung'][0]());
    }
}
