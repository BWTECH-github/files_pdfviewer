<?php
/**
 * @copyright Copyright (c) 2026, BW-Tech GmbH
 * @license AGPL-3.0
 */

namespace OCA\Files_PdfViewer\Tests\Unit;

use Test\TestCase;

/**
 * Die eigenständige Seite des pdf.js-Pakets ist nicht mehr dabei, und pdf.js
 * übersetzt Schriften auch ohne workersrc.js nicht per eval (CVE-2024-4367).
 */
class VendorHardeningTest extends TestCase {
	private const WEB = __DIR__ . '/../../js/vendor/pdfjs/web/';

	public function testStandaloneViewerIsNotShipped(): void {
		if (!\is_file(self::WEB . 'viewer.js')) {
			// Ohne js/vendor fehlen die Dateien immer; das zählte bisher still als bestanden
			self::markTestSkipped('js/vendor fehlt in dieser Testumgebung');
		}
		foreach (['viewer.html', 'debugger.js', 'compressed.tracemonkey-pldi-09.pdf'] as $datei) {
			self::assertFileDoesNotExist(self::WEB . $datei);
		}
	}

	public function testEvalIsOffByDefault(): void {
		if (!\is_file(self::WEB . 'viewer.js')) {
			// Testlauf ohne js/vendor (Testumgebung legt nur die App ohne vendor-Ordner an)
			self::markTestSkipped('js/vendor fehlt in dieser Testumgebung');
		}
		$js = (string)\file_get_contents(self::WEB . 'viewer.js');
		self::assertMatchesRegularExpression('/isEvalSupported:\s*\{\s*(\/\/[^\n]*\n\s*)?value:\s*false/', $js);
	}
}
