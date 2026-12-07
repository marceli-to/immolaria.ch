<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Spacing follows a 4px rhythm; 2, 6 and 10px are allowed for narrow things. One spacing step is
 * 1px (px-12 is 12px), so the theme can't enforce it; this test does. It covers padding, margin,
 * gaps, scroll offsets, positions (top-, inset-), translate and underline / outline offsets, as
 * steps (mt-28) and as values in brackets (mt-[28px], top-[1.75rem]); calc() and var() are left
 * alone. Element sizes (w-, h-, size-) aren't checked: the logo, the burger bars and the pattern
 * tile keep their artwork sizes.
 */
class SpacingRhythmTest extends TestCase
{
	private const UTILITIES = [
		// Padding and margin.
		'p', 'px', 'py', 'pt', 'pr', 'pb', 'pl', 'ps', 'pe',
		'm', 'mx', 'my', 'mt', 'mr', 'mb', 'ml', 'ms', 'me',
		// Gaps.
		'gap', 'gap-x', 'gap-y', 'space-x', 'space-y',
		// Scroll offsets.
		'scroll-m', 'scroll-mx', 'scroll-my', 'scroll-mt', 'scroll-mr', 'scroll-mb', 'scroll-ml',
		'scroll-p', 'scroll-px', 'scroll-py', 'scroll-pt', 'scroll-pr', 'scroll-pb', 'scroll-pl',
		// Positions.
		'inset', 'inset-x', 'inset-y', 'top', 'right', 'bottom', 'left', 'start', 'end',
		// Shifts and offsets.
		'translate', 'translate-x', 'translate-y', 'underline-offset', 'outline-offset', 'ring-offset',
	];

	/** Off the 4px grid, but fine for narrow things. */
	private const EXCEPTIONS = [2, 6, 10];

	public function test_spacing_utilities_are_on_the_grid(): void
	{
		$files = collect(File::allFiles(resource_path('views')))
			->push(new \SplFileInfo(resource_path('css/app.css')));

		$offGrid = [];

		foreach ($files as $file) {
			foreach (file($file->getPathname()) as $number => $line) {
				foreach ($this->offGrid($line) as $utility) {
					$offGrid[] = str_replace(resource_path().'/', '', $file->getPathname()).':'.($number + 1).'  '.$utility;
				}
			}
		}

		$this->assertSame([], $offGrid, "Spacing off the 4px grid:\n".implode("\n", $offGrid));
	}

	public function test_the_check_finds_what_it_should(): void
	{
		$this->assertSame(
			['mt-7', 'md:-top-13', 'left-[5px]', 'gap-x-[0.3125rem]', 'hover:translate-y-3', 'underline-offset-3'],
			$this->offGrid('mt-7 md:-top-13 left-[5px] gap-x-[0.3125rem] hover:translate-y-3 underline-offset-3'),
		);

		$this->assertSame([], $this->offGrid(
			'mt-28 -mr-8 py-2 gap-6 top-10 inset-x-0 left-1/2 -translate-1/2 bottom-[12px] mt-[1.5rem] '
			.'mt-[calc(800*var(--u))] scroll-mt-[100svh] h-2 w-26 size-13 border-0 bg-white/95'
		));
	}

	/** The utilities on a line that are off the grid. */
	private function offGrid(string $line): array
	{
		$utility = '(?:'.implode('|', array_map('preg_quote', self::UTILITIES)).')';

		// Optionally behind variants (md:, hover:) and a minus sign: md:-mt-10, gap-x-32, top-[12px].
		preg_match_all(
			'/(?<![\w\[\/-])(?:[\w-]+:)*-?'.$utility.'-(?:(\d+)|\[-?(\d*\.?\d+)(px|rem)\])(?![\w.\/\]-])/',
			$line,
			$matches,
			PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL,
		);

		$offGrid = [];

		foreach ($matches as $match) {
			$pixels = $match[1] !== null
				? (float) $match[1]
				: (float) $match[2] * ($match[3] === 'rem' ? 16 : 1);

			if (fmod($pixels, 4) !== 0.0 && ! in_array($pixels, self::EXCEPTIONS)) {
				$offGrid[] = $match[0];
			}
		}

		return $offGrid;
	}
}
