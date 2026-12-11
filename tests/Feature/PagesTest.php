<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
	public function test_every_page_renders_with_its_heading(): void
	{
		$pages = [
			'/' => 'unser Fachwissen.',
			'/leistungen' => 'Kosten und Unterlagen',
			'/ueber-uns' => 'Weitsicht und Erfahrung.',
			'/ratgeber' => 'Immobilienentscheidungen.',
			'/kontakt' => 'auf Ihre Anfrage.',
		];

		foreach ($pages as $path => $heading) {
			$this->get($path)->assertOk()->assertSee($heading, false);
		}
	}

	public function test_the_navigation_marks_the_current_page(): void
	{
		$html = $this->get('/leistungen')->getContent();

		// Once in the bar, once in the mobile menu; and only on the current page's link.
		$this->assertSame(2, preg_match_all('#href="'.preg_quote(route('leistungen'), '#').'"\s+aria-current="page"#', $html));
		$this->assertSame(2, substr_count($html, 'aria-current="page"'));
		$this->get('/')->assertDontSee('aria-current="page"', false);
	}

	public function test_whatsapp_is_linked_on_kontakt_and_in_the_footer(): void
	{
		$link = 'href="https://wa.me/'.config('immolaria.company.whatsapp').'"';

		$this->assertSame(2, substr_count($this->get('/kontakt')->getContent(), $link));
		$this->assertSame(1, substr_count($this->get('/')->getContent(), $link));
	}

	public function test_google_tag_manager_only_with_an_id(): void
	{
		$this->get('/')->assertDontSee('googletagmanager', false);

		config(['services.google_tag_manager.id' => 'GTM-KQV5R86M']);
		$html = $this->get('/')->getContent();
		$this->assertStringContainsString("'dataLayer',\"GTM-KQV5R86M\")", $html);
		$this->assertStringContainsString('ns.html?id=GTM-KQV5R86M', $html);
	}

	public function test_structured_data_is_valid_json_ld(): void
	{
		preg_match('#<script type="application/ld\+json">\s*(.*?)\s*</script>#s', $this->get('/')->getContent(), $match);

		$data = json_decode($match[1] ?? '', true);

		$this->assertSame('https://schema.org', $data['@context'] ?? null);
		$this->assertSame('ProfessionalService', $data['@type']);
		$this->assertSame('+41 44 515 20 25', $data['telephone']);
	}

	public function test_leistungen_lists_every_price_and_document(): void
	{
		$response = $this->get('/leistungen');

		foreach (config('immolaria.prices') as $row) {
			$response->assertSee(e($row['type']), false)->assertSee(e($row['price']), false);
		}

		foreach (config('immolaria.documents') as $document) {
			$response->assertSee(e($document), false);
		}
	}

	public function test_each_occasion_has_its_own_page(): void
	{
		$occasions = config('immolaria.occasions');
		$first = array_key_first($occasions);

		$this->get('/ratgeber')->assertOk()->assertSee(e($occasions[$first]['text']), false);

		foreach (array_slice($occasions, 1, preserve_keys: true) as $slug => $occasion) {
			$this->get("/ratgeber/{$slug}")
				->assertOk()
				->assertSee(e($occasion['text']), false)
				->assertSee('<title>'.e($occasion['label']).' – Ratgeber – Immolaria</title>', false);
		}
	}

	public function test_the_first_occasion_has_one_address(): void
	{
		$first = array_key_first(config('immolaria.occasions'));

		$this->get("/ratgeber/{$first}")->assertMovedPermanently()->assertRedirect(route('ratgeber'));
		$this->get('/ratgeber/gibt-es-nicht')->assertNotFound();
	}

	public function test_kontakt_shows_the_form(): void
	{
		$this->get('/kontakt')
			->assertSee('class="cf-turnstile"', false)
			->assertSee('data-sitekey="'.config('services.turnstile.site_key').'"', false)
			->assertSee('<option value="Einfamilienhaus"', false);
	}

	public function test_legal_pages_render(): void
	{
		$this->get('/impressum')->assertOk()->assertSee('Verantwortlich für den Inhalt')->assertSee('Hittnau')->assertSee('Fabrizio Bresciani');
		$this->get('/datenschutz')->assertOk()->assertSee('Datenschutzerklärung')->assertSee('Cloudflare Turnstile')->assertSee('«Inter»', false);
	}

	public function test_pages_carry_canonical_and_share_tags(): void
	{
		config(['app.url' => 'https://immolaria.ch']);

		$this->get('/impressum')
			->assertSee('<link rel="canonical" href="https://immolaria.ch/impressum">', false)
			->assertSee('property="og:image" content="'.asset('images/og.png').'"', false)
			->assertSee('application/ld+json', false);
	}

	public function test_the_sitemap_lists_every_page(): void
	{
		$sitemap = file_get_contents(public_path('sitemap.xml'));

		foreach (['leistungen', 'ueber-uns', 'ratgeber', 'kontakt', 'impressum', 'datenschutz'] as $name) {
			$this->assertStringContainsString('<loc>https://immolaria.ch'.parse_url(route($name), PHP_URL_PATH).'</loc>', $sitemap);
		}

		foreach (array_slice(array_keys(config('immolaria.occasions')), 1) as $slug) {
			$this->assertStringContainsString("<loc>https://immolaria.ch/ratgeber/{$slug}</loc>", $sitemap);
		}
	}

	public function test_og_image_source_is_not_public(): void
	{
		$this->assertFalse(app()->isLocal());
		$this->get('/og-image')->assertNotFound();
	}

	public function test_static_files_for_search_engines_exist(): void
	{
		foreach (['sitemap.xml', 'llms.txt', 'site.webmanifest', 'favicon.ico', 'favicon.svg', 'apple-touch-icon.png'] as $file) {
			$this->assertFileExists(public_path($file));
		}

		// A static robots.txt would be served by the web server and bypass RobotsController.
		$this->assertFileDoesNotExist(public_path('robots.txt'));
	}

	public function test_production_lets_crawlers_in(): void
	{
		$this->app['env'] = 'production';
		config(['app.url' => 'https://immolaria.ch']);

		$this->get('/robots.txt')
			->assertOk()
			->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
			->assertSee("Disallow:\n", false)
			->assertDontSee('Disallow: /', false)
			->assertSee('Sitemap: https://immolaria.ch/sitemap.xml', false);

		$this->get('/')->assertDontSee('name="robots"', false);
	}

	public function test_other_environments_keep_crawlers_out(): void
	{
		foreach (['local', 'staging', 'testing'] as $environment) {
			$this->app['env'] = $environment;

			$this->get('/robots.txt')
				->assertOk()
				->assertSee('Disallow: /', false)
				->assertDontSee('Sitemap:', false);

			$this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
		}
	}

	public function test_every_photo_variant_is_rendered(): void
	{
		$images = json_decode(file_get_contents(resource_path('images/images.json')), true);

		foreach ($images as $name => $image) {
			if (str_starts_with($name, '_')) {
				continue;
			}

			foreach ($image['widths'] as $width) {
				foreach (['avif', 'webp', 'jpg'] as $extension) {
					$this->assertFileExists(public_path("images/{$name}-{$width}.{$extension}"), 'Run npm run images.');
				}
			}
		}
	}
}
