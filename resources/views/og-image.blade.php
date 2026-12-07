{{--
	Source for public/images/og.png (1200×630): the home scene at 630px height (--u: 630 / 900),
	the logo and the headline. Regenerate with scripts/og-image.sh.
--}}
<!DOCTYPE html>
<html lang="de-CH">
<head>
	<meta charset="utf-8">
	@fonts
	@vite(['resources/css/app.css'])
</head>
<body class="m-0">
	<div class="page-frame relative isolate flex h-630 w-1200 flex-col justify-between overflow-hidden p-48" style="--u: 0.7px">
		<div class="absolute inset-0 -z-10">
			<x-keyhole-scene
				photo="home"
				eager
				focus="object-right"
				:blur="15"
				:line="['schluesselloch-linie', 733, 114, 806, 788]"
				:window="['fenster-home', 960, 312, 351, 608]"
			>
				<div class="absolute inset-x-0 top-0 h-286 bg-linear-to-b from-white to-white/0 mix-blend-soft-light"></div>
			</x-keyhole-scene>
		</div>

		<img src="{{ asset('images/svg/logo-immolaria.svg') }}" alt="" class="h-auto w-280">
		<p class="pb-40 text-5xl font-bold text-white">Ihre Liegenschaft,<br>unser Fachwissen.</p>
	</div>
</body>
</html>
